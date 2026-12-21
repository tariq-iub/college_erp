<?php
namespace Modules\Correspondence\Services;

use HTMLPurifier;
use HTMLPurifier_Config;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Correspondence\Models\OfficialLetter;
use Modules\Settings\Services\SettingsService;

class LetterTemplateService
{
    public const REQUIRED = ['to', 'subject', 'content', 'from'];
    public const PLACEHOLDERS = [
        'Core Required' => ['to', 'subject', 'content', 'from'],
        'Correspondence' => ['ref_no', 'date', 'category', 'recipient_name', 'recipient_designation', 'recipient_organization', 'recipient_address', 'recipient_email', 'sender_name', 'sender_designation', 'sender_department', 'cc', 'signature_block', 'attachments_list'],
        'Institution' => ['institution_name', 'institution_tagline', 'institution_logo', 'institution_address', 'institution_phone', 'institution_email', 'institution_website', 'footer_text'],
    ];

    public function defaultTemplate(): string
    {
        return <<<'HTML'
<style>
body { font-family: DejaVu Sans, sans-serif; color: #202b3d; font-size: 10pt; line-height: 1.5; padding-bottom: 20mm; }
table { width: 100%; border-collapse: collapse; table-layout: fixed; }
.header td { vertical-align: middle; } .logo { width: 20%; text-align: center; } .identity { width: 80%; text-align: center; }
.institution { color: #182e50; font-size: 16pt; font-weight: bold; text-transform: uppercase; }
.tagline { color: #6c2838; font-size: 9pt; } .contact { color: #536171; font-size: 8pt; line-height: 1.4; }
.divider { border-top: 3px solid #182e50; border-bottom: 1px solid #b99a58; height: 3px; margin: 10px 0 16px; }
.date { text-align: right; } .subject { font-weight: bold; border-bottom: 1px solid #c9ced6; margin: 16px 0; padding-bottom: 4px; }
.content { text-align: justify; line-height: 1.65; margin: 15px 0 28px; }
.signatory { text-align: right; vertical-align: top; } .cc { margin-top: 18px; font-size: 9pt; }
.footer { position: fixed; bottom: 0; left: 0; right: 0; border-top: 1px solid #a4aab2; padding-top: 6px; text-align: center; color: #536171; font-size: 8pt; }
</style>
<table class="header"><tr><td class="logo">{{institution_logo}}</td><td class="identity"><div class="institution">{{institution_name}}</div><div class="tagline">{{institution_tagline}}</div><div class="contact">{{institution_address}}<br>{{institution_phone}} {{institution_email}} {{institution_website}}</div></td></tr></table>
<div class="divider"></div><table><tr><td>Ref. No.: {{ref_no}}</td><td class="date">Date: {{date}}</td></tr></table>
<p>To,<br>{{to}}</p><div class="subject">Subject: {{subject}}</div><div class="content">{{content}}</div>
<table><tr><td></td><td class="signatory"><br><br>________________________<br>{{from}}</td></tr></table>
<div class="cc">{{cc}}</div><div class="cc">{{attachments_list}}</div>
<div class="footer">{{footer_text}}<br>{{institution_phone}} {{institution_email}} {{institution_website}}</div>
HTML;
    }

    public function sanitizeBody(string $html): string
    {
        if (! preg_match('/<\/?[a-z][^>]*>/i', $html)) $html = nl2br(e($html));
        $config = HTMLPurifier_Config::createDefault();
        $config->set('Cache.DefinitionImpl', null);
        $config->set('HTML.Allowed', 'p,br,strong,b,em,i,u,ul,ol,li,blockquote,h1,h2,h3,h4,div,span,table,thead,tbody,tfoot,tr,td,th,colgroup,col,hr');
        return (new HTMLPurifier($config))->purify($html);
    }

    public function sanitizeTemplate(string $template): string
    {
        $styles = [];
        $body = preg_replace_callback('~<style\s*>(.*?)</style\s*>~is', function ($match) use (&$styles) {
            $css = $match[1];
            if (preg_match('/[\\\\<>@]|\{\{|url\s*\(|expression\s*\(|behavior\s*:|binding\s*:/i', $css)) {
                throw ValidationException::withMessages(['letter_html_template' => 'The template stylesheet contains unsupported or unsafe CSS.']);
            }
            $styles[] = $css;
            return '';
        }, $template);
        $config = HTMLPurifier_Config::createDefault(); $config->set('Cache.DefinitionImpl', null);
        $config->set('HTML.Allowed', 'p,br,strong,b,em,i,u,ul,ol,li,blockquote,h1,h2,h3,h4,div[class|style],span[class|style],table[class|style|width],thead,tbody,tfoot,tr,td[class|style|colspan|width],th[class|style|colspan|width],colgroup,col[width|style],hr');
        $config->set('URI.DisableExternal', true);
        $clean = (new HTMLPurifier($config))->purify($body);
        foreach (self::REQUIRED as $name) if (! str_contains($clean, '{{'.$name.'}}')) throw ValidationException::withMessages(['letter_html_template' => 'The template must contain {{to}}, {{subject}}, {{content}}, and {{from}}.']);
        preg_match_all('/\{\{([^{}]+)\}\}/', $clean, $matches);
        $unknown = array_diff($matches[1], array_merge(...array_values(self::PLACEHOLDERS)));
        if ($unknown) throw ValidationException::withMessages(['letter_html_template' => 'Unknown placeholder: '.reset($unknown)]);
        return ($styles ? '<style>'.implode("\n", $styles).'</style>' : '').$clean;
    }

    public function render(OfficialLetter $letter, bool $forPdf = false, ?string $template = null, ?array $margins = null): string
    {
        $template = $this->sanitizeTemplate($template ?? (setting('letter_html_template') ?: $this->defaultTemplate()));
        $institution = app(SettingsService::class)->institution();
        $escaped = fn ($value) => e((string) ($value ?? ''));
        $block = fn ($parts) => implode('<br>', array_map(fn ($value) => nl2br($escaped($value)), array_filter($parts, fn ($v) => filled($v))));
        $safeLines = fn ($text) => implode('<br>', array_map($escaped, array_filter(preg_split('/\r\n|\r|\n|,/', (string) $text), fn ($v) => trim($v) !== '')));
        $attachments = $letter->relationLoaded('attachments') ? $letter->attachments : collect();
        $values = [
            'to' => $block([$letter->to_name, $letter->to_designation, $letter->to_organization, $letter->to_address]),
            'subject' => $escaped($letter->subject), 'content' => $this->sanitizeBody($letter->content ?? ''),
            'from' => $block([$letter->from_name, $letter->from_designation, $letter->from_department]),
            'ref_no' => $escaped($letter->reference_number), 'date' => $escaped(format_date($letter->letter_date)), 'category' => $escaped(Str::headline($letter->category)),
            'recipient_name' => $escaped($letter->to_name), 'recipient_designation' => $escaped($letter->to_designation), 'recipient_organization' => $escaped($letter->to_organization), 'recipient_address' => nl2br($escaped($letter->to_address)), 'recipient_email' => $escaped($letter->to_email),
            'sender_name' => $escaped($letter->from_name), 'sender_designation' => $escaped($letter->from_designation), 'sender_department' => $escaped($letter->from_department),
            'cc' => filled($letter->cc) ? 'CC:<br>'.$safeLines($letter->cc) : '',
            'signature_block' => '<br><br>________________________<br>'.$block([$letter->from_name, $letter->from_designation, $letter->from_department]),
            'attachments_list' => $attachments->isNotEmpty() ? 'Enclosures:<br>'.$block($attachments->pluck('original_name')->all()) : '',
            'institution_name' => $escaped(app(SettingsService::class)->businessName()), 'institution_tagline' => $escaped(setting('tagline')),
            'institution_logo' => $this->logo(), 'institution_address' => $escaped(setting('address') ?: $institution?->address),
            'institution_phone' => $escaped(setting('contact_phone') ?: $institution?->phone), 'institution_email' => $escaped(setting('contact_email') ?: $institution?->email),
            'institution_website' => $escaped($institution?->website), 'footer_text' => $escaped($margins['footer_text'] ?? (setting('letter_default_footer') ?: setting('footer_text', 'Developed by Vision Technologies'))),
        ];
        $map = []; foreach ($values as $key => $value) $map['{{'.$key.'}}'] = $value;
        $margin = fn ($key, $default) => max(0, min(50, (int) ($margins[$key] ?? setting('letter_margin_'.$key, $default))));
        $page = '@page { size: A4; margin: '.$margin('top', 15).'mm '.$margin('right', 18).'mm '.$margin('bottom', 15).'mm '.$margin('left', 18).'mm; }';
        return '<!doctype html><html><head><meta charset="utf-8"><style>'.$page.'</style></head><body>'.strtr($template, $map).'</body></html>';
    }

    private function logo(): string
    {
        $data = app(SettingsService::class)->logoDataUri();
        return $data ? '<img src="'.$data.'" height="75" style="max-width:100px" alt="Institution Logo">' : '';
    }
}

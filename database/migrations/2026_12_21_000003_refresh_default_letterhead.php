<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Correspondence\Services\LetterTemplateService;
use Modules\Settings\Services\SettingsService;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('settings')) return;
        $previousDefault = <<<'HTML'
<style>
body { font-family: DejaVu Sans, sans-serif; color: #222; font-size: 10pt; line-height: 1.45; }
table { width: 100%; border-collapse: collapse; }
.header td { vertical-align: middle; } .logo { width: 20%; } .identity { width: 80%; text-align: center; }
.institution { font-size: 16pt; font-weight: bold; } .rule { border-bottom: 2px solid #333; margin: 8px 0 16px; }
.date { text-align: right; } .subject { font-weight: bold; margin: 16px 0; } .content { margin: 15px 0 30px; }
.footer { border-top: 1px solid #999; margin-top: 25px; padding-top: 8px; text-align: center; font-size: 8pt; }
</style>
<table class="header"><tr><td class="logo">{{institution_logo}}</td><td class="identity"><div class="institution">{{institution_name}}</div><div>{{institution_tagline}}</div><div>{{institution_address}}</div><div>{{institution_phone}} {{institution_email}} {{institution_website}}</div></td></tr></table>
<div class="rule"></div><table><tr><td>Ref No: {{ref_no}}</td><td class="date">Date: {{date}}</td></tr></table>
<p>To,<br>{{to}}</p><p class="subject">Subject: {{subject}}</p><div class="content">{{content}}</div><p><br><br>________________________<br>{{from}}</p><div>{{cc}}</div><div>{{attachments_list}}</div><div class="footer">{{footer_text}}</div>
HTML;
        $current = DB::table('settings')->where('key', 'letter_html_template')->value('value');
        if ($current === $previousDefault) {
            DB::table('settings')->where('key', 'letter_html_template')->update(['value' => app(LetterTemplateService::class)->defaultTemplate(), 'updated_at' => now()]);
            app(SettingsService::class)->forget();
        }
    }
    public function down(): void { /* Preserve customized and current templates. */ }
};

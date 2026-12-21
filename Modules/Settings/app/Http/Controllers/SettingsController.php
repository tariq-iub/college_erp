<?php
namespace Modules\Settings\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Modules\DataLibrary\Models\Institution;
use Modules\Settings\Models\Setting;
use Modules\Settings\Services\SettingsService;

class SettingsController extends Controller
{
    public function index(Request $request, SettingsService $settings)
    {
        $institution = $settings->institution();
        $tab = in_array($request->query('tab'), ['institution', 'general', 'system', 'letter'], true) ? $request->query('tab') : 'institution';
        return view('settings::index', compact('institution', 'tab'));
    }

    public function institution(Request $request, SettingsService $settings)
    {
        $current = $settings->institution();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'], 'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'], 'website' => ['nullable', 'url:http,https', 'max:255'], 'address' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'], 'remove_logo' => ['nullable', 'boolean'],
        ]);
        if ($request->hasFile('logo')) app(\Modules\Settings\Services\InstitutionLogoService::class)->validate($request->file('logo'));
        unset($data['logo'], $data['remove_logo']);
        $oldFiles = []; $newFile = null;
        try {
            DB::transaction(function () use ($current, $data, $request, &$oldFiles, &$newFile) {
                DB::table('institution_creation_lock')->where('id', 1)->lockForUpdate()->first();
                $institution = $current ? Institution::whereKey($current->id)->lockForUpdate()->firstOrFail() : Institution::orderByDesc('is_active')->orderBy('id')->lockForUpdate()->first();
                if ($institution) $institution->update($data + ['is_active' => true]);
                else $institution = Institution::create($data + ['is_active' => true]);
                Institution::whereKeyNot($institution->id)->where('is_active', true)->update(['is_active' => false]);
                $this->replaceLogo($request, $institution, $oldFiles, $newFile);
            });
        } catch (\Throwable $e) {
            if ($newFile) Storage::disk('media')->delete($newFile);
            throw $e;
        }
        foreach ($oldFiles as $file) Storage::disk('media')->delete($file);
        $settings->forget();
        return redirect()->route('admin.settings.index', ['tab' => 'institution'])->with('success', 'Institution settings saved.');
    }

    public function general(Request $request, SettingsService $settings)
    {
        $data = $request->validate([
            'business_name' => ['nullable', 'string', 'max:200'], 'tagline' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'], 'contact_email' => ['nullable', 'email', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:1000'], 'address' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'], 'remove_logo' => ['nullable', 'boolean'],
        ]);
        if ($request->hasFile('logo')) app(\Modules\Settings\Services\InstitutionLogoService::class)->validate($request->file('logo'));
        $institution = $settings->institution();
        if (($request->hasFile('logo') || $request->boolean('remove_logo')) && ! $institution) {
            return back()->withInput()->withErrors(['logo' => 'Save the institution profile before managing its logo.']);
        }
        $oldFiles = []; $newFile = null;
        try {
            DB::transaction(function () use ($request, $data, $institution, &$oldFiles, &$newFile) {
                foreach (['business_name', 'tagline', 'contact_phone', 'contact_email', 'address'] as $key) $this->save('general', $key, $data[$key] ?? null);
                if (! empty($data['mail_password'])) $this->save('general', 'mail_password', Crypt::encryptString($data['mail_password']));
                if ($institution && ($request->hasFile('logo') || $request->boolean('remove_logo'))) {
                    $institution = Institution::whereKey($institution->id)->lockForUpdate()->firstOrFail();
                    $this->replaceLogo($request, $institution, $oldFiles, $newFile);
                }
            });
        } catch (\Throwable $e) {
            if ($newFile) Storage::disk('media')->delete($newFile);
            throw $e;
        }
        foreach ($oldFiles as $file) Storage::disk('media')->delete($file);
        $settings->forget();
        return redirect()->route('admin.settings.index', ['tab' => 'general'])->with('success', 'General settings saved.');
    }

    public function system(Request $request, SettingsService $settings)
    {
        $data = $request->validate([
            'currency_symbol' => ['required', 'string', 'max:12'], 'currency_position' => ['required', Rule::in(['left', 'right'])],
            'date_format' => ['required', Rule::in(['d-m-Y', 'd/m/Y', 'Y-m-d', 'd M Y'])],
            'time_format' => ['required', Rule::in(['H:i', 'h:i A'])], 'rows_per_page' => ['required', 'integer', 'min:1', 'max:100'],
            'footer_text' => ['nullable', 'string', 'max:255'],
        ]);
        DB::transaction(function () use ($data) { foreach ($data as $key => $value) $this->save('system', $key, (string) $value); });
        $settings->forget();
        return redirect()->route('admin.settings.index', ['tab' => 'system'])->with('success', 'System settings saved.');
    }

    public function letterFormat(Request $request, SettingsService $settings, \Modules\Correspondence\Services\LetterTemplateService $templates)
    {
        $data = $request->validate([
            'letter_html_template' => ['required', 'string', 'max:200000'], 'letter_ref_prefix' => ['required', 'string', 'max:80', 'regex:/\A(?=.*[A-Za-z0-9])[A-Za-z0-9_\/-]+\z/'],
            'letter_page_size' => ['required', Rule::in(['A4'])], 'letter_default_footer' => ['nullable', 'string', 'max:2000'],
            'letter_margin_top' => ['required', 'integer', 'between:0,50'], 'letter_margin_bottom' => ['required', 'integer', 'between:0,50'],
            'letter_margin_left' => ['required', 'integer', 'between:0,50'], 'letter_margin_right' => ['required', 'integer', 'between:0,50'],
        ]);
        $data['letter_html_template'] = $templates->sanitizeTemplate($data['letter_html_template']);
        DB::transaction(function () use ($data) { foreach ($data as $key => $value) $this->save('letter_format', $key, $value === null ? null : (string) $value); });
        $settings->forget();
        return redirect()->route('admin.settings.index', ['tab' => 'letter'])->with('success', 'Letter format saved.');
    }

    public function previewLetterFormat(Request $request, \Modules\Correspondence\Services\LetterTemplateService $templates)
    {
        $data = $request->validate(['letter_html_template' => ['required', 'string', 'max:200000'], 'letter_ref_prefix' => ['nullable', 'string', 'max:80', 'regex:/\A[A-Za-z0-9_\/-]+\z/'], 'letter_default_footer' => ['nullable', 'string', 'max:2000'], 'letter_margin_top' => ['nullable', 'integer', 'between:0,50'], 'letter_margin_bottom' => ['nullable', 'integer', 'between:0,50'], 'letter_margin_left' => ['nullable', 'integer', 'between:0,50'], 'letter_margin_right' => ['nullable', 'integer', 'between:0,50']]);
        $sample = new \Modules\Correspondence\Models\OfficialLetter(['reference_number' => ($data['letter_ref_prefix'] ?? setting('letter_ref_prefix', 'INST/CORR')).'/'.now()->year.'/0001', 'letter_date' => now(), 'category' => 'official_letter', 'to_name' => 'Dr. Ayesha Khan', 'to_designation' => 'Registrar', 'to_organization' => 'Example University', 'to_address' => 'University Road', 'from_name' => 'College Principal', 'from_designation' => 'Principal', 'subject' => 'Sample Official Correspondence', 'content' => '<p>This is a sample letter to preview the institutional letterhead.</p>', 'cc' => 'Office of the Registrar']);
        $sample->setRelation('attachments', collect());
        $margins = []; foreach (['top', 'bottom', 'left', 'right'] as $name) if (isset($data['letter_margin_'.$name])) $margins[$name] = $data['letter_margin_'.$name];
        if (array_key_exists('letter_default_footer', $data)) $margins['footer_text'] = $data['letter_default_footer'] ?: setting('footer_text', 'Developed by Vision Technologies');
        return response($templates->render($sample, false, $data['letter_html_template'], $margins))->header('Content-Security-Policy', "default-src 'none'; style-src 'unsafe-inline'; img-src data:; base-uri 'none'; form-action 'none'");
    }

    public function resetLetterFormat(\Modules\Correspondence\Services\LetterTemplateService $templates)
    {
        $this->save('letter_format', 'letter_html_template', $templates->defaultTemplate());
        return redirect()->route('admin.settings.index', ['tab' => 'letter'])->with('success', 'Default letter template restored.');
    }

    private function save(string $group, string $key, ?string $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['group' => $group, 'value' => $value]);
    }

    private function replaceLogo(Request $request, Institution $institution, array &$oldFiles, ?string &$newFile): void
    {
        if (! $request->hasFile('logo') && ! $request->boolean('remove_logo')) return;
        $old = $institution->media()->where('collection_name', 'logo')->get();
        $oldFiles = $old->pluck('file_name')->all();
        if ($request->hasFile('logo')) $newFile = $institution->addMedia($request->file('logo'), 'logo')->file_name;
        $institution->media()->whereIn('id', $old->modelKeys())->delete();
    }
}

<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Settings\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['currency_symbol' => 'PKR', 'currency_position' => 'left', 'date_format' => 'd-m-Y', 'time_format' => 'H:i', 'rows_per_page' => '15', 'footer_text' => 'Developed by Vision Technologies'] as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['group' => 'system', 'value' => $value]);
        }
        foreach (['business_name', 'tagline', 'contact_phone', 'contact_email', 'address'] as $key) {
            Setting::firstOrCreate(['key' => $key], ['group' => 'general', 'value' => null]);
        }
        foreach (['letter_html_template' => app(\Modules\Correspondence\Services\LetterTemplateService::class)->defaultTemplate(), 'letter_ref_prefix' => 'INST/CORR', 'letter_page_size' => 'A4', 'letter_margin_top' => '15', 'letter_margin_bottom' => '15', 'letter_margin_left' => '18', 'letter_margin_right' => '18', 'letter_default_footer' => null] as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['group' => 'letter_format', 'value' => $value]);
        }
    }
}

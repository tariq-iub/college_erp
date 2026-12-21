<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Modules\DataLibrary\Models\FeeHead;
use Modules\DataLibrary\Models\FeeTemplate;
class ExampleFeeTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $template = FeeTemplate::withTrashed()->firstOrCreate(['title' => 'Standard Fee Template'], ['is_active' => false]);
        $data = [
            'Admission Fee' => '5000.00',
            'Registration Fee' => '2500.00',
            'Tuition Fee' => '35000.00',
            'Library Fund' => '1000.00',
            'Examination Fee' => '2000.00',
            'Sports Fund' => '500.00'
        ];
        foreach ($data as $name => $amount) {
            $head = FeeHead::withTrashed()->firstOrCreate(['title' => $name], ['is_active' => true]);
            $template->heads()->firstOrCreate(['fee_head_id' => $head->id], ['amount' => $amount, 'sort_order' => 0, 'is_refundable' => false, 'is_optional' => false]);
        }
    }
}

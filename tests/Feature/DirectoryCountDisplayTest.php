<?php

namespace Tests\Feature;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class DirectoryCountDisplayTest extends TestCase
{
    public function test_paginated_cards_hide_header_counts_and_keep_footer_for_empty_and_single_page(): void
    {
        foreach ([0, 1] as $count) {
            $records = new LengthAwarePaginator(array_fill(0, $count, 'record'), $count, 15);
            $html = Blade::render('<x-directory-table title="Example Directory" :records="$records" record-label="record" count-position="header-right">Content</x-directory-table>', compact('records'));
            $this->assertStringNotContainsString('meta-chip', $html);
            $this->assertStringContainsString($count ? 'Showing 1 to 1 of 1 Results' : 'Showing 0 of 0 Results', $html);
            $this->assertStringContainsString('aria-current="page"', $html);
        }
    }

    public function test_non_paginated_card_displays_title_case_count_on_the_right(): void
    {
        $records = collect(['one', 'two']);
        $html = Blade::render('<x-directory-table title="Example" :records="$records" record-label="entry">Content</x-directory-table>', compact('records'));
        $this->assertStringContainsString('2 Entries', $html);
        $this->assertStringContainsString('ms-auto', $html);
        $this->assertStringNotContainsString('card-footer', $html);
    }
}

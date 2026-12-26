<?php

namespace Modules\DataLibrary\Services;

use Modules\DataLibrary\Contracts\FeeCatalog;
use Modules\DataLibrary\Models\FeeHead;
use Modules\DataLibrary\Models\FeeTemplateHead;

class FeeCatalogService implements FeeCatalog
{
    public function heads(): array
    {
        return FeeHead::withTrashed()->orderBy('title')->get()->mapWithKeys(fn (FeeHead $head) => [$head->id => (object) [
            'id' => $head->id, 'title' => $head->title, 'is_active' => $head->is_active && ! $head->trashed(),
        ]])->all();
    }

    public function templateAmounts(int $templateId): array
    {
        return FeeTemplateHead::where('fee_template_id', $templateId)->pluck('amount', 'fee_head_id')->map(fn ($amount) => (string) $amount)->all();
    }
}

<?php

namespace Modules\DataLibrary\Contracts;

/** Fee heads and fee templates that Data Library publishes to other modules. */
interface FeeCatalog
{
    /**
     * Fee heads keyed by ID, ordered by title, including inactive and deleted heads.
     *
     * @return array<int, object{id: int, title: string, is_active: bool}>
     */
    public function heads(): array;

    /**
     * Amounts of a fee template keyed by fee head ID.
     *
     * @return array<int, string>
     */
    public function templateAmounts(int $templateId): array;
}

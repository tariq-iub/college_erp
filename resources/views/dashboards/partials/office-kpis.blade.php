{{-- Figures shared by the super administrator and administrator dashboards. --}}
@php
    $collectedShare = ($billed ?? 0) > 0 ? 100 * $collected / $billed : null;
@endphp
<x-dashboard.kpi-card label="Active Students" :value="$activeStudents ?? null" icon="users" tone="teal" :href="$link('students.index')"
    :trend="isset($new) ? '+'.number_format($new).' this month' : null" trend-tone="{{ ($new ?? 0) > 0 ? 'good' : 'neutral' }}"
    :hint="isset($newLastMonth) ? number_format($newLastMonth).' by this day last month' : null" />
<x-dashboard.kpi-card label="Active Sessions & Programs" :value="isset($offers) ? $sessions.' / '.count($offers) : null" icon="school" tone="indigo" :href="$link('session-programs.index')" :hint="($current ?? null) ? 'Current: '.$current : null" />
<x-dashboard.kpi-card label="Fee Collected" :value="$collected ?? null" money icon="cash" tone="teal" :href="$link('challans.index')" :progress="$collectedShare"
    :trend="$collectedShare !== null ? number_format($collectedShare).'% collected' : null" trend-tone="good" :spark="array_column($trend ?? [], 1)" />
<x-dashboard.kpi-card label="Net Receivables" :value="$balance ?? null" money icon="wallet" tone="rose" :href="$link('finance.ledgers.index')"
    :trend="isset($overdueCount) ? ($overdueCount ? number_format($overdueCount).' overdue' : 'None overdue') : null" trend-tone="{{ ($overdueCount ?? 0) ? 'bad' : 'good' }}" :spark="array_column($trend ?? [], 2)" />

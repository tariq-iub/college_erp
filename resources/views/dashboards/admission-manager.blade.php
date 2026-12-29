@extends('dashboards.workspace', ['heading' => 'Admissions Dashboard'])
@section('panels')
<div class="dash-kpis">
    <x-dashboard.kpi-card label="Total Applicants" :value="$students ?? null" icon="users" tone="indigo" :href="$link('students.index')" :hint="isset($openInquiries) ? number_format($openInquiries).' open '.Str::plural('inquiry', $openInquiries) : null" />
    <x-dashboard.kpi-card label="Active Session Enrolled" :value="isset($growth) ? $growth['added'] : null" icon="user-check" tone="teal" :href="$link('registrations.index')"
        :trend="isset($new) ? '+'.number_format($new).' this month' : null" trend-tone="{{ ($new ?? 0) > 0 ? 'good' : 'neutral' }}" :hint="$period" :spark="$growth['chart']['series'][0]['data'] ?? []" />
    <x-dashboard.kpi-card label="Pending Document Verifications" :value="$pendingDocs ?? null" icon="files" tone="rose" :hint="isset($required) ? 'Fewer than '.$required.' required files' : null" />
    <x-dashboard.kpi-card label="Admission Tests Completed" :value="$tests ?? null" icon="clipboard-check" tone="amber" />
    <x-dashboard.kpi-card label="Applied Inquiries" :value="$appliedInquiries ?? null" icon="circle-check" tone="teal" :href="$link('admission-inquiries.index')" />
</div>
<div class="row">
    @isset($growth)<div class="col-xl-8">@include('dashboards.partials.growth')</div>@endisset
    @isset($demographics)<div class="col-xl-4">@include('dashboards.partials.demographics')</div>@endisset
</div>
<div class="row">
    <div class="col-lg-6 col-xl-4">@include('dashboards.partials.intake')</div>
    <div class="col-lg-6 col-xl-4"><x-dashboard.calendar-widget :data="$calendar" /></div>
    <div class="col-xl-4"><x-dashboard.noticeboard-widget :items="$noticeboard" :all="$link('admin.announcements.index')" /></div>
</div>
@isset($missing)
<div class="row">
    <div class="col-xl-5">
        @include('dashboards.partials.table', ['titleText' => 'Incomplete Documents', 'columns' => ['Student', 'Uploaded', 'Review'], 'emptyText' => 'Every student has the required documents.',
            'rows' => collect($missing)->map(fn ($s) => [$s['first_name'].' '.$s['last_name'], ($s['uploaded'] ?? 0).' / '.$required, ['Documents', $link('students.documents.index', $s['id']), 'outline-primary']])])
    </div>
    <div class="col-xl-7">
        @include('dashboards.partials.table', ['titleText' => 'Recent Admission Tests', 'columns' => ['Student', 'Marks', 'Program'], 'emptyText' => 'No admission tests recorded yet.',
            'rows' => collect($results)->map(fn ($r) => [[$r[1], $link('students.test-marks', $r[0])], $r[2], $r[3]])])
    </div>
</div>
@endisset
@endsection

{{-- Rows 2 and 3 of the institution-wide dashboards. Each panel appears only when the role may open its records. --}}
@isset($revenue)
<div class="row">
    <div class="col-xl-{{ isset($growth) ? 8 : 12 }}">@include('dashboards.partials.revenue')</div>
    @isset($growth)<div class="col-xl-4">@include('dashboards.partials.growth')</div>@endisset
</div>
@endisset
<div class="row">
    @isset($demographics)<div class="col-lg-6 col-xl-4">@include('dashboards.partials.demographics')</div>@endisset
    @isset($staffAttendance)
        <div class="col-lg-6 col-xl-4"><x-dashboard.attendance-heatmap :data="$staffAttendance" empty-text="Records appear here when staff check in." /></div>
    @endisset
    @isset($studentAttendance)
        <div class="col-lg-6 col-xl-4"><x-dashboard.attendance-heatmap :data="$studentAttendance" empty-text="Records appear here when teachers mark a lecture." /></div>
    @endisset
</div>

@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports')

@php
    $sections = [
        'Academic Reports' => ['ti-school', 'primary'],
        'Financial Reports' => ['ti-report-money', 'accent'],
    ];
    $icons = [
        'academic-reports.strength' => 'ti-users-group',
        'academic-reports.registration-return' => 'ti-file-certificate',
        'academic-reports.attendance' => 'ti-calendar-exclamation',
        'academic-reports.results' => 'ti-certificate',
        'financial-reports.defaulters' => 'ti-user-exclamation',
        'financial-reports.collections' => 'ti-receipt',
        'financial-reports.income' => 'ti-chart-bar',
        'financial-reports.trial-balance' => 'ti-scale',
    ];
@endphp

@section('content')
<div class="content">
    <x-page-header title="Reports" subtitle="Each report can be filtered and downloaded as a CSV file." />
    @include('partials.alerts')
    @if ($groups)
        <div class="row g-4">
            @foreach ($groups as $heading => $reports)
                @php([$sectionIcon, $tone] = $sections[$heading] ?? ['ti-report-analytics', 'primary'])
                <div @class(['col-12', 'col-md-6' => count($groups) > 1])>
                    <section class="card h-100 mb-0 report-panel report-panel--{{ $tone }}" aria-labelledby="report-group-{{ $loop->iteration }}">
                        <div class="card-header d-flex align-items-center gap-3">
                            <span class="report-icon report-icon--section"><i class="ti {{ $sectionIcon }}" aria-hidden="true"></i></span>
                            <h2 class="fs-17 mb-0" id="report-group-{{ $loop->iteration }}">{{ $heading }}</h2>
                        </div>
                        <div class="card-body">
                            <ul class="report-list list-unstyled mb-0">
                                @foreach ($reports as $route => [$title, $description])
                                    <li>
                                        <a href="{{ route($route) }}" class="report-link">
                                            <span class="report-icon"><i class="ti {{ $icons[$route] ?? 'ti-file-analytics' }}" aria-hidden="true"></i></span>
                                            <span class="report-text"><strong>{{ $title }}</strong><small>{{ $description }}</small></span>
                                            <i class="ti ti-chevron-right report-arrow" aria-hidden="true"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </section>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">Your role has no reports yet. Ask an administrator to grant Academic Reports or Financial Reports.</div>
    @endif
</div>
@endsection

@push('css')
<style>
    .report-panel--primary { --report-text: var(--erp-primary-text); --report-soft: var(--erp-primary-soft); --report-edge: var(--erp-primary-border); }
    .report-panel--accent { --report-text: var(--erp-accent-text); --report-soft: var(--erp-accent-soft); --report-edge: var(--erp-accent-border); }
    .report-icon { display: inline-flex; flex: 0 0 2.5rem; align-items: center; justify-content: center; width: 2.5rem; height: 2.5rem; border: 1px solid var(--report-edge); border-radius: 10px; background: var(--report-soft); color: var(--report-text); font-size: 1.25rem; }
    .report-icon--section { flex-basis: 2.75rem; width: 2.75rem; height: 2.75rem; border-radius: 12px; font-size: 1.5rem; }
    .report-list { display: grid; gap: .75rem; }
    .report-link { display: flex; align-items: center; gap: .9rem; min-height: 5rem; padding: .85rem 1rem; border: 1px solid var(--erp-border); border-radius: 12px; background: var(--erp-surface); color: var(--erp-text); text-decoration: none; transition: background-color .15s ease, border-color .15s ease; }
    .report-text { flex: 1 1 auto; min-width: 0; }
    .report-text strong { display: block; color: var(--erp-heading); font-weight: 600; line-height: 1.35; }
    .report-text small { display: block; margin-top: .15rem; color: var(--erp-muted); font-size: .8125rem; line-height: 1.45; }
    .report-arrow { color: var(--erp-muted); font-size: 1.1rem; transition: color .15s ease, transform .15s ease; }
    .report-link:hover, .report-link:focus-visible { border-color: var(--report-edge); background: var(--report-soft); color: var(--erp-text); }
    .report-link:focus-visible { outline: 2px solid var(--erp-focus); outline-offset: 2px; }
    .report-link:hover .report-arrow, .report-link:focus-visible .report-arrow { color: var(--report-text); transform: translateX(3px); }
    @media (prefers-reduced-motion: reduce) { .report-link, .report-arrow { transition: none; } }
</style>
@endpush

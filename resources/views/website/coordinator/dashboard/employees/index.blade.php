@extends('website.coordinator.dashboard.layout')

@section('title', cms('coordinator.dashboard_employees.page_title', 'لوحة المنسق — الموظفون'))

@php
  $ico = '/assets/website/icons/coordinator/dashboard';
  $searchPlaceholder = cms('coordinator.dashboard_employees.search_placeholder', 'البحث باسم الموظف أو رقم الهوية...');
  $kpisCards = [
      [
          'accent' => 'navy',
          'title' => cms('coordinator.dashboard_employees.kpi_total_title', 'إجمالي الموظفين'),
          'icon' => "{$ico}/kpi-users.svg",
          'icon_size' => 18,
          'value' => $kpis['total_employees'],
          'sub' => cms('coordinator.dashboard_employees.kpi_total_sub', 'الموظفون المسجّلون'),
          'wide_mobile' => false,
      ],
      [
          'accent' => 'gold',
          'title' => cms('coordinator.dashboard_employees.kpi_completed_title', 'المكتمل تدريبهم'),
          'icon' => "{$ico}/kpi-completed.svg",
          'icon_size' => 18,
          'value' => $kpis['completed_training'],
          'sub' => cms('coordinator.dashboard_employees.kpi_completed_sub', 'الموظفون الذين أكملوا التدريب'),
          'wide_mobile' => false,
      ],
      [
          'accent' => 'green',
          'title' => cms('coordinator.dashboard_employees.kpi_certified_title', 'الحاصلون على شهادات'),
          'icon' => "{$ico}/kpi-certificates.svg",
          'icon_size' => 22,
          'value' => $kpis['certified_employees'],
          'sub' => cms('coordinator.dashboard_employees.kpi_certified_sub', 'الموظفون الحاصلون على شهادات'),
          'wide_mobile' => true,
      ],
  ];
  $statusOptions = [
      '' => cms('coordinator.dashboard_employees.filter_all', 'كل الحالات'),
      'completed' => cms('coordinator.dashboard_employees.status_completed', 'مكتملة'),
      'in_progress' => cms('coordinator.dashboard_employees.status_in_progress', 'قيد التدريب'),
      'not_started' => cms('coordinator.dashboard_employees.status_not_started', 'لم يبدأ'),
  ];
@endphp

@section('topbar_start')
  <form method="GET" action="{{ route('coordinator.employees.index') }}" class="cd-search" role="search">
    @if ($status !== '')
      <input type="hidden" name="status" value="{{ $status }}" />
    @endif
    <img src="{{ $ico }}/search.svg" alt="" aria-hidden="true" width="16" height="16" class="cd-search-ico" />
    <input
      type="search"
      name="q"
      value="{{ $search }}"
      placeholder="{{ $searchPlaceholder }}"
      aria-label="{{ cms('coordinator.dashboard_employees.search_label', 'البحث باسم الموظف أو رقم الهوية') }}"
    />
  </form>
@endsection

@section('content')
  {{-- Page Header (Figma 4493:16627 / 4493:16636) --}}
  <div class="cd-page-head">
    <h1>{{ cms('coordinator.dashboard_employees.heading', 'الموظفون') }}</h1>
    <p>{{ cms('coordinator.dashboard_employees.subtitle', 'عرض وإدارة بيانات موظفي الجهة.') }}</p>
  </div>

  {{-- Mobile Search Input (Figma 4493:16617) --}}
  <form method="GET" action="{{ route('coordinator.employees.index') }}" class="cd-search cd-search--mobile" role="search">
    @if ($status !== '')
      <input type="hidden" name="status" value="{{ $status }}" />
    @endif
    <img src="{{ $ico }}/search.svg" alt="" aria-hidden="true" width="16" height="16" class="cd-search-ico" />
    <input
      type="search"
      name="q"
      value="{{ $search }}"
      placeholder="{{ $searchPlaceholder }}"
      aria-label="{{ cms('coordinator.dashboard_employees.search_label', 'البحث باسم الموظف أو رقم الهوية') }}"
    />
  </form>

  {{-- 3 KPI Stat Cards (Figma 4489:22672 / 4489:22845) --}}
  <section class="cd-kpis cd-kpis--3" aria-label="{{ cms('coordinator.dashboard_employees.kpis_aria', 'إحصائيات الموظفين') }}">
    @foreach ($kpisCards as $card)
      <article class="cd-kpi cd-kpi--{{ $card['accent'] }} {{ $card['wide_mobile'] ? 'cd-kpi--wide-mobile' : '' }}">
        <div class="cd-kpi-head">
          <span class="cd-kpi-ico cd-kpi-ico--{{ $card['accent'] }}" aria-hidden="true">
            <img src="{{ $card['icon'] }}" alt="" width="{{ $card['icon_size'] }}" height="{{ $card['icon_size'] }}" />
          </span>
          <h2 class="cd-kpi-title cd-kpi-title--slate">{{ $card['title'] }}</h2>
        </div>
        <p class="cd-kpi-val {{ $card['wide_mobile'] ? 'cd-kpi-val--wide-mobile' : '' }}">{{ $card['value'] }}</p>
        <p class="cd-kpi-sub">{{ $card['sub'] }}</p>
      </article>
    @endforeach
  </section>

  {{-- Employees Directory Card (Figma 4489:22703 / 4489:22878) --}}
  <section class="cd-card cd-card--employees" aria-labelledby="cd-employees-list-title">
    <div class="cd-card-toolbar">
      <h2 id="cd-employees-list-title" class="cd-card-title cd-card-title--lg cd-desktop-only">
        {{ cms('coordinator.dashboard_employees.list_title', 'قائمة الموظفين') }}
      </h2>

      <form method="GET" action="{{ route('coordinator.employees.index') }}" class="cd-filter-form" data-auto-submit>
        @if ($search !== '')
          <input type="hidden" name="q" value="{{ $search }}" />
        @endif
        <label class="visually-hidden" for="cd-status-filter">{{ cms('coordinator.dashboard_employees.filter_label', 'تصفية حسب الحالة') }}</label>
        <div class="cd-select-wrap">
          <span class="cd-select-face" aria-hidden="true">
            <span>{{ $statusOptions[$status] ?? $statusOptions[''] }}</span>
            <img src="{{ $ico }}/chevron-down.svg" alt="" width="18" height="18" class="cd-select-ico" />
          </span>
          <select id="cd-status-filter" name="status" class="cd-select-native">
            @foreach ($statusOptions as $val => $label)
              <option value="{{ $val }}" @selected($status === $val)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
      </form>
    </div>

    @if ($employees->isEmpty())
      <div class="cd-empty">
        <p>
          @if ($search !== '' || $status !== '')
            {{ cms('coordinator.dashboard_employees.no_match', 'لا يوجد موظفون مطابقون لمعايير البحث أو التصفية.') }}
          @else
            {{ cms('coordinator.dashboard_employees.empty', 'لا يوجد موظفون مسجّلون لجهتك حتى الآن.') }}
          @endif
        </p>
        @if ($search !== '' || $status !== '')
          <a href="{{ route('coordinator.employees.index') }}" class="cd-empty-link">{{ cms('coordinator.dashboard_employees.reset_filters', 'عرض جميع الموظفين') }}</a>
        @endif
      </div>
    @else
      {{-- Desktop Table (6 columns, Figma 4489:22726) --}}
      <div class="cd-table-desktop">
        <div class="cd-thead cd-cols-employees" role="row">
          <span role="columnheader">{{ cms('coordinator.dashboard_employees.col_name', 'الاسم بالكامل') }}</span>
          <span role="columnheader">{{ cms('coordinator.dashboard_employees.col_id', 'رقم الهوية') }}</span>
          <span role="columnheader">{{ cms('coordinator.dashboard_employees.col_email', 'البريد الإلكتروني') }}</span>
          <span role="columnheader">{{ cms('coordinator.dashboard_employees.col_status', 'الحالة') }}</span>
          <span role="columnheader">{{ cms('coordinator.dashboard_employees.col_commitment', 'نسبة الالتزام') }}</span>
          <span role="columnheader">{{ cms('coordinator.dashboard_employees.col_more', 'المزيد') }}</span>
        </div>

        <div class="cd-tbody">
          @foreach ($employees as $emp)
            <div class="cd-trow cd-cols-employees" role="row">
              <span class="cd-cell-navy" role="cell">{{ $emp['short_name'] }}</span>
              <span class="cd-cell-mono" dir="ltr" role="cell">{{ $emp['masked_national_id'] }}</span>
              <span class="cd-cell-mono" dir="ltr" role="cell">{{ $emp['email'] }}</span>
              <span class="cd-cell-status" role="cell">
                <span class="cd-pill cd-pill--{{ $emp['status'] }}">{{ $emp['status_label'] }}</span>
              </span>
              <span class="cd-cell-num" role="cell">{{ $emp['commitment_percent'] }}%</span>
              <span class="cd-cell-action" role="cell">
                <a href="{{ route('coordinator.employees.show', $emp['id']) }}" class="cd-detail-btn">
                  {{ cms('coordinator.dashboard_employees.view_details', 'عرض التفاصيل') }}
                </a>
              </span>
            </div>
          @endforeach
        </div>
      </div>

      {{-- Mobile Accordion Table (2 columns + expandable details, Figma 4489:22895) --}}
      <div class="cd-table-mobile">
        <div class="cd-mhead">
          <span>{{ cms('coordinator.dashboard_employees.col_name_mobile', 'اسم الموظف') }}</span>
          <span>{{ cms('coordinator.dashboard_employees.col_status', 'الحالة') }}</span>
        </div>

        <div class="cd-mlist">
          @foreach ($employees as $index => $emp)
            @php $expanded = $index === 0; @endphp
            <div class="cd-mrow {{ $expanded ? 'is-open' : '' }}" data-accordion-row>
              <button
                type="button"
                class="cd-mrow-trigger"
                aria-expanded="{{ $expanded ? 'true' : 'false' }}"
                data-accordion-toggle
              >
                <span class="cd-mrow-main">
                  <span class="cd-mrow-toggle-ico" aria-hidden="true">
                    <img src="{{ $ico }}/square-plus.svg" alt="" width="18" height="18" class="cd-ico-plus" />
                    <img src="{{ $ico }}/square-minus.svg" alt="" width="18" height="18" class="cd-ico-minus" />
                  </span>
                  <span class="cd-mrow-title">{{ $emp['short_name'] }}</span>
                </span>
                <span class="cd-pill cd-pill--{{ $emp['status'] }}">{{ $emp['status_label'] }}</span>
              </button>

              <div class="cd-mrow-panel cd-mrow-panel--emp" @if (! $expanded) hidden @endif data-accordion-panel>
                <p>{{ cms('coordinator.dashboard_employees.col_id', 'رقم الهوية') }} : <span dir="ltr">{{ $emp['masked_national_id'] }}</span></p>
                <p>{{ cms('coordinator.dashboard_employees.col_email', 'البريد الإلكتروني') }} : <span dir="ltr">{{ $emp['email'] }}</span></p>
                <p>{{ cms('coordinator.dashboard_employees.col_commitment', 'نسبة الالتزام') }} : {{ $emp['commitment_percent'] }}%</p>
                <div class="cd-mrow-actions">
                  <a href="{{ route('coordinator.employees.show', $emp['id']) }}" class="cd-detail-btn cd-detail-btn--sm">
                    {{ cms('coordinator.dashboard_employees.view_details', 'عرض التفاصيل') }}
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      {{-- Pagination Footer (Figma 4489:22781 / 4489:22931) --}}
      <div class="cd-pagination-bar">
        <p class="cd-pagination-summary">
          عرض {{ $employees->firstItem() }} إلى {{ $employees->lastItem() }} من {{ $employees->total() }} موظفًا
        </p>

        <nav class="cd-pager" aria-label="{{ cms('coordinator.dashboard_employees.pagination_aria', 'ترقيم الصفحات') }}">
          @if ($employees->onFirstPage())
            <span class="cd-page-btn is-disabled" aria-disabled="true">›</span>
          @else
            <a href="{{ $employees->previousPageUrl() }}" class="cd-page-btn" rel="prev" aria-label="{{ cms('coordinator.dashboard_employees.prev_page', 'السابق') }}">›</a>
          @endif

          @for ($p = 1; $p <= $employees->lastPage(); $p++)
            @if ($p === $employees->currentPage())
              <span class="cd-page-btn is-active" aria-current="page">{{ $p }}</span>
            @else
              <a href="{{ $employees->url($p) }}" class="cd-page-btn">{{ $p }}</a>
            @endif
          @endfor

          @if ($employees->hasMorePages())
            <a href="{{ $employees->nextPageUrl() }}" class="cd-page-btn" rel="next" aria-label="{{ cms('coordinator.dashboard_employees.next_page', 'التالي') }}">‹</a>
          @else
            <span class="cd-page-btn is-disabled" aria-disabled="true">‹</span>
          @endif
        </nav>
      </div>
    @endif
  </section>
@endsection

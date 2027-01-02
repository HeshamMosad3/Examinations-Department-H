@extends('website.coordinator.dashboard.layout')

@section('title', cms('coordinator.dashboard_home.page_title', 'لوحة المنسق — الرئيسية'))

@php
  $ico = '/assets/website/icons/coordinator/dashboard';
  $searchPlaceholder = cms('coordinator.dashboard_home.search_placeholder', 'البحث عن دورة.....');
  $kpisCards = [
      [
          'accent' => 'navy',
          'title' => cms('coordinator.dashboard_home.kpi_employees_title', 'إجمالي الموظفين'),
          'icon' => "{$ico}/kpi-users.svg",
          'icon_size' => 18,
          'value' => $kpis['total_employees'],
          'sub' => cms('coordinator.dashboard_home.kpi_employees_sub', 'الموظفون المسجّلون'),
      ],
      [
          'accent' => 'purple',
          'title' => cms('coordinator.dashboard_home.kpi_courses_title', 'عدد الدورات'),
          'icon' => "{$ico}/kpi-courses.svg",
          'icon_size' => 20,
          'value' => $kpis['total_courses'],
          'sub' => cms('coordinator.dashboard_home.kpi_courses_sub', 'دورات شاركت فيها الجهة'),
      ],
      [
          'accent' => 'gold',
          'title' => cms('coordinator.dashboard_home.kpi_upcoming_title', 'الدورات القادمة'),
          'icon' => "{$ico}/kpi-upcoming.svg",
          'icon_size' => 20,
          'value' => $kpis['upcoming_courses'],
          'sub' => cms('coordinator.dashboard_home.kpi_upcoming_sub', 'دورات لم يبدأ تنفيذها بعد'),
      ],
      [
          'accent' => 'green',
          'title' => cms('coordinator.dashboard_home.kpi_attendance_title', 'نسبة الحضور'),
          'icon' => "{$ico}/kpi-attendance.svg",
          'icon_size' => 18,
          'value' => $kpis['attendance_rate'] . '%',
          'sub' => cms('coordinator.dashboard_home.kpi_attendance_sub', 'من سجلات الحضور والغياب'),
      ],
  ];
@endphp

@section('topbar_start')
  <form method="GET" action="{{ route('coordinator.dashboard') }}" class="cd-search" role="search">
    <img src="{{ $ico }}/search.svg" alt="" aria-hidden="true" width="16" height="16" class="cd-search-ico" />
    <input
      type="search"
      name="q"
      value="{{ $search }}"
      placeholder="{{ $searchPlaceholder }}"
      aria-label="{{ cms('coordinator.dashboard_home.search_label', 'البحث عن دورة') }}"
    />
  </form>
@endsection

@section('content')
  {{-- Mobile Search Input (Figma 4489:22493) --}}
  <form method="GET" action="{{ route('coordinator.dashboard') }}" class="cd-search cd-search--mobile" role="search">
    <img src="{{ $ico }}/search.svg" alt="" aria-hidden="true" width="16" height="16" class="cd-search-ico" />
    <input
      type="search"
      name="q"
      value="{{ $search }}"
      placeholder="{{ cms('coordinator.dashboard_home.search_placeholder_mobile', 'البحث عن دورة....') }}"
      aria-label="{{ cms('coordinator.dashboard_home.search_label', 'البحث عن دورة') }}"
    />
  </form>

  {{-- Welcome Banner (Figma 4489:22347 / 4489:22499) --}}
  <section class="cd-hero" aria-labelledby="cd-hero-title">
    <div class="cd-hero-body">
      <div class="cd-hero-eyebrow">
        <span class="cd-hero-line" aria-hidden="true"></span>
        <span>{{ cms('coordinator.dashboard_home.eyebrow', 'لوحة متابعة للجهات الحكومية والخاصة') }}</span>
      </div>
      <h1 id="cd-hero-title">{{ cms('coordinator.dashboard_home.welcome_prefix', 'مرحبًا') }} {{ $coordinator->name }}</h1>
      <p>{{ cms('coordinator.dashboard_home.welcome_subtitle', 'تابع تدريب منسوبي جهتك، وأدر ترشيحاتهم من مكان واحد.') }}</p>
    </div>

    <div class="cd-hero-date">
      <img src="{{ $ico }}/calendar-white.svg" alt="" aria-hidden="true" width="14" height="14" />
      <span>{{ $today_label }}</span>
    </div>
  </section>

  {{-- 4 KPI Stat Cards (Figma 4489:22361 / 4489:22511) --}}
  <section class="cd-kpis cd-kpis--4" aria-label="{{ cms('coordinator.dashboard_home.kpis_aria', 'المؤشرات الرئيسية') }}">
    @foreach ($kpisCards as $card)
      <article class="cd-kpi cd-kpi--{{ $card['accent'] }}">
        <div class="cd-kpi-head">
          <span class="cd-kpi-ico cd-kpi-ico--{{ $card['accent'] }}" aria-hidden="true">
            <img src="{{ $card['icon'] }}" alt="" width="{{ $card['icon_size'] }}" height="{{ $card['icon_size'] }}" />
          </span>
          <h2 class="cd-kpi-title">{{ $card['title'] }}</h2>
        </div>
        <p class="cd-kpi-val">{{ $card['value'] }}</p>
        <p class="cd-kpi-sub">{{ $card['sub'] }}</p>
      </article>
    @endforeach
  </section>

  {{-- Latest Training Courses Card (Figma 4489:22400 / 4492:16557) --}}
  <section class="cd-card" id="latest-courses" aria-labelledby="cd-courses-title">
    <div class="cd-card-head">
      <h2 id="cd-courses-title" class="cd-card-title">{{ cms('coordinator.dashboard_home.courses_title', 'آخر الدورات التدريبية') }}</h2>
      @if ($search !== '')
        <a href="{{ route('coordinator.dashboard') }}" class="cd-clear-filter">{{ cms('coordinator.dashboard_home.clear_search', 'إلغاء البحث') }}</a>
      @endif
    </div>

    @if (empty($courses))
      <div class="cd-empty">
        <p>
          @if ($search !== '')
            {{ cms('coordinator.dashboard_home.courses_no_match', 'لا توجد دورات مطابقة لبحثك حاليًا.') }}
          @else
            {{ cms('coordinator.dashboard_home.courses_empty', 'لا توجد دورات مسجلة لجهتك حتى الآن.') }}
          @endif
        </p>
        @if ($search === '')
          <a href="{{ route('initiative.show') }}#nomination" class="cd-empty-link">{{ cms('coordinator.dashboard_home.nominate_cta', 'رشّح منسوبي جهتك الآن') }}</a>
        @endif
      </div>
    @else
      {{-- Desktop Table (4 columns) --}}
      <div class="cd-table-desktop">
        <div class="cd-thead cd-cols-home-courses" role="row">
          <span role="columnheader">{{ cms('coordinator.dashboard_home.col_course', 'اسم الدورة') }}</span>
          <span role="columnheader">{{ cms('coordinator.dashboard_home.col_date', 'الموعد') }}</span>
          <span role="columnheader">{{ cms('coordinator.dashboard_home.col_nominees', 'المرشّحون') }}</span>
          <span role="columnheader">{{ cms('coordinator.dashboard_home.col_status', 'الحالة') }}</span>
        </div>

        <div class="cd-tbody">
          @foreach ($courses as $course)
            <div class="cd-trow cd-cols-home-courses" role="row">
              <span class="cd-cell-strong" role="cell">{{ $course['title'] }}</span>
              <span class="cd-cell-muted cd-cell-date" role="cell">{{ $course['date_label'] }}</span>
              <span class="cd-cell-num" role="cell">{{ $course['nominees_count'] }}</span>
              <span class="cd-cell-status" role="cell">
                <span class="cd-badge cd-badge--course-{{ $course['status'] }}">
                  <i class="cd-badge-dot" aria-hidden="true"></i>
                  <span>{{ $course['status_label'] }}</span>
                </span>
              </span>
            </div>
          @endforeach
        </div>
      </div>

      {{-- Mobile Accordion Table (2 columns + expandable details, Figma 4492:16562) --}}
      <div class="cd-table-mobile">
        <div class="cd-mhead">
          <span>{{ cms('coordinator.dashboard_home.col_course', 'اسم الدورة') }}</span>
          <span>{{ cms('coordinator.dashboard_home.col_status', 'الحالة') }}</span>
        </div>

        <div class="cd-mlist">
          @foreach ($courses as $index => $course)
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
                  <span class="cd-mrow-title">{{ $course['title'] }}</span>
                </span>
                <span class="cd-badge cd-badge--sm cd-badge--course-{{ $course['status'] }}">
                  <i class="cd-badge-dot" aria-hidden="true"></i>
                  <span>{{ $course['status_label'] }}</span>
                </span>
              </button>

              <div class="cd-mrow-panel" @if (! $expanded) hidden @endif data-accordion-panel>
                <p>{{ cms('coordinator.dashboard_home.col_date', 'الموعد') }} · {{ $course['date_label'] }}</p>
                <p>{{ cms('coordinator.dashboard_home.col_nominees', 'المرشّحون') }} · {{ $course['nominees_count'] }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <div class="cd-card-foot">
        <a
          href="{{ route('coordinator.dashboard') }}#latest-courses"
          class="cd-more-link"
          data-coming-soon="{{ cms('coordinator.dashboard_nav.courses', 'الدورات التدريبية') }}"
        >
          <span>{{ cms('coordinator.dashboard_home.view_all_courses', 'عرض كل الدورات') }}</span>
          <img src="{{ $ico }}/arrow-left.svg" alt="" aria-hidden="true" width="15" height="15" />
        </a>
      </div>
    @endif
  </section>
@endsection

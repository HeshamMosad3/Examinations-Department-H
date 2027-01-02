@extends('website.coordinator.dashboard.layout')

@section('title', $employee['full_name'] . ' — ' . cms('coordinator.dashboard_employee_detail.page_title', 'تفاصيل الموظف'))

@php
  $ico = '/assets/website/icons/coordinator/dashboard';
@endphp

@section('topbar_start')
  <a href="{{ route('coordinator.employees.index') }}" class="cd-back-btn" aria-label="{{ cms('coordinator.dashboard_employee_detail.back_label', 'الرجوع إلى قائمة الموظفين') }}">
    <img src="{{ $ico }}/back-arrow.svg" alt="" aria-hidden="true" width="24" height="24" />
  </a>
@endsection

@section('content')
  {{-- Employee Full Name Heading (Figma 4489:22988 / 4489:23105) --}}
  <div class="cd-page-head cd-page-head--detail">
    <h1>{{ $employee['full_name'] }}</h1>
  </div>

  {{-- Card 1: Personal Info (Figma 4489:22989 / 4489:23106) --}}
  <section class="cd-card cd-card--detail" aria-labelledby="cd-personal-title">
    <h2 id="cd-personal-title" class="cd-card-title cd-card-title--lg">
      {{ cms('coordinator.dashboard_employee_detail.personal_title', 'البيانات الشخصية') }}
    </h2>

    <div class="cd-info-grid">
      <div class="cd-info-tile">
        <span class="cd-info-label">{{ cms('coordinator.dashboard_employee_detail.national_id', 'رقم الهوية') }}</span>
        <span class="cd-info-val cd-desktop-val" dir="ltr">{{ $employee['national_id'] }}</span>
        <span class="cd-info-val cd-mobile-val" dir="ltr">{{ $employee['masked_national_id'] }}</span>
      </div>

      <div class="cd-info-tile">
        <span class="cd-info-label">{{ cms('coordinator.dashboard_employee_detail.nationality', 'الجنسية') }}</span>
        <span class="cd-info-val">{{ $employee['nationality'] }}</span>
      </div>

      <div class="cd-info-tile">
        <span class="cd-info-label">{{ cms('coordinator.dashboard_employee_detail.phone', 'رقم الجوال') }}</span>
        <span class="cd-info-val cd-desktop-val" dir="ltr">{{ $employee['phone'] }}</span>
        <span class="cd-info-val cd-mobile-val" dir="ltr">{{ $employee['masked_phone'] }}</span>
      </div>

      <div class="cd-info-tile">
        <span class="cd-info-label">{{ cms('coordinator.dashboard_employee_detail.email', 'البريد الإلكتروني') }}</span>
        <span class="cd-info-val" dir="ltr">{{ $employee['email'] }}</span>
      </div>
    </div>
  </section>

  {{-- Card 2: Courses & Participation (Figma 4489:23006 / 4489:23123) --}}
  <section class="cd-card cd-card--detail" aria-labelledby="cd-participation-title">
    <div class="cd-card-head-stack">
      <h2 id="cd-participation-title" class="cd-card-title cd-card-title--lg cd-card-title--navy">
        {{ cms('coordinator.dashboard_employee_detail.courses_title', 'الدورات والمشاركة') }}
      </h2>
      <p class="cd-card-sub">{{ cms('coordinator.dashboard_employee_detail.courses_subtitle', 'الترشيحات والحضور ونتائج التقييم.') }}</p>
    </div>

    @if (empty($courses))
      <div class="cd-empty">
        <p>{{ cms('coordinator.dashboard_employee_detail.courses_empty', 'لا توجد دورات مسجلة لهذا الموظف بعد.') }}</p>
      </div>
    @else
      {{-- Desktop Table (5 columns, Figma 4489:23010) --}}
      <div class="cd-table-desktop">
        <div class="cd-thead cd-cols-emp-courses" role="row">
          <span role="columnheader">{{ cms('coordinator.dashboard_employee_detail.col_course', 'اسم الدورة') }}</span>
          <span role="columnheader">{{ cms('coordinator.dashboard_employee_detail.col_status', 'الحالة') }}</span>
          <span role="columnheader">{{ cms('coordinator.dashboard_employee_detail.col_attendance', 'الحضور') }}</span>
          <span role="columnheader">{{ cms('coordinator.dashboard_employee_detail.col_absence', 'الغياب') }}</span>
          <span role="columnheader">{{ cms('coordinator.dashboard_employee_detail.col_commitment', 'نسبة الالتزام') }}</span>
        </div>

        <div class="cd-tbody">
          @foreach ($courses as $course)
            <div class="cd-trow cd-cols-emp-courses" role="row">
              <span class="cd-cell-navy" role="cell">{{ $course['course_title'] }}</span>
              <span class="cd-cell-status" role="cell">
                <span class="cd-pill cd-pill--{{ $course['status'] }}">{{ $course['status_label'] }}</span>
              </span>
              <span class="cd-cell-attendance {{ $course['is_full_attendance'] ? 'is-full' : '' }}" role="cell">
                {{ $course['attendance_label'] }}
              </span>
              <span class="cd-cell-absence" role="cell">
                @if ($course['absent_days'] > 0)
                  <span class="cd-pill cd-pill--not_started">{{ $course['absence_label'] }}</span>
                @else
                  <span class="cd-cell-muted">{{ $course['absence_label'] }}</span>
                @endif
              </span>
              <span class="cd-cell-num" role="cell">{{ $course['commitment_percent'] }}%</span>
            </div>
          @endforeach
        </div>
      </div>

      {{-- Mobile Accordion Table (2 columns + expandable attendance/absence/commitment, Figma 4489:23127) --}}
      <div class="cd-table-mobile">
        <div class="cd-mhead">
          <span>{{ cms('coordinator.dashboard_employee_detail.col_course', 'اسم الدورة') }}</span>
          <span>{{ cms('coordinator.dashboard_employee_detail.col_status', 'الحالة') }}</span>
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
                  <span class="cd-mrow-title">{{ $course['course_title'] }}</span>
                </span>
                <span class="cd-pill cd-pill--{{ $course['status'] }}">{{ $course['status_label'] }}</span>
              </button>

              <div class="cd-mrow-panel" @if (! $expanded) hidden @endif data-accordion-panel>
                <p>{{ cms('coordinator.dashboard_employee_detail.col_attendance', 'الحضور') }} : {{ $course['attendance_label'] }}</p>
                <p>{{ cms('coordinator.dashboard_employee_detail.col_absence', 'الغياب') }} : {{ $course['absence_label'] }}</p>
                <p>{{ cms('coordinator.dashboard_employee_detail.col_commitment', 'نسبة الالتزام') }} : {{ $course['commitment_percent'] }}%</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @endif
  </section>

  {{-- Card 3: Certificates (Figma 4489:23037 / 4489:23134) --}}
  <section class="cd-card cd-card--detail" aria-labelledby="cd-certs-title">
    <h2 id="cd-certs-title" class="cd-card-title cd-card-title--lg">
      {{ cms('coordinator.dashboard_employee_detail.certs_title', 'الشهادات') }}
    </h2>

    @if (empty($certificates))
      <div class="cd-empty cd-empty--compact">
        <p>{{ cms('coordinator.dashboard_employee_detail.certs_empty', 'لم تصدر شهادات لهذا الموظف حتى الآن.') }}</p>
      </div>
    @else
      <div class="cd-cert-list">
        @foreach ($certificates as $cert)
          <div class="cd-cert-row">
            <div class="cd-cert-info">
              <span class="cd-cert-badge" aria-hidden="true">
                <img src="{{ $ico }}/file-badge.svg" alt="" width="18" height="18" />
              </span>
              <div class="cd-cert-meta">
                <strong>{{ $cert['course_title'] }}</strong>
                <span>{{ $cert['issued_at_label'] }}</span>
              </div>
            </div>

            <a href="{{ route('coordinator.certificates.show', $cert['nominee_id']) }}" class="cd-cert-btn">
              <img src="{{ $ico }}/file-outline.svg" alt="" aria-hidden="true" width="16" height="16" />
              <span>{{ cms('coordinator.dashboard_employee_detail.view_cert', 'عرض الشهادة') }}</span>
            </a>
          </div>
        @endforeach
      </div>
    @endif
  </section>
@endsection

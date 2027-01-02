<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex" />
  <title>{{ cms('coordinator.dashboard_employee_detail.cert_preview_title', 'شهادة إتمام') }} — {{ $nominee->fullName() }}</title>
  <link rel="icon" type="image/png" href="/assets/website/images/logo.png" />
  {{ (clone app(\Illuminate\Foundation\Vite::class))->useHotFile(public_path('landing.hot'))->useBuildDirectory('assets/website/build')->withEntryPoints(['resources/landing/bootstrap/app.js', 'resources/landing/bootstrap/coordinator-dashboard.js']) }}
</head>
<body class="cd-cert-page">
  <div class="cd-cert-sheet">
    <div class="cd-cert-sheet-actions">
      <a href="{{ route('coordinator.employees.show', $nominee->id) }}" class="cd-detail-btn">
        {{ cms('coordinator.dashboard_employee_detail.back_to_employee', 'العودة إلى ملف الموظف') }}
      </a>
      <button type="button" class="cd-print-btn" onclick="window.print()">
        {{ cms('coordinator.dashboard_employee_detail.print_cert', 'طباعة / حفظ PDF') }}
      </button>
    </div>

    <article class="cd-cert-frame">
      <img src="/assets/website/images/coordinator/logo-color.png" alt="{{ cms('coordinator.dashboard_nav.brand', 'دار الرؤى للتدريب') }}" class="cd-cert-frame-logo" />
      <p class="cd-cert-frame-org">{{ cms('coordinator.dashboard_nav.brand', 'دار الرؤى للتدريب') }}</p>
      <h1>{{ cms('coordinator.dashboard_employee_detail.cert_heading', 'شهادة إتمام برنامج تدريبي') }}</h1>
      <p class="cd-cert-frame-lead">{{ cms('coordinator.dashboard_employee_detail.cert_certifies', 'يشهد مركز دار الرؤى للتدريب بأن') }}</p>
      <p class="cd-cert-frame-name">{{ $nominee->fullName() }}</p>
      <p class="cd-cert-frame-text">
        {{ cms('coordinator.dashboard_employee_detail.cert_completed_prefix', 'قد أتمّ بنجاح حضور البرنامج التدريبي') }}
        <strong>{{ $nominee->nomination->course_title }}</strong>
      </p>
      <div class="cd-cert-frame-grid">
        <div>
          <span>{{ cms('coordinator.dashboard_employee_detail.cert_entity', 'الجهة') }}</span>
          <strong>{{ $nominee->nomination->entity_name }}</strong>
        </div>
        <div>
          <span>{{ cms('coordinator.dashboard_employee_detail.cert_course_date', 'فترة الدورة') }}</span>
          <strong>{{ $courseDateLabel }}</strong>
        </div>
        <div>
          <span>{{ cms('coordinator.dashboard_employee_detail.cert_issue_date', 'تاريخ الإصدار') }}</span>
          <strong>{{ $issuedAtLabel }}</strong>
        </div>
      </div>
    </article>
  </div>
</body>
</html>

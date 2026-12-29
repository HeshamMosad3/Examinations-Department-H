@extends('website.bootstrap.layouts.app', ['active' => 'courses'])

@section('title', 'الدورات | دار الرؤى للتدريب')
@section('description', 'اختر الدورة المناسبة لأهدافك، واكتسب خبرات جديدة تساعدك على تحقيق طموحاتك المهنية.')

@push('vite')
  {{ (clone app(\Illuminate\Foundation\Vite::class))->useHotFile(public_path('landing.hot'))->useBuildDirectory('assets/website/build')->withEntryPoints(['resources/landing/bootstrap/courses.js']) }}
@endpush

@php
    // Static UI-demo data (no backend) — see resources/data/courses.php. Figma: 3671:10129 (desktop) / 3671:7826 (mobile)
    $ico = '/assets/website/icons/courses'; // icons exported straight from Figma
    $courses = require resource_path('data/courses.php');
    $stats = [
        ['+20 دورة', 'مسارات تدريبية مختلفة', 'stat-book', 'blue', 24],
        ['شهادات موثقة', 'معتمدة وقابلة للمشاركة', 'stat-certificate', 'green', 16],
        ['مدربون معتمدون', 'خبراء رواد بمجالهم', 'stat-user', 'gold', 24],
    ];
@endphp

@section('content')
<div class="courses-page">
  <div class="courses-wrap">

    {{-- Breadcrumb (desktop only, as in Figma) --}}
    <nav aria-label="مسار التنقل" class="courses-breadcrumb d-none d-lg-block">
      <ol class="crumb-list">
        <li><a href="{{ url('/') }}">الرئيسية</a></li>
        <li class="crumb-sep" aria-hidden="true"><img src="{{ $ico }}/breadcrumb-arrow.svg" alt="" width="7" height="13" /></li>
        <li class="is-current" aria-current="page">الدورات</li>
      </ol>
    </nav>

    {{-- ==================== HERO ==================== --}}
    <section class="courses-hero" aria-labelledby="courses-title">
      <span class="hero-glow hero-glow-top" aria-hidden="true"></span>
      <span class="hero-glow hero-glow-gold" aria-hidden="true"></span>

      <div class="hero-content">
        <div class="hero-top">
        <div class="hero-badge">
          <span class="hero-badge-part">
            <img src="{{ $ico }}/sparkle-green.svg" alt="" width="15" height="15" class="d-none d-md-inline" aria-hidden="true" />
            <img src="{{ $ico }}/sparkle-blue.svg" alt="" width="13" height="13" class="d-md-none" aria-hidden="true" />
            <span>مساحة اكتشافك الجديدة</span>
          </span>
          <span class="hero-badge-sep" aria-hidden="true">|</span>
          <span class="hero-badge-part hero-badge-part--dark">
            <i class="hero-badge-dot" aria-hidden="true"></i>
            <span class="d-none d-md-inline">منصة تعلّم تفاعلية معتمدة</span>
            <span class="d-md-none">منصة تعلّم معتمدة</span>
          </span>
        </div>

        <div class="hero-text">
          <h1 id="courses-title" class="hero-title">كل مهارة تفتح لك أفقًا وفرصة</h1>
          <p class="hero-sub">اختر الدورة المناسبة لأهدافك، واكتسب خبرات جديدة تساعدك على تحقيق طموحاتك المهنية.</p>
        </div>
        </div>

        <div class="hero-bottom">
        <div class="hero-stats d-none d-lg-flex">
          @foreach ($stats as [$stat, $note, $icon, $tone, $size])
            <div class="stat-card">
              <span class="stat-icon stat-icon--{{ $tone }}"><img src="{{ $ico }}/{{ $icon }}.svg" alt="" aria-hidden="true" /></span>
              <div>
                <div class="stat-title">{{ $stat }}</div>
                <div class="stat-note">{{ $note }}</div>
              </div>
            </div>
          @endforeach
        </div>

        <form id="course-search-form" class="hero-search" role="search" autocomplete="off">
          <span class="search-icon-box"><img src="{{ $ico }}/search.svg" alt="" aria-hidden="true" /></span>
          <input type="search" id="course-search" class="search-input" placeholder="ابحث باسم الدورة..." aria-label="ابحث باسم الدورة" />
          <button type="submit" class="search-btn">
            <span>بحث</span><img src="{{ $ico }}/search-arrow.svg" alt="" aria-hidden="true" />
          </button>
        </form>
        </div>
      </div>
    </section>

    {{-- ==================== COURSES GRID ==================== --}}
    <section aria-label="قائمة الدورات" class="courses-list">
      <div id="courses-grid" class="row courses-grid justify-content-start">
        @foreach ($courses as $c)
          <div class="col-12 col-md-6 col-xl-4 course-col" data-search="{{ $c['title'] }} {{ implode(' ', $c['cover']) }} {{ $c['desc'] }}">
            @include('website.bootstrap.partials.course-card')
          </div>
        @endforeach
      </div>

      <p id="courses-empty" class="courses-empty d-none">لا توجد دورات مطابقة لبحثك.</p>

      <nav id="courses-pager" class="courses-pager" aria-label="التنقل بين صفحات الدورات"
           data-icon-prev="{{ $ico }}/chevron-right.svg" data-icon-prev-off="{{ $ico }}/chevron-right-disabled.svg"
           data-icon-next="{{ $ico }}/chevron-left.svg" data-icon-next-off="{{ $ico }}/chevron-left-disabled.svg"></nav>
    </section>

  </div>
</div>
@endsection

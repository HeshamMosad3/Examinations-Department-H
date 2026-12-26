@extends('website.bootstrap.layouts.app', ['active' => 'courses'])

@section('title', 'الدورات | دار الرؤى للتدريب')
@section('description', 'اختر الدورة المناسبة لأهدافك، واكتسب خبرات جديدة تساعدك على تحقيق طموحاتك المهنية.')

@push('vite')
  {{ (clone app(\Illuminate\Foundation\Vite::class))->useHotFile(public_path('landing.hot'))->useBuildDirectory('assets/website/build')->withEntryPoints(['resources/landing/bootstrap/courses.js']) }}
@endpush

@php
    // Static UI-demo data (no backend) — see resources/data/courses.php. Figma: 3671:10129 (desktop) / 3671:7826 (mobile)
    $img = '/assets/website/images/courses';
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
            <article class="course-card">
              @php($coverFile = 'assets/website/images/courses/covers/'.($c['slug'] ?? '').'.webp')
              @if (! empty($c['slug']) && is_file(public_path($coverFile)))
              @php($coverV = filemtime(public_path($coverFile))) {{-- new URL when the image changes, so browsers drop the old one --}}
              {{-- Figma cover: photo + title + details flattened into one image (Figma 4165:18294–18311), so "Save image as" keeps the details --}}
              <div class="course-cover course-cover--img">
                <a href="{{ route('courses.show', $c['slug']) }}" class="course-cover-link" tabindex="-1" aria-hidden="true"><img src="/{{ $coverFile }}?v={{ $coverV }}" srcset="/{{ str_replace('.webp', '-2x.webp', $coverFile) }}?v={{ $coverV }} 796w, /{{ $coverFile }}?v={{ $coverV }} 1194w" sizes="(min-width: 1200px) 400px, (min-width: 768px) 50vw, 100vw"
                  width="1194" height="1077" class="course-cover-flat" loading="lazy" decoding="async"
                  alt="{{ $c['title'] }} – دار الرؤى للتدريب، {{ $c['status'] ?? 'أونلاين | حضوري' }}. الساعات التدريبية: {{ $c['hours'] }}، المدة الكلية: {{ $c['days'] }}، مجانية (التسجيل المبدئي والمادة العلمية)، معتمدة برقم اعتماد {{ $c['accr'] }}" /></a>
                {{-- live status pill over the image (the image has none); a course can set 'status' in resources/data/courses.php --}}
                <span class="status-pill"><i aria-hidden="true"></i>{{ $c['status'] ?? 'أونلاين | حضوري' }}</span>
              </div>
              @else
              <div class="course-cover">
                @php($p = $c['pos'] ?? null)
                <img src="{{ $img }}/{{ $c['img'] }}" alt="" class="course-cover-img{{ $p ? ' has-pos' : '' }}" loading="lazy"
                  @if ($p) style="--mw:{{ $p['m'][0] }}%;--mh:{{ $p['m'][1] }}%;--mx:{{ $p['m'][2] }}%;--my:{{ $p['m'][3] }}%;--dw:{{ $p['d'][0] }}%;--dh:{{ $p['d'][1] }}%;--dx:{{ $p['d'][2] }}%;--dy:{{ $p['d'][3] }}%" @endif />
                <span class="course-cover-shade" aria-hidden="true"></span>

                <div class="course-cover-inner">
                  <div class="cover-top">
                    <span class="brand-pill">
                      <span class="brand-pill-logo"><img src="/assets/website/images/logo.png" alt="" /></span>
                      <span class="brand-pill-text"><b>دار الرؤى</b><small>DAR AL-RUAA</small></span>
                    </span>
                    <span class="status-pill"><i aria-hidden="true"></i>{{ $c['status'] ?? 'أونلاين | حضوري' }}</span>
                  </div>

                  <div class="cover-title-block">
                    <h3 class="cover-title {{ count($c['cover']) > 1 ? 'cover-title--2' : '' }}">
                      @foreach ($c['cover'] as $line)<span>{{ $line }}</span>@endforeach
                    </h3>
                    <span class="cover-title-bar" aria-hidden="true"></span>
                  </div>

                  <div class="cover-details">
                    <div class="info-box">
                      <div class="info-row">
                        <div><small>الساعات التدريبية</small><strong>{{ $c['hours'] }}</strong></div>
                        <span class="info-ico"><img src="{{ $ico }}/clock.svg" alt="" aria-hidden="true" /></span>
                      </div>
                      <hr />
                      <div class="info-row">
                        <div><small>المدة الكلية</small><strong>{{ $c['days'] }}</strong></div>
                        <span class="info-ico"><img src="{{ $ico }}/calendar-check.svg" alt="" aria-hidden="true" /></span>
                      </div>
                    </div>

                    <div class="trust-box">
                      <div class="trust-row">
                        <span class="trust-ico trust-ico--green"><img src="{{ $ico }}/gift.svg" alt="" aria-hidden="true" /></span>
                        <div><strong>مجـانـيــة</strong><small>التسجيل المبدئي والمادة العلمية</small></div>
                      </div>
                      <div class="trust-row trust-row--accr">
                        <span class="trust-ico trust-ico--gold"><img src="{{ $ico }}/accredited-check.svg" alt="" aria-hidden="true" /></span>
                        <div><strong>مـعـتـمـدة</strong><small>رقم الاعتماد : {{ $c['accr'] }}</small></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              @endif

              <div class="course-body">
                <span class="course-tag">الدورات التطويرية</span>
                <h3 class="course-title">@if (! empty($c['slug']))<a href="{{ route('courses.show', $c['slug']) }}">{{ $c['title'] }}</a>@else{{ $c['title'] }}@endif</h3>
                <p class="course-desc">{!! nl2br(e($c['desc'])) !!}</p>

                <?php
                    // "25–30 نوفمبر 2026" → "25 - 30 نوفمبر" + "2026"; "09:00 - 4:00" → "09:00 - 04:00" + "مساءً"
                    preg_match('/^(\d+)\s*[–-]\s*(\d+)\s+(\S+)\s+(\d{4})$/u', trim($c['date']), $dm);
                    $dRange = isset($dm[1]) ? $dm[1].' - '.$dm[2].' '.$dm[3] : $c['date'];
                    $dYear = $dm[4] ?? '';
                    $tRange = preg_replace('/(?<!\d)(\d):(\d\d)/', '0${1}:$2', $c['time']);
                ?>
                <div class="course-minis">
                  <div class="course-mini course-mini--date"><span class="mini-ico"><img src="{{ $ico }}/mini-calendar.svg" alt="" aria-hidden="true" /></span><span class="mini-txt"><small>تاريخ الدورة</small><strong>{{ $dRange }}</strong><em>{{ $dYear }}</em></span></div>
                  <div class="course-mini"><span class="mini-ico"><img src="{{ $ico }}/mini-clock.svg" alt="" aria-hidden="true" /></span><span class="mini-txt"><small>التوقيت اليومي</small><strong dir="ltr">{{ $tRange }}</strong><em>مساءً</em></span></div>
                  <div class="course-mini"><span class="mini-ico"><img src="{{ $ico }}/mini-moon.svg" alt="" aria-hidden="true" /></span><span class="mini-txt"><small>الفترة الزمنية</small><strong>مسائي</strong><em>&nbsp;الحضور</em></span></div>
                </div>

                <a href="{{ ! empty($c['slug']) ? route('courses.show', $c['slug']) : '#' }}" class="course-register" aria-label="سجل الآن في {{ $c['title'] }}">
                  <span>سجل الآن</span><img src="{{ $ico }}/arrow-left.svg" alt="" aria-hidden="true" />
                </a>
              </div>
            </article>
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

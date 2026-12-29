@php
    // Same auth logic as website/partials/navbar.blade.php
    $navUser = auth('admin')->user() ?? auth('web')->user();
    $navIsAdmin = auth('admin')->check();
    $navPercent = ($navUser && ! $navIsAdmin) ? app(\App\Services\Website\Auth\ProfileForm::class)->completion($navUser)['percent'] : null;
    $profileUrl = $navIsAdmin ? route('admin.dashboard') : route('profile.edit');
    $loginUrl = route('login', ['next' => request()->getRequestUri()]);

    // [key, label, url] — same CMS keys as the main header; defaults point at real URLs so the links work from any page
    $navItems = [
        ['home', cms('global.nav.home', 'الرئيسية'), cms_url('global.nav.home_url', url('/'))],
        ['courses', cms('global.nav.courses', 'الدورات'), cms_url('global.nav.courses_url', url('/courses'))],
        ['certifications', cms('global.nav.certifications', 'الشهادات الاحترافية'), cms_url('global.nav.certifications_url', url('/#certifications'))],
        ['assessments', cms('global.nav.assessments', 'المقاييس'), cms_url('global.nav.assessments_url', url('/#assessments'))],
        ['about', cms('global.nav.about', 'عن دار الرؤى'), cms_url('global.nav.about_url', url('/#about'))],
        ['contact', cms('global.nav.contact', 'تواصل معنا'), cms_url('global.nav.contact_url', '#contact')],
    ];
@endphp
{{-- ==================== HEADER: the same full-width bar as the main site (Figma 4447:16440 desktop / 4288:13662 phone) ==================== --}}
<header id="main-header" class="bs-header">
  <div class="bs-header-end d-flex align-items-center">
    <a href="{{ url('/') }}" class="bs-logo" aria-label="الصفحة الرئيسية لدار الرؤى">
      <img src="/assets/website/images/nav/logo-mobile.png" alt="شعار دار الرؤى للتدريب" width="58" height="45" class="bs-logo-mark d-lg-none" fetchpriority="high" />
      <img src="/assets/website/images/nav/wordmark-mobile.png" alt="" aria-hidden="true" width="80" height="45" class="bs-logo-word d-lg-none" />
      <img src="{{ cms_image('global.nav.logo_home', '/assets/website/images/nav/logo-home.png') }}" alt="شعار دار الرؤى للتدريب" width="85" height="78" class="bs-logo-desktop d-none d-lg-block" fetchpriority="high" />
    </a>
  </div>

  <nav class="bs-nav d-none d-lg-flex" aria-label="القائمة الرئيسية">
    @foreach ($navItems as [$key, $label, $href])
      <a href="{{ $href }}" data-text="{{ $label }}" data-nav="{{ $key }}" class="bs-nav-link {{ ($active ?? null) === $key ? 'is-active' : '' }}" @if (($active ?? null) === $key) aria-current="page" @endif>
        <span>{{ $label }}</span>
      </a>
    @endforeach
  </nav>

  {{-- Phone: account icon + menu button (Figma 4288:13662) --}}
  <div class="bs-header-phone d-flex d-lg-none align-items-center">
    @if($navUser)
    <a href="{{ $navUser ? $profileUrl : $loginUrl }}" class="bs-account-btn" aria-label="{{ $navUser ? cms('global.nav.profile', 'الملف الشخصي') : cms('global.nav.login', 'تسجيل الدخول') }}">
      <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15.5833 7.33333C15.5833 9.86464 13.5313 11.9167 11 11.9167C8.46869 11.9167 6.41667 9.86464 6.41667 7.33333C6.41667 4.80203 8.46869 2.75 11 2.75C13.5313 2.75 15.5833 4.80203 15.5833 7.33333Z"/><path d="M18.3333 19.25C18.3333 17.3051 17.5607 15.4398 16.1855 14.0646C14.8102 12.6893 12.9449 11.9167 11 11.9167C9.05508 11.9167 7.18982 12.6893 5.81455 14.0646C4.43928 15.4398 3.66667 17.3051 3.66667 19.25"/></svg>
    </a>
    @endif
    <button type="button" class="bs-menu-btn" data-bs-toggle="offcanvas" data-bs-target="#mobile-drawer" aria-controls="mobile-drawer" aria-label="فتح القائمة الرئيسية">
      <svg viewBox="0 0 34 34" fill="none" aria-hidden="true" width="34" height="34"><path d="M7.08333 9.91667H26.9167M7.08333 17H26.9167M7.08333 24.0833H26.9167" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
  </div>

  <div class="bs-header-start d-none d-lg-flex align-items-center justify-content-end">
    @if ($navUser)
      {{-- Logged in: user menu (profile / dashboard + logout) --}}
      <div class="dropdown bs-user-menu" id="user-profile-menu">
        <button type="button" id="user-menu-button" class="bs-user-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-label="قائمة المستخدم">
          <i class="fa-solid fa-user" aria-hidden="true"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end bs-user-dropdown" aria-labelledby="user-menu-button">
          <div class="bs-user-name">{{ $navUser->name }}</div>

          <a href="{{ $profileUrl }}" class="bs-user-item">
            <span class="bs-item-label"><i class="fa-regular fa-id-card" aria-hidden="true"></i><span>{{ cms('global.nav.profile', 'الملف الشخصي') }}</span></span>
            @if ($navPercent !== null)
              <span dir="ltr" class="bs-pct {{ $navPercent === 100 ? 'is-complete' : '' }}">{{ $navPercent }}%</span>
            @endif
          </a>

          <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
            @csrf
            <button type="submit" class="bs-user-item bs-user-item--danger">
              <span class="bs-item-label"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i><span>تسجيل الخروج</span></span>
            </button>
          </form>
        </div>
      </div>
    @else
      <a href="{{ $loginUrl }}" class="bs-login-btn">{{ cms('global.nav.login', 'تسجيل الدخول') }}</a>
    @endif
  </div>
</header>

{{-- ==================== PHONE FULL-SCREEN MENU: drops down from the top (Figma 4248:14557) ==================== --}}
<aside id="mobile-drawer" class="offcanvas offcanvas-top bs-drawer" tabindex="-1" aria-label="القائمة الرئيسية">
  <div class="bs-drawer-head">
    <a href="{{ url('/') }}" class="bs-logo" aria-label="الصفحة الرئيسية لدار الرؤى">
      <img src="/assets/website/images/nav/logo-mobile.png" alt="شعار دار الرؤى للتدريب" width="58" height="45" class="bs-logo-mark" />
      <img src="/assets/website/images/nav/wordmark-mobile.png" alt="" aria-hidden="true" width="80" height="45" class="bs-logo-word" />
    </a>
    <button type="button" class="bs-drawer-close" data-bs-dismiss="offcanvas" aria-label="إغلاق القائمة">
      <svg width="36" height="36" viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M11.5 11.5l13 13M24.5 11.5l-13 13" /></svg>
    </button>
  </div>
  <nav class="bs-drawer-nav" aria-label="روابط التنقل للأجهزة الذكية">
    @foreach ($navItems as [$key, $label, $href])
      <a href="{{ $href }}" class="{{ ($active ?? null) === $key ? 'is-active' : '' }}" @if (str_starts_with($href, '#')) data-bs-dismiss="offcanvas" @endif>{{ $label }}</a>
    @endforeach
  </nav>
  <div class="bs-drawer-space" aria-hidden="true"></div>
  <div class="bs-drawer-cta">
    @if ($navUser)
      <a href="{{ $profileUrl }}" class="bs-drawer-btn bs-drawer-btn--line">{{ cms('global.nav.profile', 'الملف الشخصي') }}</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="bs-drawer-btn bs-drawer-btn--fill">تسجيل الخروج</button>
      </form>
    @else
      <a href="{{ $loginUrl }}" class="bs-drawer-btn bs-drawer-btn--line">{{ cms('global.nav.login', 'تسجيل الدخول') }}</a>
      <a href="{{ route('register', ['next' => request()->getRequestUri()]) }}" class="bs-drawer-btn bs-drawer-btn--fill">{{ cms('global.nav.register', 'إنشاء حساب') }}</a>
    @endif
  </div>
</aside>

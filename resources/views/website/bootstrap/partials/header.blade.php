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
{{-- ==================== HEADER: the same full-width bar as the main site (Figma 4267:13669 desktop / 4288:13662 phone) ==================== --}}
<header id="main-header" class="bs-header">
  <div class="bs-header-end d-flex align-items-center">
    <a href="{{ url('/') }}" class="bs-logo" aria-label="الصفحة الرئيسية لدار الرؤى">
      <img src="/assets/website/images/nav/logo-mobile.png" alt="شعار دار الرؤى للتدريب" width="58" height="45" class="bs-logo-mark d-lg-none" fetchpriority="high" />
      <img src="/assets/website/images/nav/wordmark-mobile.png" alt="" aria-hidden="true" width="80" height="45" class="bs-logo-word d-lg-none" />
      <img src="{{ cms_image('global.nav.logo_home', '/assets/website/images/nav/logo-home.png') }}" alt="شعار دار الرؤى للتدريب" width="115" height="106" class="bs-logo-desktop d-none d-lg-block" fetchpriority="high" />
    </a>
  </div>

  <nav class="bs-nav d-none d-lg-flex" aria-label="القائمة الرئيسية">
    @foreach ($navItems as [$key, $label, $href])
      <a href="{{ $href }}" data-text="{{ $label }}" class="bs-nav-link {{ ($active ?? null) === $key ? 'is-active' : '' }}" @if (($active ?? null) === $key) aria-current="page" @endif>
        <span>{{ $label }}</span>
      </a>
    @endforeach
  </nav>

  {{-- Phone: account icon + menu button (Figma 4288:13662) --}}
  <div class="bs-header-phone d-flex d-lg-none align-items-center">
    <a href="{{ $navUser ? $profileUrl : $loginUrl }}" class="bs-account-btn" aria-label="{{ $navUser ? cms('global.nav.profile', 'الملف الشخصي') : cms('global.nav.login', 'تسجيل الدخول') }}">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.5 20.5c.9-3.6 3.9-5.5 7.5-5.5s6.6 1.9 7.5 5.5"/></svg>
    </a>
    <button type="button" class="bs-menu-btn" data-bs-toggle="offcanvas" data-bs-target="#mobile-drawer" aria-controls="mobile-drawer" aria-label="فتح القائمة الرئيسية">
      <svg width="34" height="34" viewBox="0 0 40 40" fill="none" aria-hidden="true"><path d="M5 11.6667C5 11.2246 5.17559 10.8007 5.48816 10.4882C5.80072 10.1756 6.22464 10 6.66667 10H33.3333C33.7754 10 34.1993 10.1756 34.5118 10.4882C34.8244 10.8007 35 11.2246 35 11.6667C35 12.1087 34.8244 12.5326 34.5118 12.8452C34.1993 13.1577 33.7754 13.3333 33.3333 13.3333H6.66667C6.22464 13.3333 5.80072 13.1577 5.48816 12.8452C5.17559 12.5326 5 12.1087 5 11.6667ZM5 20C5 19.558 5.17559 19.134 5.48816 18.8215C5.80072 18.5089 6.22464 18.3333 6.66667 18.3333H33.3333C33.7754 18.3333 34.1993 18.5089 34.5118 18.8215C34.8244 19.134 35 19.558 35 20C35 20.442 34.8244 20.8659 34.5118 21.1785C34.1993 21.4911 33.7754 21.6667 33.3333 21.6667H6.66667C6.22464 21.6667 5.80072 21.4911 5.48816 21.1785C5.17559 20.8659 5 20.442 5 20ZM5 28.3333C5 27.8913 5.17559 27.4674 5.48816 27.1548C5.80072 26.8423 6.22464 26.6667 6.66667 26.6667H33.3333C33.7754 26.6667 34.1993 26.8423 34.5118 27.1548C34.8244 27.4674 35 27.8913 35 28.3333C35 28.7754 34.8244 29.1993 34.5118 29.5118C34.1993 29.8244 33.7754 30 33.3333 30H6.66667C6.22464 30 5.80072 29.8244 5.48816 29.5118C5.17559 29.1993 5 28.7754 5 28.3333Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg>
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

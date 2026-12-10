@php
    $navUser = auth('admin')->user() ?? auth('web')->user();
    $navIsAdmin = auth('admin')->check();
@endphp
<!-- ==================== 1. FLOATING NAV-BAR (#875:7147 / #934:5750) ==================== -->
@php
    $isHome = request()->routeIs('home') || request()->is('/');
    $activeNav = $isHome ? 'home' : (request()->is('courses*') ? 'courses' : '');
    $loginUrl = route('login', ['next' => request()->getRequestUri()]);
@endphp
  {{-- Home (Figma 4248:13216 / 15279): a full-width white bar; other pages: the floating pill --}}
  <header id="main-header" class="{{ $isHome
      ? 'home-header sticky top-0 z-40 w-full h-[72px] lg:h-[134px] bg-white lg:bg-white/90 lg:backdrop-blur-xl border-b border-[#dee4eb] lg:border-[#cdd5e5] lg:shadow-[0_4px_4px_rgba(205,213,229,0.8)] px-[16px] lg:px-[max(24px,calc((100%_-_1240px)/2))] flex items-center justify-between gap-0 lg:gap-[24px] xl:gap-[40px]'
      : 'sticky top-[6px] min-[390px]:top-[10px] mt-[6px] min-[390px]:mt-[10px] lg:mt-4 lg:top-4 z-40 w-[calc(100%-32px)] lg:max-w-[1024px] mx-auto h-[75px] lg:h-[80px] rounded-[109px] lg:rounded-[38px] bg-white/65 lg:bg-white/66 backdrop-blur-md lg:backdrop-blur-xl border border-[#E2E8F0]/80 shadow-[0_6px_25px_rgba(0,0,0,0.06)] px-[16px] lg:px-[24px] flex items-center justify-between transition-all duration-300' }}">

    <!-- RIGHT SIDE IN RTL: Logo & Mobile Hamburger Menu (#934:5756 / #656:3820) -->
    <div class="flex items-center gap-[3px] lg:gap-3 {{ $isHome ? 'max-lg:w-full max-lg:justify-between lg:order-1' : '' }}">
      <!-- MOBILE MENU TOGGLE (Mobile only, 40x40px, #cuida:menu-outline #934:5758) -->
      <button id="mobile-menu-btn" aria-label="فتح القائمة الرئيسية" aria-expanded="false" aria-controls="mobile-drawer" aria-haspopup="dialog" class="{{ $isHome ? 'order-2 [&>svg]:w-[34px] [&>svg]:h-[34px] !w-[34px] !h-[34px]' : '' }} lg:hidden w-[40px] h-[40px] rounded-full flex items-center justify-center text-[#204A7A] hover:bg-black/5 active:scale-95 transition-all cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">
        {{-- cuida:menu-outline (Figma 4195:13008) --}}
        <svg class="w-[40px] h-[40px]" viewBox="0 0 40 40" fill="none" aria-hidden="true"><path d="M5 11.6667C5 11.2246 5.17559 10.8007 5.48816 10.4882C5.80072 10.1756 6.22464 10 6.66667 10H33.3333C33.7754 10 34.1993 10.1756 34.5118 10.4882C34.8244 10.8007 35 11.2246 35 11.6667C35 12.1087 34.8244 12.5326 34.5118 12.8452C34.1993 13.1577 33.7754 13.3333 33.3333 13.3333H6.66667C6.22464 13.3333 5.80072 13.1577 5.48816 12.8452C5.17559 12.5326 5 12.1087 5 11.6667ZM5 20C5 19.558 5.17559 19.134 5.48816 18.8215C5.80072 18.5089 6.22464 18.3333 6.66667 18.3333H33.3333C33.7754 18.3333 34.1993 18.5089 34.5118 18.8215C34.8244 19.134 35 19.558 35 20C35 20.442 34.8244 20.8659 34.5118 21.1785C34.1993 21.4911 33.7754 21.6667 33.3333 21.6667H6.66667C6.22464 21.6667 5.80072 21.4911 5.48816 21.1785C5.17559 20.8659 5 20.442 5 20ZM5 28.3333C5 27.8913 5.17559 27.4674 5.48816 27.1548C5.80072 26.8423 6.22464 26.6667 6.66667 26.6667H33.3333C33.7754 26.6667 34.1993 26.8423 34.5118 27.1548C34.8244 27.4674 35 27.8913 35 28.3333C35 28.7754 34.8244 29.1993 34.5118 29.5118C34.1993 29.8244 33.7754 30 33.3333 30H6.66667C6.22464 30 5.80072 29.8244 5.48816 29.5118C5.17559 29.1993 5 28.7754 5 28.3333Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg>
      </button>

      <!-- LOGO — mobile (Figma 4195:13001): 58x45 mark + 80x45 «دار الرؤى / DAR AL-RUAA» wordmark, 3px apart; desktop: the mark only (#656:3820) -->
      <a href="#home" data-nav="home" aria-label="الصفحة الرئيسية لدار الرؤى" class="flex items-center gap-[3px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary rounded-lg">
        <img src="/assets/website/images/nav/logo-mobile.png" alt="شعار دار الرؤى للتدريب" loading="eager" fetchpriority="high" decoding="async" width="58" height="45" class="lg:hidden w-[58px] h-[45px] object-contain" />
        <img src="/assets/website/images/nav/wordmark-mobile.png" alt="" aria-hidden="true" loading="eager" decoding="async" width="80" height="45" class="lg:hidden w-[80px] h-[45px] object-contain" />
        <img src="{{ cms_image('global.nav.logo', '/assets/website/images/logo.png') }}" alt="شعار دار الرؤى للتدريب" loading="eager" decoding="async" class="hidden {{ $isHome ? '' : 'lg:block' }} lg:w-auto lg:h-[58px] object-contain drop-shadow-sm" />
        @if($isHome)
        <img src="{{ cms_image('global.nav.logo_home', '/assets/website/images/nav/logo-home.png') }}" alt="شعار دار الرؤى للتدريب" loading="eager" decoding="async" width="115" height="106" class="hidden lg:block w-[115px] h-[106px] object-contain" />
        @endif
      </a>
    </div>

    <!-- Center Navigation Links (desktop) (#I875:7147;656:3882) -->
    <nav id="main-nav" aria-label="القائمة الرئيسية" class="hidden lg:flex items-center font-messiri leading-none whitespace-nowrap {{ $isHome
      ? 'lg:order-2 flex-1 max-w-[855px] h-[82px] justify-center gap-[20px] xl:gap-[35px] text-[15px] xl:text-[18px] rounded-[44px] bg-[#e9edf2]/45'
      : 'gap-[24px] xl:gap-[26px] text-[15px] xl:text-[17px] h-[38px]' }}">
      <a href="{{ cms_url('global.nav.home_url', '/#home') }}" data-nav="home" class="nav-item relative py-1 {{ $isHome ? 'text-[#204A7A] font-bold' : 'text-[#1D1D1D] font-medium hover:text-[#204A7A]' }} transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary rounded">
        <span class="nav-text">{{ cms('global.nav.home', 'الرئيسية') }}</span>
        @if($isHome)
        <span class="nav-indicator absolute bottom-[-4px] left-0 right-0 h-[2.5px] bg-[#204A7A] rounded-full" aria-hidden="true"></span>
        @endif
      </a>
      <a href="{{ cms_url('global.nav.courses_url', '/courses') }}" data-nav="courses" class="nav-item relative py-1 text-[#1D1D1D] font-medium hover:text-[#204A7A] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary rounded">
        <span class="nav-text">{{ cms('global.nav.courses', 'الدورات') }}</span>
      </a>
      <a href="{{ cms_url('global.nav.certifications_url', '#certifications') }}" data-nav="certifications" class="nav-item relative py-1 text-[#1D1D1D] font-medium hover:text-[#204A7A] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary rounded">
        <span class="nav-text">{{ cms('global.nav.certifications', 'الشهادات الاحترافية') }}</span>
      </a>
      <a href="{{ cms_url('global.nav.assessments_url', '#assessments') }}" data-nav="assessments" class="nav-item relative py-1 text-[#1D1D1D] font-medium hover:text-[#204A7A] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary rounded">
        <span class="nav-text">{{ cms('global.nav.assessments', 'المقاييس') }}</span>
      </a>
      <a href="{{ cms_url('global.nav.about_url', '#about') }}" data-nav="about" class="nav-item relative py-1 text-[#1D1D1D] font-medium hover:text-[#204A7A] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary rounded">
        <span class="nav-text">{{ cms('global.nav.about', 'عن دار الرؤى') }}</span>
      </a>
      <a href="{{ cms_url('global.nav.contact_url', '#contact') }}" data-nav="contact" class="nav-item relative py-1 text-[#1D1D1D] font-medium hover:text-[#204A7A] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary rounded">
        <span class="nav-text">{{ cms('global.nav.contact', 'تواصل معنا') }}</span>
      </a>
    </nav>

    <!-- LEFT SIDE IN RTL: User Profile Dropdown or Login Button -->
    <div class="flex items-center justify-end {{ $isHome ? 'max-lg:hidden lg:order-3 lg:w-[150px] xl:w-[184px] shrink-0' : '' }}">
      @if ($navUser)
        <!-- User Profile Dropdown (Hover Trigger) -->
        <div class="relative group" id="user-profile-menu">
          <!-- User Avatar / Icon Trigger Button -->
          <button 
            type="button"
            id="user-menu-button"
            aria-expanded="false" 
            aria-haspopup="true"
            aria-label="قائمة المستخدم"
            class="w-[36px] h-[36px] lg:w-[45px] lg:h-[45px] rounded-full bg-[#E9EDF2] hover:bg-[#204A7A] text-[#204A7A] hover:text-white border border-[#204A7A]/30 transition-all duration-200 flex items-center justify-center shadow-sm cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#204A7A]"
          >
            <i class="fa-solid fa-user text-[15px] lg:text-[18px]"></i>
          </button>

          <!-- Invisible bridge to prevent hover loss when moving mouse to dropdown -->
          <div class="absolute left-0 top-full w-full h-2"></div>

          <!-- Dropdown Menu (Opens on hover and focus-within) -->
          <div 
            class="absolute left-0 top-[calc(100%+8px)] w-[230px] bg-white rounded-[18px] border border-[#DADADA]/70 shadow-[0_12px_32px_rgba(0,0,0,0.12)] p-2.5 z-50 text-right opacity-0 pointer-events-none translate-y-1.5 transition-all duration-200 group-hover:opacity-100 group-hover:pointer-events-auto group-hover:translate-y-0 group-focus-within:opacity-100 group-focus-within:pointer-events-auto group-focus-within:translate-y-0"
            role="menu"
            aria-labelledby="user-menu-button"
          >
            <!-- User Info: Name -->
            <div class="px-3.5 py-2.5 rounded-[12px] bg-[#F8FAFC] border border-[#E2E8F0] mb-2">
              <p class="text-[#204A7A] font-bold text-[15px] leading-tight font-messiri truncate">
                {{ $navUser->name }}
              </p>
            </div>

            <!-- Profile / Dashboard Link -->
            <a 
              href="{{ $navIsAdmin ? route('admin.dashboard') : route('profile.edit') }}"
              class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-[10px] text-[#262626] hover:bg-[#F0F5FA] hover:text-[#204A7A] font-messiri font-semibold text-[14px] transition-colors mb-1"
              role="menuitem"
            >
              <span class="flex items-center gap-2">
                <i class="fa-regular fa-id-card text-[15px] text-[#204A7A]"></i>
                <span>{{ cms('global.nav.profile', 'الملف الشخصي') }}</span>
              </span>
              @unless ($navIsAdmin)
                @php $navPercent = app(\App\Services\Website\Auth\ProfileForm::class)->completion($navUser)['percent']; @endphp
                <span dir="ltr" class="rounded-full px-2 py-0.5 text-[11px] font-cairo font-bold {{ $navPercent === 100 ? 'bg-[#dcfce7] text-[#166534]' : 'bg-[#fff3cd] text-[#92400e]' }}">{{ $navPercent }}%</span>
              @endunless
            </a>

            <!-- Sign Out Action -->
            <form method="POST" action="{{ route('logout') }}" class="w-full m-0 p-0">
              @csrf
              <button 
                type="submit" 
                class="w-full flex items-center gap-2 px-3.5 py-2.5 rounded-[10px] text-[#E53935] hover:bg-[#FFF5F5] font-messiri font-semibold text-[14px] transition-colors cursor-pointer text-right"
                role="menuitem"
              >
                <i class="fa-solid fa-arrow-right-from-bracket text-[14px]"></i>
                <span>تسجيل الخروج</span>
              </button>
            </form>
          </div>
        </div>
      @else
        <a href="{{ $loginUrl }}" class="{{ $isHome ? 'lg:!w-full lg:!h-[56px] lg:!rounded-[10px] lg:!text-[18px] lg:!shadow-none' : '' }} w-[80px] h-[28px] lg:w-[154px] lg:h-[45px] rounded-[5px] lg:rounded-[16px] border border-[#204A7A] text-[#204A7A] font-messiri lg:font-cairo font-semibold text-[10px] lg:text-[14px] hover:bg-[#204A7A] hover:text-white transition-all duration-200 shadow-sm flex items-center justify-center whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">
          <span class="leading-none lg:hidden">{{ cms('global.nav.login_mobile', 'تسجيل دخول') }}</span>
          <span class="leading-none hidden lg:inline">{{ cms('global.nav.login', 'تسجيل الدخول') }}</span>
        </a>
      @endif
    </div>
  </header>

  <!-- ==================== MOBILE FULL-SCREEN MENU (Figma 4248:14557) ==================== -->
  <div id="mobile-drawer-backdrop" class="fixed inset-0 bg-black/20 z-[99] opacity-0 pointer-events-none transition-opacity duration-300 ease-in-out lg:hidden" aria-hidden="true"></div>

  <aside id="mobile-drawer" role="dialog" aria-modal="true" aria-label="القائمة الرئيسية" class="mobile-menu fixed inset-0 w-full h-screen h-[100dvh] bg-white z-[100] flex flex-col -translate-y-full overflow-y-auto overscroll-contain select-none lg:hidden">
    <div class="shrink-0 h-[72px] px-[16px] border-b border-[#dee4eb] flex items-center justify-between">
      <a href="{{ cms_url('global.nav.home_url', '/#home') }}" data-nav="home" aria-label="الصفحة الرئيسية لدار الرؤى" class="flex items-center gap-[3px]">
        <img src="/assets/website/images/nav/logo-mobile.png" alt="شعار دار الرؤى للتدريب" width="58" height="45" class="w-[58px] h-[45px] object-contain" />
        <img src="/assets/website/images/nav/wordmark-mobile.png" alt="" aria-hidden="true" width="80" height="45" class="w-[80px] h-[45px] object-contain" />
      </a>
      <button id="mobile-drawer-close" type="button" aria-label="إغلاق القائمة" class="w-[36px] h-[36px] flex items-center justify-center text-[#204A7A] cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary rounded">
        <svg class="w-[36px] h-[36px] pointer-events-none" viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M11.5 11.5l13 13M24.5 11.5l-13 13" /></svg>
      </button>
    </div>

    <nav aria-label="روابط التنقل للأجهزة الذكية" class="shrink-0 px-[16px] pt-[18px] flex flex-col font-messiri">
      <a href="{{ cms_url('global.nav.home_url', '/#home') }}" data-nav="home" class="mobile-nav-item {{ $activeNav === 'home' ? 'is-active' : '' }}">{{ cms('global.nav.home', 'الرئيسية') }}</a>
      <a href="{{ cms_url('global.nav.courses_url', '/courses') }}" data-nav="courses" class="mobile-nav-item {{ $activeNav === 'courses' ? 'is-active' : '' }}">{{ cms('global.nav.courses', 'الدورات') }}</a>
      <a href="{{ cms_url('global.nav.certifications_url', '#certifications') }}" data-nav="certifications" class="mobile-nav-item {{ $activeNav === 'certifications' ? 'is-active' : '' }}">{{ cms('global.nav.certifications', 'الشهادات الاحترافية') }}</a>
      <a href="{{ cms_url('global.nav.assessments_url', '#assessments') }}" data-nav="assessments" class="mobile-nav-item {{ $activeNav === 'assessments' ? 'is-active' : '' }}">{{ cms('global.nav.assessments', 'المقاييس') }}</a>
      <a href="{{ cms_url('global.nav.about_url', '#about') }}" data-nav="about" class="mobile-nav-item {{ $activeNav === 'about' ? 'is-active' : '' }}">{{ cms('global.nav.about', 'عن دار الرؤى') }}</a>
      <a href="{{ cms_url('global.nav.contact_url', '#contact') }}" data-nav="contact" class="mobile-nav-item {{ $activeNav === 'contact' ? 'is-active' : '' }}">{{ cms('global.nav.contact', 'تواصل معنا') }}</a>
    </nav>

    <div class="mobile-menu__space" aria-hidden="true"></div>

    <div class="shrink-0 px-[16px] pb-[24px] font-messiri">
      <div class="mx-[12px] border-t border-[#dddddd]"></div>
      <div class="pt-[28px] flex flex-col gap-[12px]">
        @if ($navUser)
          <a href="{{ $navIsAdmin ? route('admin.dashboard') : route('profile.edit') }}" class="mobile-menu__btn mobile-menu__btn--line">{{ cms('global.nav.profile', 'الملف الشخصي') }}</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="mobile-menu__btn mobile-menu__btn--fill">تسجيل الخروج</button>
          </form>
        @else
          <a href="{{ $loginUrl }}" class="mobile-menu__btn mobile-menu__btn--line">{{ cms('global.nav.login', 'تسجيل الدخول') }}</a>
          <a href="{{ route('register', ['next' => request()->getRequestUri()]) }}" class="mobile-menu__btn mobile-menu__btn--fill">{{ cms('global.nav.register', 'إنشاء حساب') }}</a>
        @endif
      </div>
    </div>
  </aside>

  <!-- Main Container -->

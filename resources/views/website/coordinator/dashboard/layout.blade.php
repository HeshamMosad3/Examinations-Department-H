{{-- لوحة المنسق — Figma: Home 4489:22328 / 4489:22481, Side Menu 4489:22589, Employees 4489:22652 / 4489:22829, Employee Detail 4489:22969 / 4489:23090 --}}
@php
  $ico = '/assets/website/icons/coordinator/dashboard';
  $img = '/assets/website/images/coordinator';
  $navItems = [
      [
          'key' => 'home',
          'label' => cms('coordinator.dashboard_nav.home', 'الرئيسية'),
          'href' => route('coordinator.dashboard'),
          'icon' => $activeNav === 'home' ? "{$ico}/nav-home-active.svg" : "{$ico}/nav-home.svg",
          'icon_size' => 22,
          'ready' => true,
      ],
      [
          'key' => 'employees',
          'label' => cms('coordinator.dashboard_nav.employees', 'الموظفون'),
          'href' => route('coordinator.employees.index'),
          'icon' => $activeNav === 'employees' ? "{$ico}/nav-users-active.svg" : "{$ico}/nav-users.svg",
          'icon_size' => 20,
          'ready' => true,
      ],
      [
          'key' => 'courses',
          'label' => cms('coordinator.dashboard_nav.courses', 'الدورات التدريبية'),
          'href' => route('coordinator.dashboard') . '#latest-courses',
          'icon' => "{$ico}/nav-courses.svg",
          'icon_size' => 20,
          'ready' => false,
      ],
      [
          'key' => 'reports',
          'label' => cms('coordinator.dashboard_nav.reports', 'تقارير جهتي'),
          'href' => '#reports-soon',
          'icon' => "{$ico}/nav-reports.svg",
          'icon_size' => 20,
          'ready' => false,
      ],
  ];
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex" />
  <meta name="referrer" content="same-origin" />
  <title>@yield('title') | {{ cms('coordinator.dashboard_nav.brand', 'دار الرؤى للتدريب') }}</title>
  <meta name="theme-color" content="#204A7A" />
  <link rel="icon" type="image/png" href="/assets/website/images/logo.png" />
  {{ (clone app(\Illuminate\Foundation\Vite::class))->useHotFile(public_path('landing.hot'))->useBuildDirectory('assets/website/build')->withEntryPoints(['resources/landing/bootstrap/app.js', 'resources/landing/bootstrap/coordinator-dashboard.js']) }}
</head>
<body class="cd-body">
  <div class="cd-shell">
    {{-- ==================== DESKTOP SIDEBAR (Right in RTL, 248px) ==================== --}}
    <aside class="cd-sidebar" aria-label="{{ cms('coordinator.dashboard_nav.aria_sidebar', 'القائمة الجانبية') }}">
      <div class="cd-sidebar-top">
        <a href="{{ route('coordinator.dashboard') }}" class="cd-brand">
          <span class="cd-brand-logo">
            <img src="{{ $img }}/logo-white.png" alt="{{ cms('coordinator.dashboard_nav.brand', 'دار الرؤى للتدريب') }}" width="55" height="56" />
          </span>
          <span class="cd-brand-name">{{ cms('coordinator.dashboard_nav.brand', 'دار الرؤى للتدريب') }}</span>
        </a>
        <div class="cd-sidebar-divider" aria-hidden="true"></div>
      </div>

      <nav class="cd-nav" aria-label="{{ cms('coordinator.dashboard_nav.aria_nav', 'التنقل الرئيسي') }}">
        @foreach ($navItems as $item)
          @php $isActive = $activeNav === $item['key']; @endphp
          <a
            href="{{ $item['href'] }}"
            class="cd-nav-link {{ $isActive ? 'is-active' : '' }}"
            @if ($isActive) aria-current="page" @endif
            @if (! $item['ready']) data-coming-soon="{{ $item['label'] }}" @endif
          >
            <span class="cd-nav-ico cd-nav-ico--{{ $item['icon_size'] }}">
              <img src="{{ $item['icon'] }}" alt="" aria-hidden="true" width="{{ $item['icon_size'] }}" height="{{ $item['icon_size'] }}" />
            </span>
            <span class="cd-nav-text">{{ $item['label'] }}</span>
            @if ($isActive)
              <span class="cd-nav-indicator" aria-hidden="true"></span>
            @endif
          </a>
        @endforeach
      </nav>

      <div class="cd-sidebar-foot">
        <form method="POST" action="{{ route('coordinator.logout') }}">
          @csrf
          <button type="submit" class="cd-logout-btn">
            <img src="{{ $ico }}/nav-logout.svg" alt="" aria-hidden="true" width="16" height="16" />
            <span>{{ cms('coordinator.dashboard_nav.logout', 'تسجيل الخروج') }}</span>
          </button>
        </form>
      </div>
    </aside>

    {{-- ==================== MOBILE SIDE MENU DRAWER (Figma 4489:22589) ==================== --}}
    <div class="cd-drawer-backdrop" id="cd-drawer-backdrop" hidden></div>
    <aside class="cd-drawer" id="cd-drawer" aria-label="{{ cms('coordinator.dashboard_nav.aria_mobile_menu', 'قائمة التنقل') }}" aria-hidden="true">
      <div class="cd-drawer-top">
        <a href="{{ route('coordinator.dashboard') }}" class="cd-drawer-brand">
          <img src="{{ $img }}/logo-white.png" alt="{{ cms('coordinator.dashboard_nav.brand', 'دار الرؤى للتدريب') }}" width="46" height="47" />
          <span>{{ cms('coordinator.dashboard_nav.brand', 'دار الرؤى للتدريب') }}</span>
        </a>
        <div class="cd-drawer-divider" aria-hidden="true"></div>
      </div>

      <nav class="cd-drawer-nav" aria-label="{{ cms('coordinator.dashboard_nav.aria_nav', 'التنقل الرئيسي') }}">
        @foreach ($navItems as $item)
          @php $isActive = $activeNav === $item['key']; @endphp
          <a
            href="{{ $item['href'] }}"
            class="cd-drawer-link {{ $isActive ? 'is-active' : '' }}"
            @if ($isActive) aria-current="page" @endif
            @if (! $item['ready']) data-coming-soon="{{ $item['label'] }}" @endif
          >
            <span class="cd-nav-ico cd-nav-ico--{{ $item['icon_size'] }}">
              <img src="{{ $item['icon'] }}" alt="" aria-hidden="true" width="{{ $item['icon_size'] }}" height="{{ $item['icon_size'] }}" />
            </span>
            <span>{{ $item['label'] }}</span>
            @if ($isActive)
              <span class="cd-nav-indicator" aria-hidden="true"></span>
            @endif
          </a>
        @endforeach
      </nav>

      <div class="cd-drawer-foot">
        <form method="POST" action="{{ route('coordinator.logout') }}">
          @csrf
          <button type="submit" class="cd-drawer-logout">
            <img src="{{ $ico }}/nav-logout.svg" alt="" aria-hidden="true" width="16" height="16" />
            <span>{{ cms('coordinator.dashboard_nav.logout', 'تسجيل الخروج') }}</span>
          </button>
        </form>
      </div>
    </aside>

    {{-- ==================== MAIN COLUMN ==================== --}}
    <div class="cd-stage">
      {{-- Mobile Header (72px, Figma 4489:22483) --}}
      <header class="cd-mobile-header">
        <button type="button" class="cd-menu-trigger" id="cd-drawer-open" aria-controls="cd-drawer" aria-expanded="false" aria-label="{{ cms('coordinator.dashboard_nav.open_menu', 'فتح القائمة') }}">
          <img src="{{ $ico }}/menu.svg" alt="" aria-hidden="true" width="34" height="34" />
        </button>

        <a href="{{ route('coordinator.dashboard') }}" class="cd-mobile-brand">
          <span class="cd-mobile-logo">
            <img src="{{ $img }}/logo-color.png" alt="{{ cms('coordinator.dashboard_nav.brand', 'دار الرؤى للتدريب') }}" width="45" height="42" />
          </span>
          <span class="cd-mobile-brand-name">{{ cms('coordinator.dashboard_nav.brand', 'دار الرؤى للتدريب') }}</span>
        </a>

        <div class="cd-mobile-user-wrap">
          <button type="button" class="cd-user-trigger" id="cd-mobile-user-btn" aria-expanded="false" aria-label="{{ cms('coordinator.dashboard_nav.account_menu', 'حساب المنسق') }}">
            <img src="{{ $ico }}/user-circle.svg" alt="" aria-hidden="true" width="32" height="32" />
          </button>
          <div class="cd-user-popover" id="cd-mobile-user-pop" hidden>
            <div class="cd-user-popover-head">
              <strong>{{ $coordinator->name }}</strong>
              <span>{{ cms('coordinator.dashboard_nav.role', 'منسق التدريب') }}</span>
            </div>
            <form method="POST" action="{{ route('coordinator.logout') }}">
              @csrf
              <button type="submit" class="cd-user-popover-out">{{ cms('coordinator.dashboard_nav.logout', 'تسجيل الخروج') }}</button>
            </form>
          </div>
        </div>
      </header>

      {{-- Desktop Topbar (90px, Figma 4489:22332) --}}
      <header class="cd-topbar">
        <div class="cd-topbar-in">
          <div class="cd-topbar-start">
            @yield('topbar_start')
          </div>
          <div class="cd-topbar-user">
            <div class="cd-topbar-user-text">
              <strong>{{ $coordinator->name }}</strong>
              <span>{{ cms('coordinator.dashboard_nav.role', 'منسق التدريب') }}</span>
            </div>
            <span class="cd-topbar-avatar" aria-hidden="true">
              <img src="{{ $ico }}/user-circle.svg" alt="" width="36" height="36" />
            </span>
          </div>
        </div>
      </header>

      {{-- Page Body --}}
      <main class="cd-main">
        <div class="cd-content">
          @yield('content')
        </div>
      </main>

      {{-- Footer --}}
      <footer class="cd-footer">
        <p>{{ cms('coordinator.dashboard_nav.copyright', '© 2026 دار الرؤى') }}</p>
      </footer>
    </div>
  </div>

  {{-- Non-intrusive toast for upcoming sidebar sections --}}
  <div class="cd-toast" id="cd-toast" role="status" aria-live="polite" hidden></div>
</body>
</html>

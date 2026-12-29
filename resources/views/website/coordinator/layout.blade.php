{{-- بوابة المنسقين — Figma: login 4422:18649 / 4422:18781, create password 4422:18587 / 4422:18746, created 4422:18700 / 4422:18724 --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex" />
  <meta name="referrer" content="same-origin" />
  <title>@yield('title') | {{ cms('coordinator.common.title', 'بوابة المنسقين') }}</title>
  <meta name="theme-color" content="#204A7A" />
  <link rel="icon" type="image/png" href="/assets/website/images/logo.png" />
  {{ (clone app(\Illuminate\Foundation\Vite::class))->useHotFile(public_path('landing.hot'))->useBuildDirectory('assets/website/build')->withEntryPoints(['resources/landing/bootstrap/app.js', 'resources/landing/bootstrap/coordinator.js']) }}
</head>
<body class="co-page">
  <header class="co-header">
    <a href="{{ route('initiative.show') }}" class="co-logo"><img src="/images/auth/auth-logo-form.png" alt="{{ cms('coordinator.common.logo_alt', 'دار الرؤى') }}" /></a>
    <div class="co-header-text">
      <strong>{{ cms('coordinator.common.title', 'بوابة المنسقين') }}</strong>
      <span>{{ cms('coordinator.common.subtitle', 'مبادرة التدريب للجميع') }}</span>
    </div>
  </header>

  <main class="co-main">
    @yield('content')
  </main>

  <footer class="co-footer">
    <span>{{ cms('coordinator.common.footer', 'مبادرة التدريب للجهات الحكومية والخاصة') }}</span>
    <strong>{{ cms('coordinator.common.brand', 'دار الرؤى') }}</strong>
  </footer>
</body>
</html>

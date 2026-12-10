@php
  // وضع الـPDF (?pdf=1): نفس الصفحة بعرض 1440px كصفحة واحدة طويلة من غير أزرار، والنصوص مفتوحة كاملة
  $pdf = $pdf ?? false;
  $img = '/assets/website/images/perceptual-report';
  $res = $img . '/result';
  $top = $styles->first();
  // نسبة النمط الغالب (90%) زي كارت النمط في فيجما
  $percent = ($top && $top['max']) ? (int) round($top['score'] / $top['max'] * 100) : 0;

  // الكروت الأربعة (Figma #3509:8645 desktop / #3509:6619 mobile): الألوان من التصميم
  $cards = [
    [
      'key' => 'strengths', 'expandable' => true, 'bg' => '#f4fef9', 'edge' => '#10b981', 'ring' => '#a0d8b4', 'ring_m' => '#a0d8b4',
      'badge' => cms('perceptual_result.sections.strengths_badge', 'ميزات رئيسية'), 'badge_bg' => 'rgba(209,250,229,0.7)', 'badge_border' => 'rgba(167,243,208,0.8)', 'color' => '#047857',
      'title' => cms('perceptual_result.sections.strengths_card_title', 'نقاط قوتك'), 'icon_bg' => 'rgba(209,250,229,0.9)', 'icon_border' => 'rgba(167,243,208,0.6)',
      'icon' => 'sparkles-outline.svg', 'btn_bg' => '#f9fffb', 'btn_border' => 'rgba(167,243,208,0.8)', 'chevron' => 'chevron-green.svg', 'text' => $report['strengths_text'],
    ],
    [
      'key' => 'growth', 'expandable' => true, 'bg' => '#fffdf3', 'edge' => '#f59e0b', 'ring' => '#edd0c1', 'ring_m' => '#f3dbc9',
      'badge' => cms('perceptual_result.sections.development_badge', 'فرص نمو'), 'badge_bg' => '#fef5d0', 'badge_border' => 'rgba(234,220,163,0.8)', 'color' => '#92400e',
      'title' => cms('perceptual_result.sections.development_title', 'جوانب يمكن تطويرها'), 'icon_bg' => '#faf0c7', 'icon_border' => 'rgba(234,220,163,0.6)',
      'icon' => 'bulb.svg', 'btn_bg' => '#fffffe', 'btn_border' => 'rgba(234,220,163,0.8)', 'chevron' => 'chevron-amber.svg', 'text' => $report['development_text'],
    ],
    [
      'key' => 'strategies', 'expandable' => true, 'bg' => '#f6fbff', 'edge' => '#0ea5e9', 'ring' => '#9ecbe0', 'ring_m' => '#9ecbe0',
      'badge' => cms('perceptual_result.sections.strategies_badge', 'استراتيجيات'), 'badge_bg' => '#e2f3fe', 'badge_border' => 'rgba(191,228,247,0.8)', 'color' => '#1f7ca5',
      'title' => $report['strategies_title'], 'icon_bg' => '#e2f3fe', 'icon_border' => 'rgba(191,228,247,0.6)',
      'icon' => 'eye-sparkles.svg', 'btn_bg' => '#f9fcff', 'btn_border' => 'rgba(191,228,247,0.8)', 'chevron' => 'chevron-sky.svg', 'text' => $report['strategies_text'],
    ],
    [
      'key' => 'remember', 'expandable' => false, 'bg' => '#f8f8ff', 'edge' => '#727dee', 'ring' => '#e9d9f9', 'ring_m' => '#e9d9f9',
      'title' => cms('perceptual_result.sections.remember_title', 'تذكّر'), 'icon_bg' => '#e9ebfa', 'icon_border' => '#d1d4f3',
      'icon' => 'bell.svg', 'text' => $report['remember_text'],
    ],
  ];

  $infoItems = [
    ['icon' => 'user-check.svg', 'label' => cms('perceptual_result.info.beneficiary', 'المستفيد'), 'mlabel' => cms('perceptual_result.info.beneficiary_mobile', 'المستخدم'), 'value' => $beneficiary, 'w' => 'lg:w-[119px]', 'mw' => 'flex-1 min-w-[113px] lg:flex-none', 'wrap' => true],
    ['icon' => 'date.svg', 'label' => cms('perceptual_result.info.date', 'تاريخ التنفيذ'), 'mlabel' => cms('perceptual_result.info.date', 'تاريخ التنفيذ'), 'value' => now()->format('d M Y'), 'w' => 'lg:w-[130px]', 'mw' => 'w-[99px]'],
    ['icon' => 'report.svg', 'label' => cms('perceptual_result.info.report_code', 'رقم التقرير المعتمد'), 'mlabel' => cms('perceptual_result.info.report_code', 'رقم التقرير المعتمد'), 'value' => $reportCode, 'w' => 'lg:w-[241px]', 'mw' => 'w-[122px]'],
  ];
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ cms('perceptual_result.header.seo_title', 'تقرير نتائج مقياس الأنماط الإدراكية | دار الرؤى للتدريب') }}</title>
  <meta name="robots" content="noindex" />
  <meta name="theme-color" content="#204A7A" />
  <link rel="icon" type="image/png" href="/assets/website/images/logo.png" />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&family=El+Messiri:wght@400;500;600;700&display=swap" rel="stylesheet">

  @unless ($pdf)
  {{ (clone app(\Illuminate\Foundation\Vite::class))->useHotFile(public_path('landing.hot'))->useBuildDirectory('assets/website/build')->withEntryPoints(['resources/landing/style.css']) }}
  @endunless
  <style>
    @media print {
      .pr-no-print { display: none !important; }
      body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
      .pr-clamp { -webkit-line-clamp: unset !important; display: block !important; }
    }
  </style>
  @if ($pdf)
    @include('website.partials.pdf-head')
  @endif
</head>
<!-- Figma: Desktop 4248:14747 / Mobile 4248:14590 (عرض المزيد: 3509:8442 / 3509:8403 / 3509:8481) -->
<body class="pt-0 bg-white lg:bg-[#f6f6f6] text-[#262626] min-h-screen font-messiri antialiased {{ $pdf ? 'pdf-mode' : '' }}">
@if ($pdf)
  @include('website.partials.pdf-bar', ['back' => request()->fullUrlWithoutQuery(['pdf', 'print']), 'backLabel' => 'رجوع للنتيجة'])
@endif

<main id="pdf-root" class="w-full max-w-[393px] sm:max-w-[720px] lg:max-w-[1440px] mx-auto px-4 lg:px-[100px] pb-[48px] lg:pb-[112px] flex flex-col items-center gap-6 lg:gap-16">

  <!-- Logo -->
  <a href="/" class="bg-[#204a7a] w-[77px] h-[79px] lg:w-[156px] lg:h-[138px] flex items-center justify-center shrink-0 px-[14px] py-[29px] lg:p-[14px]" aria-label="دار الرؤى للتدريب - الرئيسية">
    <img src="{{ cms_image('perceptual_result.header.logo', $img . '/logo.png') }}" alt="دار الرؤى للتدريب" class="w-[50px] h-[51px] lg:w-[95px] lg:h-[96px] object-contain object-bottom" />
  </a>

  <div class="w-full flex flex-col items-center gap-12 lg:gap-[98px]">
    <div class="w-full flex flex-col items-center gap-12 lg:gap-16">

      <!-- Heading (Figma #3509:8532 / #3509:6494) -->
      <header class="w-full flex flex-col items-center gap-2 lg:gap-5 text-center lg:max-w-[602px]">
        <div class="flex items-center justify-center gap-[2px] lg:gap-[10px] pr-2 lg:pr-0 w-full">
          <img src="{{ $img }}/check-shield.svg" alt="" width="32" height="35" class="w-[23px] h-[25px] lg:w-[32px] lg:h-[35px] shrink-0" />
          <h1 class="font-bold lg:font-semibold text-[18px] lg:text-[36px] leading-normal lg:leading-[1.5] text-[#204a7a] whitespace-nowrap">{{ cms('perceptual_result.header.title', 'تقرير نتائج مقياس الأنماط الإدراكية') }}</h1>
        </div>
        <p class="font-medium text-[14px] lg:text-[25px] leading-normal text-[#262626] max-w-[311px] lg:max-w-[602px]">{{ cms('perceptual_result.header.subtitle', 'اكتشف النمط الإدراكي، الغالب لديك (بصري، سمعي، أو حسي) لتحسين أساليب التعلم والتواصل.') }}</p>
      </header>

      <!-- Report info (Figma #3509:8539 / #3509:6503) -->
      <section class="w-full max-w-[361px] lg:max-w-none bg-white rounded-[16px] lg:rounded-[20px] drop-shadow-[0px_1px_4.55px_rgba(0,0,0,0.04)] flex flex-wrap lg:flex-nowrap items-start justify-center lg:justify-between gap-[10px] lg:px-12 lg:py-8">
        @foreach ($infoItems as $item)
          <div class="flex flex-col items-center gap-2 lg:gap-4 p-[10px] lg:p-0 min-h-[117px] lg:min-h-0 {{ $item['mw'] }} lg:w-auto {{ $item['w'] }}">
            <div class="bg-[#fff0e4] rounded-[8px] lg:rounded-[11px] size-[32px] lg:size-[60px] flex items-center justify-center shrink-0">
              <img src="{{ $img }}/{{ $item['icon'] }}" alt="" class="size-[19px] lg:size-[32px] object-contain" />
            </div>
            <p class="font-medium text-[11px] lg:text-[18px] leading-[16.5px] text-[#565656] whitespace-nowrap lg:min-h-[25px]"><span class="lg:hidden">{{ $item['mlabel'] }}</span><span class="hidden lg:inline">{{ $item['label'] }}</span></p>
            <p class="font-semibold text-[14px] lg:text-[25px] leading-[20px] text-[#1e293b] text-center max-w-full {{ ($item['wrap'] ?? false) ? 'max-lg:whitespace-normal max-lg:break-words' : '' }} whitespace-nowrap lg:min-h-[29px] lg:flex lg:items-center" dir="auto">{{ $item['value'] }}</p>
          </div>
        @endforeach
      </section>

      @include('website.partials.perceptual-overview')

      <!-- درجاتك في الاختبار (Figma 4248:14859 / 4248:14706): درجات المستخدم الفعلية من قاعدة البيانات -->
      @php
        $names = [
          'visual' => cms('perceptual_result.orbit.visual_label', 'بصري'),
          'auditory' => cms('perceptual_result.orbit.auditory_label', 'سمعي'),
          'kinesthetic' => cms('perceptual_result.orbit.kinesthetic_label', 'حسي'),
        ];
        $balanced = count($report['active_styles']) > 2;
        $topScore = $styles->max('score');
      @endphp
      <section class="w-full max-w-[361px] xl:max-w-none -mt-6 xl:mt-0 bg-white border-[1.5px] border-[#bac7d6] rounded-[16px] p-[16px] xl:p-[24px] flex flex-col gap-[16px] xl:gap-[20px]" aria-labelledby="pr-scores">
        <h2 id="pr-scores" class="font-bold text-[17px] xl:text-[24px] leading-[26px] xl:leading-[36px] text-[#204a7a]">{{ cms('perceptual_result.scores.title', 'درجاتك في الاختبار') }}</h2>
        <table class="w-full table-fixed border-separate border-spacing-y-[8px] xl:border-spacing-y-[10px] -my-[8px] xl:-my-[10px]">
          <thead>
            <tr class="h-[40px] xl:h-[55px] text-[12px] xl:text-[16px] text-[#262626] font-medium">
              <th scope="col" class="bg-[#e9edf2] rounded-r-[8px] text-right font-medium px-[12px] xl:px-[20px]">{{ cms('perceptual_result.scores.style', 'النمط الإدراكي') }}</th>
              <th scope="col" class="bg-[#e9edf2] w-[76px] xl:w-[280px] text-center font-medium">{{ cms('perceptual_result.scores.mine', 'درجتك') }}</th>
              <th scope="col" class="bg-[#e9edf2] rounded-l-[8px] w-[82px] xl:w-[300px] text-center font-medium pl-[12px] xl:pl-[20px]">{{ cms('perceptual_result.scores.total', 'الدرجة الكلية') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($styles as $row)
              @php $isTop = ! $balanced && $row['score'] === $topScore; $cell = $isTop ? 'bg-[#204a7a] text-white' : 'bg-[#e9edf2]'; @endphp
              <tr class="h-[60px] xl:h-[70px]">
                <th scope="row" class="{{ $cell }} rounded-r-[10px] text-right px-[12px] xl:px-[20px] text-[14px] xl:text-[20px] {{ $isTop ? 'font-bold' : 'font-medium text-[#262626]' }}">{{ $names[$row['key']] ?? $row['name'] }}@if ($isTop) · {{ cms('perceptual_result.scores.highest', 'الأعلى') }}@endif</th>
                <td class="{{ $cell }} text-center font-bold text-[24px] xl:text-[28px] leading-[32px] {{ $isTop ? '' : 'text-[#204a7a]' }}">{{ $row['score'] }}</td>
                <td class="{{ $cell }} rounded-l-[10px] text-center text-[14px] xl:text-[20px] pl-[12px] xl:pl-[20px] {{ $isTop ? '' : 'text-[#18385c]' }}">{{ $row['max'] }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
        <p class="bg-[#e9edf2] rounded-[8px] p-[10px] xl:px-[16px] xl:py-[12px] text-[12px] xl:text-[16px] leading-[20px] xl:leading-[24px] text-[#262626]">{{ str_replace(':max', (string) $styles->max('max'), cms('perceptual_result.scores.note', 'تعرض الدرجات نتائجك الفعلية في كل نمط من أصل :max.')) }}</p>
      </section>

      <!-- Four cards (Figma #3509:8645 / #3509:6619) -->
      <div class="w-full max-w-[361px] lg:max-w-none flex flex-col lg:grid lg:grid-cols-2 gap-6 lg:gap-x-[46px] lg:gap-y-16 items-start lg:items-stretch -mt-6 lg:mt-0">
        @foreach ($cards as $card)
          <article class="relative border-r-[3px] lg:border-r-[5px] rounded-[17px] lg:rounded-[30px] w-full flex flex-col" style="background:{{ $card['bg'] }};border-right-color:{{ $card['edge'] }}" @if ($card['expandable']) data-expandable @endif>
            <div class="rounded-[17px] lg:rounded-[30px] border lg:border-2 pt-[15px] pb-[17px] pr-[17px] pl-6 lg:pt-[25px] lg:pb-[26px] lg:pr-[30px] lg:pl-[40px] min-h-[174px] lg:min-h-[289px] flex-1 flex flex-col justify-between" style="border-color:{{ $card['ring'] }}">
              <div class="flex-1 flex flex-col justify-between gap-[18px] lg:gap-[24px]">
                <div class="flex flex-col gap-4 lg:gap-6">
                  <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-[10px] lg:gap-[18px] min-w-0">
                      <div class="rounded-[12px] lg:rounded-[20px] border lg:border-[1.658px] size-[32px] lg:size-[54px] flex items-center justify-center shrink-0 p-px lg:p-[1.658px]" style="background:{{ $card['icon_bg'] }};border-color:{{ $card['icon_border'] }}">
                        @if ($card['key'] === 'strategies')
                          <span class="relative block size-[18px] lg:size-[30px] overflow-hidden"><span class="absolute inset-[8.33%_4.17%_12.5%_8.33%]"><img src="{{ $res }}/{{ $card['icon'] }}" alt="" class="absolute block max-w-none left-[-3.81%] top-0 w-[103.81%] h-[104.21%]" /></span></span>
                        @else
                          <img src="{{ $res }}/{{ $card['icon'] }}" alt="" class="size-[18px] lg:size-[30px]" />
                        @endif
                      </div>
                      <h3 class="font-semibold text-[17px] lg:text-[28.191px] leading-[1.3] lg:leading-[1.5] text-[#262626] min-w-0">{{ $card['title'] }}</h3>
                    </div>
                    @if ($card['expandable'])
                      <span class="shrink-0 rounded-full lg:rounded-[20px] border lg:border-[1.658px] px-[11px] py-[3px] lg:w-[145px] lg:h-[42px] lg:py-[5.658px] flex items-center justify-center font-bold text-[10px] lg:text-[20px] leading-normal whitespace-nowrap" style="background:{{ $card['badge_bg'] }};border-color:{{ $card['badge_border'] }};color:{{ $card['color'] }}">{{ $card['badge'] }}</span>
                    @endif
                  </div>
                  <p class="font-semibold text-[12px] lg:text-[20px] leading-[1.5] text-[#565656] text-right @if ($card['expandable']) pr-clamp line-clamp-2 @endif" @if ($card['expandable']) data-card-text @endif>{{ $card['text'] }}</p>
                </div>
                @if ($card['expandable'])
                  <button type="button" data-toggle aria-expanded="false" class="pr-no-print self-start lg:w-[161px] lg:h-[50px] rounded-full lg:rounded-[30px] border lg:border-[1.658px] px-[13px] py-[5px] lg:px-[21.658px] lg:py-[9.658px] flex items-center justify-center gap-[6px] lg:gap-[10px] cursor-pointer font-bold text-[12px] lg:text-[19.899px] leading-normal whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2" style="background:{{ $card['btn_bg'] }};border-color:{{ $card['btn_border'] }};color:{{ $card['color'] }};--tw-ring-color:{{ $card['color'] }}">
                    <span data-label-more>{{ cms('perceptual_result.sections.show_more', 'عرض المزيد') }}</span>
                    <span data-label-less class="hidden">{{ cms('perceptual_result.sections.show_less', 'عرض أقل') }}</span>
                    <img src="{{ $res }}/{{ $card['chevron'] }}" alt="" data-chevron class="w-[14px] h-[14px] lg:h-[23px] transition-transform duration-200" />
                  </button>
                @endif
              </div>
            </div>
          </article>
        @endforeach
      </div>
    </div>

    <!-- Actions (Figma #3509:8665 / #3509:6635) -->
    <div class="pr-no-print w-full max-w-[346px] lg:max-w-none flex items-center justify-between lg:justify-center gap-3 lg:gap-[75px]">
      <a href="{{ request()->fullUrlWithQuery(['pdf' => 1, 'print' => 1]) }}" target="_blank" rel="noopener" class="w-[165px] lg:w-[290px] h-[45px] lg:h-[60px] rounded-[10px] lg:rounded-[15px] bg-[#204a7a] text-[#e9edf2] font-semibold text-[14px] lg:text-[21px] leading-[1.5] flex items-center justify-center gap-2 hover:bg-[#102744] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#204a7a] focus-visible:ring-offset-2 cursor-pointer">
        <img src="{{ $img }}/download.svg" alt="" class="w-[18px] h-[16px] lg:w-[22px] lg:h-[20px]" />
        <span>{{ cms('perceptual_result.sections.download_button', 'تحميل التقرير') }}</span>
      </a>
      <a href="/" class="w-[165px] lg:w-[290px] h-[45px] lg:h-[60px] rounded-[10px] lg:rounded-[15px] border border-[#204a7a] text-[#204a7a] font-semibold text-[14px] lg:text-[21px] leading-[1.5] flex items-center justify-center gap-2 hover:bg-[#e9edf2] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#204a7a] focus-visible:ring-offset-2">
        <img src="{{ $img }}/home.svg" alt="" class="size-[18px] lg:size-[24px]" />
        <span>{{ cms('perceptual_result.sections.home_button', 'العودة إلى الرئيسية') }}</span>
      </a>
    </div>
  </div>
</main>

<script>
  // عرض المزيد / عرض أقل: بيفتح النص كامل وبيقلب السهم
  document.querySelectorAll('[data-expandable]').forEach((card) => {
    const button = card.querySelector('[data-toggle]');
    const text = card.querySelector('[data-card-text]');
    if (!button || !text) return;
    button.addEventListener('click', () => {
      const open = button.getAttribute('aria-expanded') !== 'true';

      // المربع اللي جنبه في نفس الصف يفضل بطوله اللي كان عليه، والمربع المفتوح بس هو اللي يكبر (لازم يتقاس قبل ما النص يتفتح)
      const mates = [...document.querySelectorAll('article')].filter((other) => other !== card && Math.abs(other.offsetTop - card.offsetTop) < 4);
      if (open) {
        card.style.height = '';
        card.style.alignSelf = '';
        mates.forEach((mate) => { mate.style.height = `${mate.offsetHeight}px`; mate.style.alignSelf = 'start'; });
      } else {
        mates.forEach((mate) => { mate.style.height = ''; mate.style.alignSelf = ''; });
      }

      button.setAttribute('aria-expanded', String(open));
      text.classList.toggle('line-clamp-2', !open);
      button.querySelector('[data-label-more]').classList.toggle('hidden', open);
      button.querySelector('[data-label-less]').classList.toggle('hidden', !open);
      button.querySelector('[data-chevron]').classList.toggle('rotate-180', open);
    });
  });
</script>
@if ($pdf)
  @include('website.partials.pdf-body')
@endif
</body>
</html>

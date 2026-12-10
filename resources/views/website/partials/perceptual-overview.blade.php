{{--
  نتيجة أنماط الإدراك: رسمة الأنماط + «النمط الأكثر حضوراً لديك» + «ماذا تعني هذه النتيجة؟»
  مشتركة بين صفحة النتيجة (Figma 4248:15065 / 4248:14904) والتقرير (4248:14747 / 4248:14590). الديسكتوب من 1280.
  $report (من PerceptualReportBuilder)، $styles (الأنماط مرتبة من الأعلى)، $mobileGap (المسافة تحت الرسمة على الموبايل: 24 في النتيجة، 48 في التقرير).
--}}
@php
  $res = '/assets/website/images/perceptual-report/result';
  $mobileGap = $mobileGap ?? 'gap-12';

  // ألوان كارت النمط حسب النمط
  $palettes = [
    'visual' => ['name' => cms('perceptual_result.highlights.visual_name', 'النمط البصري'), 'icon' => $res . '/eye.svg', 'border' => '#4369ce', 'label' => '#224fcb', 'from' => '#fcfdfe', 'via' => '#f1f6fe', 'to' => '#ecf1ff'],
    'auditory' => ['name' => cms('perceptual_result.highlights.auditory_name', 'النمط السمعي'), 'icon' => $res . '/headphones.svg', 'border' => '#7c3aed', 'label' => '#6d2fd1', 'from' => '#fdfcff', 'via' => '#f7f3ff', 'to' => '#f1eaff'],
    'kinesthetic' => ['name' => cms('perceptual_result.highlights.kinesthetic_name', 'النمط الحسي'), 'icon' => $res . '/heart.svg', 'border' => '#ec4899', 'label' => '#c2347e', 'from' => '#fffcfe', 'via' => '#fff5fa', 'to' => '#fdecf4'],
  ];

  // الأنماط اللي بتظهر: الغالب لوحده، أو النمطين في المستويات المزدوجة، والمتوازن كارت واحد (Figma 4251:17640)
  $shown = $styles->filter(fn ($row) => in_array($row['key'], $report['active_styles'], true))->values();
  if ($shown->isEmpty()) { $shown = $styles->take(1)->values(); }
  $isBalanced = $shown->count() > 2;
  $rankLabels = [
    cms('perceptual_result.highlights.top_label', 'النمط الأكثر حضوراً لديك'),
    cms('perceptual_result.highlights.second_label', 'النمط الثاني حضوراً لديك'),
  ];
  $isDual = ! $isBalanced && $shown->count() === 2;
  // ماذا تعني هذه النتيجة؟ = «ملخص نتيجتك» المخزن للمستوى في قاعدة البيانات
  $insightText = trim((string) ($report['summary_text'] ?: $report['summary']));
@endphp
<div class="w-full flex flex-col xl:flex-row xl:items-start {{ $mobileGap }} xl:gap-[27px]">

  <!-- نتيجتك في الأنماط الإدراكية -->
  <section class="relative bg-white overflow-clip border border-[#d6e6f8] xl:border-0 rounded-[20px] xl:rounded-[30px] shadow-[0px_0.8px_0px_rgba(91,89,89,0.25)] xl:shadow-[0px_5px_11.8px_rgba(0,0,0,0.03)] w-full max-w-[361px] xl:max-w-none xl:w-[630px] h-[455px] xl:h-[609px] shrink-0 self-center xl:self-auto" aria-labelledby="pr-chart">
    <div class="absolute left-1/2 -translate-x-1/2 top-[19px] xl:top-[24px] w-[320px] xl:w-[582px] max-w-[calc(100%-24px)] h-[33px] xl:h-[48px] flex items-center justify-between border-b border-[#f1f5f9] pb-[13px]">
      <h2 id="pr-chart" class="flex items-center gap-[6px] xl:gap-[8px] font-semibold xl:font-bold text-[14px] xl:text-[21px] leading-[1.5] xl:leading-[normal] text-[#262626] whitespace-nowrap">
        <img src="{{ $res }}/test-output.svg" alt="" class="size-[16px] xl:size-[24px]" />
        <span>{{ cms('perceptual_result.chart.heading', 'نتيجتك في الأنماط الإدراكية') }}</span>
      </h2>
      <span class="rounded-full bg-[#f1f5f9] px-[12px] py-[4px] font-medium text-[12px] xl:text-[14px] leading-[1.5] xl:leading-[normal] text-[#565656] whitespace-nowrap">{{ cms('perceptual_result.chart.badge', '3 أنماط إدراك') }}</span>
    </div>

    <div class="absolute top-[82px] left-[8px] right-[4.3px] xl:top-[100px] xl:left-1/2 xl:right-auto xl:w-[466px] xl:-translate-x-1/2">
      @include('website.partials.perceptual-orbit', ['theme' => $report['theme'], 'percents' => null])
    </div>

    <p class="absolute left-0 right-0 text-center font-normal text-[11px] xl:text-[20px] leading-[normal] text-[#565656] top-[426px] -translate-y-1/2 xl:top-[555px] whitespace-nowrap">{{ cms('perceptual_result.chart.note', 'تكامل أنماطك يرسم بصمتك الخاصة في الفهم والتعلّم.') }}</p>
  </section>

  <div class="flex flex-col gap-6 xl:gap-[39px] w-full max-w-[361px] xl:max-w-none xl:w-[581px] xl:shrink-0 self-center xl:self-auto">

    <!-- النمط الأكثر حضوراً لديك -->
    <section class="bg-white border border-[#e2e8f0] rounded-[16px] shadow-[0px_2px_8px_-2px_rgba(15,23,42,0.04)] xl:shadow-none p-[17px] xl:p-[30px] min-h-[137px] xl:h-[265px] flex flex-col justify-center" aria-label="{{ $rankLabels[0] }}">
      @if ($isBalanced)
        <div class="rounded-[12px] border border-r-[5px] xl:border-r-[8px] h-[101px] xl:h-[172px] px-[12px] xl:px-[14px] flex items-center justify-between gap-3" style="border-color:#735297;background-image:linear-gradient(to right, #fcfdfe, #fdfcfd 50%, #e9e3fa)">
          <div class="flex flex-col items-start gap-[11px] xl:gap-[16px] min-w-0">
            <span class="font-semibold text-[12px] xl:text-[21px] leading-[1.5] whitespace-nowrap bg-clip-text text-transparent" style="background-image:linear-gradient(to bottom, #3969a0, #715988 50%, #c45a94)">{{ $rankLabels[0] }}</span>
            <span class="font-bold text-[18px] xl:text-[32px] leading-[normal] xl:leading-[40px] whitespace-nowrap bg-clip-text text-transparent" style="background-image:linear-gradient(to bottom, #7a45cd, #3969a0 50%, #c45a94)">{{ cms('perceptual_result.highlights.balanced_name', 'النمط المتوازن') }}</span>
          </div>
          <img src="{{ $res }}/balance-scale.svg" alt="" class="w-[34px] h-[28px] xl:w-[56px] xl:h-[47px] shrink-0 xl:me-0 me-[3px] ms-[6px]" />
        </div>
      @else
        <div class="flex flex-col {{ $isDual ? 'xl:flex-row' : '' }} gap-3 xl:gap-4">
          @foreach ($shown as $i => $row)
            @php $pl = $palettes[$row['key']] ?? $palettes['visual']; @endphp
            <div class="min-w-0 {{ $isDual ? 'xl:flex-1' : '' }} rounded-[12px] border border-r-[5px] xl:border-r-[8px] h-[101px] xl:h-[172px] px-[12px] xl:px-[14px] flex items-center justify-between gap-3" style="border-color:{{ $pl['border'] }};background-image:linear-gradient(to right, {{ $pl['from'] }}, {{ $pl['via'] }} 37.572%, {{ $pl['to'] }})">
              <div class="flex flex-col items-start gap-[11px] xl:gap-[16px] min-w-0">
                <span class="font-semibold text-[12px] {{ $isDual ? 'xl:text-[15px]' : 'xl:text-[21px]' }} leading-[1.5] whitespace-nowrap" style="color:{{ $pl['label'] }}">{{ $rankLabels[$i] ?? $rankLabels[0] }}</span>
                <span class="font-bold text-[18px] {{ $isDual ? 'xl:text-[24px]' : 'xl:text-[32px]' }} leading-[normal] xl:leading-[40px] text-[#18385c] whitespace-nowrap">{{ $pl['name'] }}</span>
              </div>
              <span class="flex items-center justify-center shrink-0 w-[50px] h-[47px] {{ $isDual ? 'xl:w-[40px] xl:h-[40px]' : 'xl:w-[80px] xl:h-[76px]' }}">
                <img src="{{ $pl['icon'] }}" alt="" class="size-[40px] {{ $isDual ? 'xl:size-[36px]' : 'xl:size-[54px]' }}" />
              </span>
            </div>
          @endforeach
        </div>
      @endif
    </section>

    <!-- ماذا تعني هذه النتيجة؟ -->
    <section class="rounded-[16px] xl:rounded-[20px] border border-[#a3c0e2] px-[15px] py-[18px] xl:px-[18px] xl:pt-[40px] xl:pb-[30px] min-h-[159px] xl:min-h-[306px] flex items-start gap-[8px] xl:gap-[12px]" style="background-image:linear-gradient(79deg, #fff 1%, #d2dfef 99%)" aria-labelledby="pr-insight">
      <span class="flex size-[41px] xl:size-[56px] shrink-0 items-center justify-center rounded-[12px] bg-[#204a7a]"><img src="{{ $res }}/lightbulb-on.svg" alt="" class="size-[22px] xl:size-[32px]" /></span>
      <div class="flex min-w-0 flex-1 flex-col gap-[10px] xl:gap-[40px]">
        <div class="flex items-center justify-between w-full">
          <h2 id="pr-insight" class="font-bold text-[14px] xl:text-[25px] leading-[22px] xl:leading-[normal] text-[#172554] whitespace-nowrap">{{ cms('perceptual_result.insight.title', 'ماذا تعني هذه النتيجة؟') }}</h2>
          <span class="flex items-center gap-[4px] rounded-full bg-white xl:bg-[#e9edf2] px-[12px] py-[3px] font-medium xl:font-semibold text-[10px] xl:text-[14px] leading-[16px] text-[#204a7a] h-[22px] xl:h-[33px] shrink-0">
            <span>{{ cms('perceptual_result.insight.badge', 'تحليل ذكي') }}</span>
            <img src="{{ $res }}/sparkle-ai.svg" alt="" class="size-[11px] xl:size-[13px]" />
          </span>
        </div>
        <p class="w-full font-medium text-[11px] xl:text-[20px] leading-[18px] xl:leading-[1.5] text-[#565656] text-justify">{{ $insightText }}</p>
      </div>
    </section>
  </div>
</div>

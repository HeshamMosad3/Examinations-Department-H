<!-- ==================== 8. SECTION: آراء المتدربين (#952:4234 / #954:7735) ==================== -->
<section id="about" aria-labelledby="testimonials-title" class="pt-[25px] md:pt-[64px] pb-[25px] md:pb-[64px] px-0 md:px-12 lg:px-0 relative overflow-hidden">

  <div class="max-w-[992px] mx-auto">

    <div class="text-center mb-[23px] lg:mb-[40px] w-full flex flex-col items-center px-4 md:px-0">
      <!-- Title and Marks Block -->
      <div class="flex flex-row items-center justify-center gap-1.5 sm:gap-4 md:gap-[24px] w-full max-w-[361px] md:max-w-none mx-auto">
        
        <!-- Right Mark (Visual Right in RTL) -->
        <div class="flex items-center w-[36px] min-[370px]:w-[48px] min-[390px]:w-[56.56px] md:w-[109px] shrink" dir="ltr" aria-hidden="true">
          <!-- Diamond is closest to text (left side of this block) -->
          <div class="w-[5px] h-[5px] min-[370px]:w-[5.65px] min-[370px]:h-[5.65px] md:w-[6px] md:h-[6px] rotate-45 bg-[#204A7A] shrink-0 mx-1 md:mx-2"></div>
          <!-- Line fades to the right (away from text) -->
          <div class="flex-1 h-[1.5px] bg-gradient-to-r from-[#204A7A] to-transparent"></div>
        </div>
        
        <!-- Text -->
        <h2 id="testimonials-title" class="text-[16px] min-[370px]:text-[17.5px] min-[390px]:text-[18px] md:text-[29px] text-[#1D436E] md:text-brand-primary whitespace-nowrap shrink-0" style="font-family: 'El Messiri', sans-serif; font-weight: 600; line-height: 1.5;">{{ cms('home.testimonials.title', 'آراء المتدربين') }}</h2>

        <!-- Left Mark (Visual Left in RTL) -->
        <div class="flex items-center w-[36px] min-[370px]:w-[48px] min-[390px]:w-[56.56px] md:w-[109px] shrink" dir="ltr" aria-hidden="true">
          <!-- Line fades to the left (away from text) -->
          <div class="flex-1 h-[1.5px] bg-gradient-to-l from-[#204A7A] to-transparent"></div>
          <!-- Diamond is closest to text (right side of this block) -->
          <div class="w-[5px] h-[5px] min-[370px]:w-[5.65px] min-[370px]:h-[5.65px] md:w-[6px] md:h-[6px] rotate-45 bg-[#204A7A] shrink-0 mx-1 md:mx-2"></div>
        </div>

      </div>
    </div>

    @php
      // Reviews from Figma (desktop 4195:15505 / mobile 4195:14211), in display order (RTL: first card on the right).
      // Each text/name can be changed in the CMS (home.testimonials.card_N_quote / card_N_name).
      $testimonials = [
        ['quote' => 'تجربة رائعة ومفيدة جداً انصح كل من يقرأ تعليقي الالتحاق بالدورات.', 'name' => 'أبا معاذ', 'color' => '#204A7A'],
        ['quote' => 'الله يجزاهم خير ويعطيهم العافية مركز يوفر لك دورات مجانية اذا ماتبي شهادة، غير القيمة العلمية والفائدة داخل الدورة الله يكتب اجرهم.', 'name' => 'محمد الشمري', 'color' => '#27797E'],
        ['quote' => 'السلام عليكم ورحمه الله وبركاته الحقيقة معهد ممتاز والله يوفقهم.', 'name' => 'سعيد المالكي', 'color' => '#5682B3'],
        ['quote' => 'ما شاء الله تبارك الرحمن خدمة مميزة جدا حيث أن الدكاترة مبدعين في تدريب وإلقاء الدروس بشكل سريع وسهل جدا ورائع.', 'name' => 'أم عبدالله الرويلي', 'color' => '#204A7A'],
        ['quote' => 'حضرت عندهم أكثر من دورة و الدورات إلى جانب انها مفيدة جدا بل هي ممتعة جدا.', 'name' => 'hammoody MH7 gamer', 'color' => '#27797E'],
      ];
      $star = '<svg class="testi-star" viewBox="0 0 14 14" aria-hidden="true"><path d="M6.723 1.338a.31.31 0 0 1 .554 0l1.348 2.73c.089.179.22.335.382.453.162.117.35.194.548.223l3.014.441a.31.31 0 0 1 .171.527L10.561 7.834a1.25 1.25 0 0 0-.356 1.096l.514 2.998a.31.31 0 0 1-.45.327L7.575 10.839a1.24 1.24 0 0 0-1.151 0l-2.693 1.416a.31.31 0 0 1-.449-.327l.514-2.998a1.25 1.25 0 0 0-.357-1.096L1.26 5.713a.31.31 0 0 1 .172-.529l3.013-.44c.198-.029.387-.106.549-.224.162-.118.293-.273.382-.453L6.723 1.338Z" fill="#E6B844" stroke="#E6B844" stroke-width=".817" stroke-linejoin="round"/></svg>';
    @endphp

    <!-- Testimonial Slider: phones/tablets = centred carousel (side cards smaller), desktop = 3 per view -->
    <div class="relative overflow-hidden w-full">
      <div id="testimonials-slider" data-mobile-start="3" class="relative flex gap-[16.5px] lg:gap-[37px] overflow-x-auto snap-x snap-mandatory no-scrollbar scroll-smooth py-3 items-stretch w-full">
        @foreach ($testimonials as $i => $t)
          @php
            $n = $i + 1;
            $quote = cms("home.testimonials.card_{$n}_quote", $t['quote']);
            $name = cms("home.testimonials.card_{$n}_name", $t['name']);
            $initial = mb_substr(trim($name), 0, 1);
          @endphp
          <article class="testimonial-card flex-none snap-center rounded-[13.6px] lg:rounded-[16px] bg-gradient-to-r from-[#AFCAEA] from-[6%] to-[#6485AC] to-[71%] p-[0.45px] lg:p-[0.5px] w-[307px] lg:w-[calc((100%_-_74px)/3)] lg:max-w-[280px] cursor-pointer lg:cursor-default">
            <div class="relative bg-[#FEFEFE] rounded-[13.2px] lg:rounded-[15.6px] w-full h-full lg:min-h-[236px] p-[19.5px] lg:pt-[28px] lg:pb-[30px] lg:pr-[24px] lg:pl-[48px] flex flex-col justify-between gap-[9px] lg:gap-[38px] text-right">
              <div class="flex flex-col gap-[13.6px] lg:gap-[20px]">
                <p class="testi-quote text-[#262626] text-[13.7px] lg:text-[14px] leading-[1.5] font-messiri font-normal">{{ $quote }}</p>
                <!-- stars on the right, decorative quote mark on the left (desktop: pinned 16.6px from the card's left edge) -->
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-[3.9px] lg:gap-[2.66px]" aria-label="تقييم 5 من 5" role="img">
                    {!! str_repeat($star, 5) !!}
                  </div>
                  <span class="testi-mark select-none font-cairo font-black" aria-hidden="true">"</span>
                </div>
              </div>
              <div class="flex items-center gap-[8.8px] lg:gap-[12px]">
                <span class="shrink-0 rounded-full flex items-center justify-center text-white font-semibold w-[39px] h-[39px] lg:w-[32px] lg:h-[32px] text-[16.6px] lg:text-[14px] font-messiri lg:font-cairo leading-none" style="background-color: {{ $t['color'] }}" aria-hidden="true">{{ $initial }}</span>
                <h3 class="min-w-0 truncate text-[#262626] text-[13.7px] lg:text-[14px] leading-[1.5] font-medium lg:font-semibold font-messiri lg:font-cairo">{{ $name }}</h3>
              </div>
            </div>
          </article>
        @endforeach
      </div>

      <!-- Controls (Figma «Switch Button»): arrows on desktop only, dots everywhere -->
      <div class="flex items-center justify-center gap-[13.3px] mt-[14px] lg:mt-[28px]" dir="rtl">
        <!-- RTL: the right button moves on to the next reviews (blue at the start), the left one goes back (Figma) -->
        <button id="testi-next" type="button" aria-label="عرض آراء المتدربين التالية" class="testi-arrow hidden lg:flex">
          <svg viewBox="0 0 20 22" fill="none" aria-hidden="true"><path d="M7.999 16.0003L13.332 10.6674L7.999 5.33438" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div id="testi-dots" role="tablist" aria-label="مؤشرات التمرير بين آراء المتدربين" class="flex items-center gap-[3.9px] lg:gap-[5.3px] select-none" dir="rtl"></div>
        <button id="testi-prev" type="button" aria-label="عرض آراء المتدربين السابقة" class="testi-arrow hidden lg:flex">
          <svg viewBox="0 0 20 22" fill="none" aria-hidden="true"><path d="M12.001 16.0003L6.66797 10.6674L12.001 5.33438" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </div>
    </div>

  </div>
</section>

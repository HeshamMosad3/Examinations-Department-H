<!-- ==================== SECTION: اختبار عجلة الحياة (Figma 4248:13365 / 4248:15416) ==================== -->
    <section id="hero-section" aria-labelledby="hero-title" class="home-test relative flex flex-col items-center">

      <div class="home-test__head">
        <h2 id="hero-title" class="home-test__badge">{{ cms('home.hero.wheel_title', 'اختبار عجلة الحياة') }}</h2>
        <p class="home-test__sub">{{ cms('home.hero.wheel_subtitle', 'قيّم مدى توازنك بين جوانب حياتك المختلفة.') }}</p>
      </div>

      <!-- ==================== THE WHEEL OF LIFE (عجلة الحياة) ==================== -->
      @include('website.partials.life-wheel-influence-config')
      <div class="hero-wheel-wrap w-full max-w-[800px] mx-auto relative flex flex-col items-center justify-center -mt-[2px] md:-mt-[15px] mb-0 md:mb-[40px] px-0">

        <!-- Outer Radial Wheel Graphic (Figma: Mobile 319.08x332.58, Desktop 834.43x869.75) -->
        <div class="hero-wheel-box relative w-full min-w-[200px] sm:min-w-0 max-w-[min(460px,calc(100vw_-_16px),calc((100svh_-_415px)_*_0.96))] sm:max-w-[593px] mx-auto flex items-center justify-center overflow-visible aspect-[319.08/332.58] sm:aspect-[834.43/869.75]">
          <div id="wheel-wrap" class="w-full h-full relative z-10">
            <svg id="wheelSvg" viewBox="0 0 834.43 869.75" xmlns="http://www.w3.org/2000/svg" class="w-full h-full overflow-visible" style="overflow: visible;"></svg>
          </div>
        </div>

        @include('website.partials.life-wheel-admin-controls')
      </div>

      <!-- CTA Offer Card (#951:4239 Desktop / #951:4463 Mobile) -->
      <div class="hero-offer w-full max-w-[330px] sm:max-w-[510px] h-[63px] sm:h-[111px] bg-[#F5F8FC] border-[0.4px] sm:border-[1px] border-[#BAC7D6] rounded-[15px] sm:rounded-[18px] px-[14px] sm:px-[38px] lg:px-[43px] flex flex-row items-center justify-between shadow-sm mb-[16px] md:mb-[35px] overflow-visible select-none z-10 relative">

        <!-- Right Promotional Text & Alarm Clock (First child in RTL) -->
        <div class="flex items-center gap-[10px] sm:gap-[21px] min-w-0">
          <div class="flex items-center justify-center shrink-0 w-[35px] h-[35px] sm:w-[62px] sm:h-[62px]">
            <img src="{{ cms_image('home.hero.offer_icon', '/assets/website/images/icons/alarm-clock.svg') }}" alt="أيقونة ساعة منبه ترمز للعرض المحدود" loading="lazy" decoding="async" class="w-full h-full object-contain" />
          </div>
          <div class="flex flex-col items-start min-w-0 font-messiri">
            <span class="text-[23px] min-[390px]:text-[25px] sm:text-[32px] font-bold text-[#204A7A] block leading-tight sm:leading-none">{{ cms('home.hero.offer_title', 'مجاني') }}</span>
            <span class="text-[13px] min-[390px]:text-[14px] sm:text-[28px] font-normal text-[#204A7A] block leading-[1.5]">{{ cms('home.hero.offer_text', 'لفترة محدودة') }}</span>
          </div>
        </div>

        <!-- Left Gift Box Image / Vector (Last child in RTL) -->
        <div class="w-[82px] h-[76px] sm:w-[115px] sm:h-[107px] flex items-center justify-center shrink-0">
          <img src="{{ cms_image('home.hero.offer_image', '/assets/website/images/icons/wrapped-gift.svg') }}" alt="أيقونة صندوق هدية ترمز للاختبار المجاني" loading="lazy" decoding="async" class="w-full h-full object-contain drop-shadow-sm" />
        </div>

      </div>

      <!-- Action Buttons (#875:6123) — mobile: 330x40 hug, gap 10px -->
      <div class="hero-ctas flex flex-row items-stretch justify-center gap-[10px] sm:gap-[56px] mb-0 w-full max-w-[330px] sm:max-w-[510px] px-0">
        <!-- Start Evaluation Button (Figma: Outline Button/Default, 111x21 Hug body, 4px gap) -->
        <a 
          href="{{ route('life-wheel.assessment') }}" @guest data-auth-gate="life-wheel-assessment" @endguest
          class="group flex-1 h-[40px] sm:h-[56px] bg-brand-primary text-white rounded-[10px] sm:rounded-[12px] font-semibold text-[13.5px] sm:text-[17px] flex items-center justify-center gap-1 sm:gap-3 shadow-md hover:bg-[#102744] hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 border-2 border-brand-primary cursor-pointer whitespace-nowrap font-messiri focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
        >
          <span class="leading-none">{{ cms('home.hero.start_button', 'ابدأ التقييم الآن') }}</span>
          <i class="fa-solid fa-arrow-left text-xs sm:text-sm group-hover:-translate-x-1.5 transition-transform duration-200" aria-hidden="true"></i>
        </a>

        <!-- Explore Wheel Button -->
        <a href="{{ route('life-wheel.explore') }}" class="group flex-1 h-[40px] sm:h-[56px] border-2 border-brand-primary text-brand-primary rounded-[10px] sm:rounded-[12px] font-semibold text-[13.5px] sm:text-[17px] flex items-center justify-center hover:bg-brand-primary hover:text-white transition-all duration-200 shadow-sm hover:shadow-md cursor-pointer whitespace-nowrap font-messiri focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">
          <span class="leading-none">{{ cms('home.hero.explore_button', 'اكتشف عجلة الحياة') }}</span>
        </a>
      </div>

    </section>

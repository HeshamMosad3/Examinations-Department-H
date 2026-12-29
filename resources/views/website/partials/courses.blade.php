<!-- ==================== 6. SECTION: اكتشفت نفسك... طوّرها الآن (#943:4133 / #942:4132) ==================== -->
<section id="courses" aria-labelledby="courses-title" class="pt-[25px] md:pt-[64px] pb-[25px] md:pb-[64px] px-3 sm:px-6 md:px-12">
  <div class="w-full max-w-[1240px] mx-auto px-0">

    <div class="text-center mb-[24px] md:mb-[100px] w-full flex flex-col items-center">
      <!-- Title and Marks Block -->
      <div class="flex flex-row items-center justify-center gap-1.5 sm:gap-4 md:gap-[24px] mb-[14px] md:mb-[30px] w-full max-w-[361px] md:max-w-none mx-auto">
        
        <!-- Right Mark (Visual Right in RTL) -->
        <div class="flex items-center w-[36px] min-[370px]:w-[48px] min-[390px]:w-[56.56px] md:w-[109px] shrink" dir="ltr" aria-hidden="true">
          <!-- Diamond is closest to text (left side of this block) -->
          <div class="w-[5px] h-[5px] min-[370px]:w-[5.65px] min-[370px]:h-[5.65px] md:w-[6px] md:h-[6px] rotate-45 bg-[#204A7A] shrink-0 mx-1 md:mx-2"></div>
          <!-- Line fades to the right (away from text) -->
          <div class="flex-1 h-[1.5px] bg-gradient-to-r from-[#204A7A] to-transparent"></div>
        </div>
        
        <!-- Text -->
        <h2 id="courses-title" class="text-[16px] min-[370px]:text-[17.5px] min-[390px]:text-[18px] md:text-[29px] text-[#1D436E] md:text-brand-primary whitespace-nowrap shrink-0" style="font-family: 'El Messiri', sans-serif; font-weight: 600; line-height: 1.5;">{{ cms('home.courses.title', 'اكتشفت نفسك... طوّرها الآن') }}</h2>

        <!-- Left Mark (Visual Left in RTL) -->
        <div class="flex items-center w-[36px] min-[370px]:w-[48px] min-[390px]:w-[56.56px] md:w-[109px] shrink" dir="ltr" aria-hidden="true">
          <!-- Line fades to the left (away from text) -->
          <div class="flex-1 h-[1.5px] bg-gradient-to-l from-[#204A7A] to-transparent"></div>
          <!-- Diamond is closest to text (right side of this block) -->
          <div class="w-[5px] h-[5px] min-[370px]:w-[5.65px] min-[370px]:h-[5.65px] md:w-[6px] md:h-[6px] rotate-45 bg-[#204A7A] shrink-0 mx-1 md:mx-2"></div>
        </div>

      </div>

      <!-- Subtitle from Figma (Single line on mobile matching Figma) -->
      <p class="home-services-sub text-[12px] min-[360px]:text-[13px] min-[390px]:text-[14px] md:text-[19px] font-medium text-[#334155] text-center max-w-[361px] md:max-w-none mx-auto font-messiri whitespace-nowrap">
        <span class="md:hidden">{{ cms('home.courses.subtitle_mobile', 'اختر من خدماتنا المتنوعة لدعم رحلتك نحو التطوير والنمو') }}</span>
        <span class="hidden md:inline">{{ cms('home.courses.subtitle', 'اختر من بين خدماتنا المتنوعة، لتساعدك في رحلتك نحو التطوير والنمو') }}</span>
      </p>
    </div>

    <!-- Service cards: 4 in a row on desktop, stacked in a white panel on phones. Styles: .service-card in resources/landing/style.css -->
    @php
      $services = [
        [
          'tone' => 'blue',
          'url' => cms_url('home.courses.card_1_url', '/courses'),
          'title' => cms('home.courses.card_1_title', 'الدورات التدريبية'),
          'text' => cms('home.courses.card_1_text', 'نقدم مجموعة من الدورات بمحتوى احترافي مميز'),
          'icon' => ['0 0 17 17', '<path d="M8.50555 4.95834V14.8751"/><path d="M2.13354 12.7478C1.94567 12.7478 1.76551 12.6732 1.63267 12.5403C1.49983 12.4075 1.4252 12.2273 1.4252 12.0395V2.83108C1.4252 2.64322 1.49983 2.46305 1.63267 2.33021C1.76551 2.19738 1.94567 2.12275 2.13354 2.12275H5.6752C6.42665 2.12275 7.14732 2.42126 7.67867 2.95262C8.21003 3.48397 8.50854 4.20465 8.50854 4.9561C8.50854 4.20465 8.80705 3.48397 9.3384 2.95262C9.86976 2.42126 10.5904 2.12275 11.3419 2.12275H14.8835C15.0714 2.12275 15.2516 2.19738 15.3844 2.33021C15.5172 2.46305 15.5919 2.64322 15.5919 2.83108V12.0395C15.5919 12.2273 15.5172 12.4075 15.3844 12.5403C15.2516 12.6732 15.0714 12.7478 14.8835 12.7478H10.6335C10.07 12.7478 9.52945 12.9717 9.13094 13.3702C8.73242 13.7687 8.50854 14.3092 8.50854 14.8728C8.50854 14.3092 8.28465 13.7687 7.88614 13.3702C7.48762 12.9717 6.94712 12.7478 6.38354 12.7478H2.13354Z"/>'],
        ],
        [
          'tone' => 'rose',
          'url' => cms_url('home.courses.card_2_url', '#certifications'),
          'title' => cms('home.courses.card_2_title', 'الشهادات الاحترافية'),
          'text' => cms('home.courses.card_2_text', 'جرب اختبارات تجريبية موثوقة لاجتياز أشهر الشهادات الاحترافية'),
          'icon' => ['0 0 17 17', '<path d="M10.9591 9.13078L12.0322 15.1701C12.0442 15.2412 12.0343 15.3143 12.0036 15.3796C11.973 15.4448 11.9231 15.4992 11.8608 15.5354C11.7984 15.5716 11.7264 15.5879 11.6546 15.5821C11.5827 15.5763 11.5143 15.5487 11.4585 15.503L8.92265 13.5997C8.80023 13.5082 8.65152 13.4588 8.49871 13.4588C8.3459 13.4588 8.19719 13.5082 8.07477 13.5997L5.53469 15.5023C5.47896 15.5479 5.41063 15.5755 5.33883 15.5813C5.26703 15.5871 5.19516 15.5709 5.13282 15.5348C5.07048 15.4987 5.02063 15.4444 4.98992 15.3793C4.95921 15.3141 4.9491 15.2411 4.96094 15.1701L6.03335 9.13078"/><path d="M12.7551 5.66782C12.7551 8.01505 10.8523 9.91785 8.50512 9.91785C6.15791 9.91785 4.25512 8.01505 4.25512 5.66782C4.25512 3.3206 6.15791 1.4178 8.50512 1.4178C10.8523 1.4178 12.7551 3.3206 12.7551 5.66782Z"/>'],
        ],
        [
          'tone' => 'purple',
          'url' => cms_url('home.courses.card_3_url', '#assessments'),
          'title' => cms('home.courses.card_3_title', 'الاختبارات المهنية والشخصية'),
          'text' => cms('home.courses.card_3_text', 'اكتشف قدراتك وميولك من خلال مقاييس علمية موثوقة'),
          'icon' => ['0 0 30 19', '<path d="M23.3631 9.08959C23.3631 13.2736 20.096 16.6654 16.0658 16.6654C12.0356 16.6654 8.7685 13.2736 8.7685 9.08959C8.7685 4.90559 12.0356 1.51379 16.0658 1.51379C20.096 1.51379 23.3631 4.90559 23.3631 9.08959Z"/><path d="M20.4364 9.09077C20.4364 11.6012 18.4761 13.6363 16.058 13.6363C13.6399 13.6363 11.6796 11.6012 11.6796 9.09077C11.6796 6.58037 13.6399 4.54528 16.058 4.54528C18.4761 4.54528 20.4364 6.58037 20.4364 9.09077Z"/><path d="M17.5288 9.09782C17.5288 9.93462 16.8754 10.613 16.0694 10.613C15.2633 10.613 14.6099 9.93462 14.6099 9.09782C14.6099 8.26102 15.2633 7.58266 16.0694 7.58266C16.8754 7.58266 17.5288 8.26102 17.5288 9.09782Z"/>'],
        ],
        [
          'tone' => 'gold',
          'url' => cms_url('home.courses.card_4_url', '/training-initiative'),
          'title' => cms('home.courses.card_4_title', 'المبادرات المجتمعية'),
          'text' => cms('home.courses.card_4_text', 'مبادرات للجهات الحكومية والخاصة'),
          'icon' => ['0 0 20 20', '<path d="M13.7501 16.668V14.1555C13.7501 13.638 13.5151 13.1388 13.0701 12.8755C11.7976 12.123 10.1417 11.668 8.33341 11.668C6.52508 11.668 4.86925 12.123 3.59675 12.8763C3.15175 13.1396 2.91675 13.638 2.91675 14.1555V16.668"/><path d="M11.2501 6.25065C11.2501 7.86148 9.94425 9.16732 8.33341 9.16732C6.72258 9.16732 5.41675 7.86148 5.41675 6.25065C5.41675 4.63982 6.72258 3.33398 8.33341 3.33398C9.94425 3.33398 11.2501 4.63982 11.2501 6.25065Z"/><path d="M17.0833 16.6688V14.1563C17.0833 13.6388 16.8483 13.1396 16.4033 12.8763C15.9575 12.6147 15.4875 12.3965 15 12.2246"/><path d="M12.5 3.45508C13.1016 3.63511 13.6291 4.00438 14.0041 4.50806C14.3791 5.01174 14.5817 5.62295 14.5817 6.25091C14.5817 6.87887 14.3791 7.49008 14.0041 7.99376C13.6291 8.49744 13.1016 8.86672 12.5 9.04674"/>'],
        ],
      ];
    @endphp
    <div class="home-services">
      @foreach ($services as $service)
        <a href="{{ $service['url'] }}" class="service-card service-card--{{ $service['tone'] }}">
          <span class="service-card__icon" aria-hidden="true">
            <svg viewBox="{{ $service['icon'][0] }}" preserveAspectRatio="none" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">{!! $service['icon'][1] !!}</svg>
          </span>
          <div class="service-card__body">
            <h3 class="service-card__title">{{ $service['title'] }}</h3>
            <p class="service-card__text">{{ $service['text'] }}</p>
            <span class="service-card__more">
              {{ cms('home.courses.more', 'اعرف المزيد') }}
              <svg viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.79167 4.33398L1.625 6.50065L3.79167 8.66732"/><path d="M11.375 6.5H1.625"/></svg>
            </span>
          </div>
        </a>
      @endforeach
    </div>

  </div>
</section>

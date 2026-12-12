{{-- Home banner + heading band (Figma 4248:13246 / 13263 desktop, 4248:15290 / 15307 phone). Sizes in style.css (.home-banner / .home-band). --}}
@php $heroDir = '/assets/website/images/home-hero'; @endphp
<section class="home-banner" aria-labelledby="home-banner-title">
  <img src="{{ $heroDir }}/ribbon-d.svg" alt="" aria-hidden="true" class="home-banner__ribbon home-banner__ribbon--d" />
  <img src="{{ $heroDir }}/ribbon-m.svg" alt="" aria-hidden="true" class="home-banner__ribbon home-banner__ribbon--m" />
  <picture aria-hidden="true">
    <source media="(min-width: 1024px)" srcset="{{ $heroDir }}/bg-d.svg">
    <img src="{{ $heroDir }}/bg-m.svg" alt="" class="home-banner__bg" />
  </picture>

  <div class="home-banner__stage">
    <span class="home-banner__block home-banner__block--low" aria-hidden="true"></span>
    <span class="home-banner__block home-banner__block--high" aria-hidden="true"></span>
    <span class="home-banner__backing" aria-hidden="true"></span>
    <div class="home-banner__photo">
      <picture>
        <source media="(min-width: 1024px)" srcset="{{ cms_image('home.banner.photo_desktop', '/assets/website/images/home-hero/hero-photo.jpg') }}">
        <img src="{{ cms_image('home.banner.photo', '/assets/website/images/home-hero/team.jpg') }}" alt="{{ cms('home.banner.photo_alt', 'فريق مركز دار الرؤى للتدريب') }}" fetchpriority="high" decoding="async" />
      </picture>
    </div>

    <img src="{{ $heroDir }}/cap-d.svg" alt="" aria-hidden="true" class="home-banner__cap" />
    <h1 id="home-banner-title" class="home-banner__title">
      <span>{{ cms('home.banner.title_1', 'مركز دار الرؤى') }}</span>
      <span>{{ cms('home.banner.title_2', 'للتدريب') }}</span>
    </h1>
    <span class="home-banner__line" aria-hidden="true"></span>
  </div>
</section>

<div class="home-band">
  <picture aria-hidden="true">
    <source media="(min-width: 1024px)" srcset="{{ $heroDir }}/wave-d.svg">
    <img src="{{ $heroDir }}/wave-m.svg" alt="" class="home-band__wave" />
  </picture>
  <p class="home-band__kicker">
    <img src="{{ $heroDir }}/dash-right.svg" alt="" aria-hidden="true" class="home-band__dash" />
    <span>{{ cms('home.banner.kicker', 'اختبار أنماط الإدراك مجاناً لفترة محدودة') }}</span>
    <img src="{{ $heroDir }}/dash-left.svg" alt="" aria-hidden="true" class="home-band__dash home-band__dash--start" />
  </p>
  <p class="home-band__headline">{{ cms('home.banner.headline', 'اختبار سريع يكشف لك نمط شخصيتك') }}</p>
</div>

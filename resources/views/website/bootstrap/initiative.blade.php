@extends('website.bootstrap.layouts.app', ['active' => null])

@section('title', cms('initiative.seo.title', 'مبادرة التدريب للجميع | دار الرؤى للتدريب'))
@section('description', cms('initiative.seo.description', 'تدريب مجاني لمنسوبي الجهات الحكومية والخاصة طوال العام: اختاروا الدورات المناسبة ورشّحوا منسوبيكم من مكان واحد.'))

@push('vite')
  {{ (clone app(\Illuminate\Foundation\Vite::class))->useHotFile(public_path('landing.hot'))->useBuildDirectory('assets/website/build')->withEntryPoints(['resources/landing/bootstrap/initiative.js']) }}
@endpush

@php
    // Figma: 4422:17040 (desktop) / 4422:16125 (phone)
    $ii = '/assets/website/icons/initiative'; // icons exported straight from Figma
    $im = '/assets/website/images/initiative';
    $di = '/assets/website/icons/course-details/dialog';

    $features = [
        ['gift', cms('initiative.features.item_1_title', 'حضور مجاني'), cms('initiative.features.item_1_text', 'استفيدوا من حضور جميع أيام الدورة مجانًا بعد التسجيل المبدئي. ويمكنكم استكمال التسجيل النهائي وسداد رسوم الدورة البالغة **99 ريالًا، غير شاملة ضريبة القيمة المضافة**، للحصول على الشهادة.')],
        ['calendar-check', cms('initiative.features.item_2_title', 'تطوير مستمر طوال العام'), cms('initiative.features.item_2_text', 'دورات تدريبية متنوعة طوال العام، تتيح لكم اختيار ما يناسب احتياجات منسوبيكم وطبيعة أعمالهم.')],
        ['group', cms('initiative.features.item_3_title', 'ترشيح جماعي بسهولة'), cms('initiative.features.item_3_text', 'أرفقوا جدول Excel لإدراج المرشحين تلقائيًا، أو أضيفوهم مباشرة في النموذج.')],
        ['report', cms('initiative.features.item_4_title', 'تقارير فورية ومحدثة'), cms('initiative.features.item_4_text', 'تابعوا الحضور والغياب ومؤشرات مشاركة منسوبيكم لكل دورة وعبر جميع الدورات من زر «تقارير جهتي».')],
    ];
    // a new line in the text is a line break on desktop only
    $options = [
        ['medal', cms('initiative.options.item_1_title', 'شهادات محلية ودولية'), cms('initiative.options.item_1_text', 'شهادة محلية أو شهادة OTA دولية للبرامج المتاحة، وفق متطلبات الإصدار.
اختيارية برسوم معلنة لكل برنامج.')],
        ['award', cms('initiative.options.item_2_title', 'شهادات احترافية'), cms('initiative.options.item_2_text', 'استكشف برامج التأهيل وخيارات التسجيل في الاختبارات الدولية المتاحة من خلال المركز.
وفق متطلبات ورسوم كل شهادة واختبار.')],
        ['clipboard-check', cms('initiative.options.item_3_title', 'اختبارات تجريبية مجانية'), cms('initiative.options.item_3_text', 'اختبر جاهزيتك وتعرّف على جوانب التطوير استعدادًا لاختبارات الشهادات الاحترافية.
للتدريب والاستعداد. ليست اختبار اعتماد ولا تمنح شهادة.')],
        ['psychology', cms('initiative.options.item_4_title', 'المقاييس الشخصية والمهنية'), cms('initiative.options.item_4_text', 'اكتشف ميولك وسماتك الشخصية والمهنية، وتعرّف على نقاط قوتك وفرص تطويرك،
نتائجك خاصة بك.')],
    ];
    $faqs = [
        [cms('initiative.faq.item_1_question', 'ما الذي تشملُه المبادرة؟'), cms('initiative.faq.item_1_answer', 'تتيح المبادرة حضور جميع أيام الدورة مجانًا بعد التسجيل المبدئي، مع إمكانية استكمال التسجيل النهائي وسداد رسوم الدورة البالغة **99 ريالًا (غير شاملة ضريبة
القيمة المضافة)**، لإثبات الحضور والحصول على الشهادة المحلية بعد استيفاء متطلبات الحضور.

كما تتوفر **شهادة دولية من أكاديمية أكسفورد للتدريب ببريطانيا (OTA)** برسوم إضافية قدرها **99 ريالًا (غير شاملة ضريبة القيمة المضافة)**، ويُشترط للحصول
عليها الحصول على الشهادة المحلية أولًا.

ويمكن للجهة متابعة مشاركة منسوبيها من خلال تقارير تفاعلية لكل دورة، بالإضافة إلى تقارير مجمّعة تشمل جميع الدورات.'), null],
        [cms('initiative.faq.item_2_question', 'هل يمكن طلب دورة خاصة لجهتنا؟'), cms('initiative.faq.item_2_answer', 'نعم، يمكن تنفيذ برنامج حصري حضوريًا أو عن بُعد بموعد يناسب الجهة، ويُقدّم له عرض مستقل.'), cms('initiative.faq.item_2_button', 'اطلب عرض سعر لجهتك')],
    ];
    // [image, name, desktop left/top/width in the 187.2 circle, phone width in the 78.7 circle] in %
    $entities = [
        ['water-authority', 'الهيئة السعودية للمياه', 5.6, 13.4, 83.9, 66.1],
        ['riyadh-third-cluster', 'تجمع الرياض الصحي الثالث', 8.9, 16.6, 80.7, 52.1],
        ['islamic-affairs', 'وزارة الشؤون الإسلامية والدعوة والإرشاد', 3.7, 31, 86.5, 67.3],
    ];
    // **text** → bold (everything else is escaped)
    $rich = fn (string $text) => preg_replace('/\*\*(.+?)\*\*/us', '<strong>$1</strong>', e($text));
@endphp

@section('content')
<div class="ini-page">

  {{-- ==================== HERO ==================== --}}
  <section class="ini-hero" aria-labelledby="ini-title">
    {{-- Breadcrumb (desktop only, as in Figma 4447:16380) --}}
    <x-site.crumbs class="ini-crumbs d-none d-lg-block" :items="[[cms('initiative.hero.breadcrumb_home', 'الرئيسية'), route('home')], [cms('initiative.hero.breadcrumb_current', 'مبادرة التدريب للجميع')]]" />
    <div class="ini-hero-in">
      <span class="ini-badge"><i aria-hidden="true"></i>{{ cms('initiative.hero.badge', 'مسار الجهات الحكومية والخاصة') }}</span>
      <h1 id="ini-title">{{ cms('initiative.hero.title', 'مبادرة التدريب للجميع') }}</h1>
      <p class="ini-hero-sub">{{ cms('initiative.hero.subtitle', 'تدريب مجاني لمنسوبي جهتكم طوال العام') }}</p>
      <p class="ini-hero-text">{{ cms('initiative.hero.text', 'ندعوكم لاختيار الدورات التي تناسب احتياجات جهتكم، وترشيح منسوبيكم، ومتابعة حضورهم عبر تقارير تفاعلية تعرض تفاصيل كل دورة وملخصًا لجميع الدورات.') }}</p>
      <div class="ini-hero-btns">
        @auth('coordinator')
          <a href="{{ route('coordinator.dashboard') }}" class="ini-btn ini-btn--fill"><span>{{ cms('initiative.hero.dashboard_button', 'لوحة المنسق') }}</span><img src="/assets/website/icons/courses/arrow-left.svg" alt="" aria-hidden="true" /></a>
          <form method="POST" action="{{ route('coordinator.logout') }}">@csrf<button type="submit" class="ini-btn ini-btn--line"><span>{{ cms('initiative.hero.logout_button', 'تسجيل الخروج') }}</span></button></form>
        @else
        <a href="{{ cms_url('initiative.hero.login_url', '/coordinator/login') }}" class="ini-btn ini-btn--fill"><span>{{ cms('initiative.hero.login_button', 'دخول المنسق') }}</span><img src="/assets/website/icons/courses/arrow-left.svg" alt="" aria-hidden="true" /></a>
        @endauth
        <a href="#nomination" class="ini-btn ini-btn--line"><img src="{{ $ii }}/users.svg" alt="" aria-hidden="true" /><span>{{ cms('initiative.hero.register_button', 'سجل جهتك') }}</span></a>
      </div>
      <p class="ini-hero-note">{!! $rich(cms('initiative.hero.note', '**يشمل الحضور المجاني بعد التسجيل المبدئي جميع أيام الدورة.** ولإثبات الحضور والحصول على الشهادة، يلزم استكمال التسجيل النهائي وسداد رسوم الدورة البالغة 99 ريالًا، غير شاملة ضريبة القيمة المضافة، مع استيفاء متطلبات الحضور.')) !!}</p>
    </div>
  </section>

  {{-- ==================== FEATURES ==================== --}}
  <section class="ini-wrap ini-features" aria-labelledby="ini-features-t">
    <header class="ini-head">
      <h2 id="ini-features-t">{{ cms('initiative.features.title', 'مميزات المبادرة') }}</h2>
      <p>{{ cms('initiative.features.subtitle', 'فرص تدريب مستمرة، وترشيح ومتابعة من مكان واحد.') }}</p>
    </header>
    <div class="ini-features-grid">
      @foreach ($features as [$icon, $title, $text])
        <article class="ini-feature">
          <span class="ini-feature-ico"><img src="{{ $ii }}/{{ $icon }}.svg" alt="" aria-hidden="true" /></span>
          <h3>{{ $title }}</h3>
          <p>{!! $rich($text) !!}</p>
        </article>
      @endforeach
    </div>
  </section>

  {{-- ==================== LATEST COURSES ==================== --}}
  <section class="ini-wrap ini-courses" aria-labelledby="ini-courses-t">
    <header class="ini-head">
      <h2 id="ini-courses-t">{{ cms('initiative.courses.title', 'أحدث الدورات التدريبية') }}</h2>
      <p>{{ cms('initiative.courses.subtitle', 'تعرف على نماذج من البرامج التدريبية المتاحة للجهات') }}</p>
    </header>
    <div class="row courses-grid justify-content-center">
      @foreach ($featured as $c)
        <div class="col-12 col-md-6 col-xl-4 course-col">
          @include('website.bootstrap.partials.course-card')
        </div>
      @endforeach
    </div>
    <a href="{{ route('courses.index') }}" class="ini-more"><span>{{ cms('initiative.courses.more', 'عرض المزيد') }}</span><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 12H6m5-5-5 5 5 5" /></svg></a>
  </section>

  {{-- ==================== OPTIONS ==================== --}}
  <section class="ini-options" aria-labelledby="ini-options-t">
    <div class="ini-wrap">
      <header class="ini-head">
        <h2 id="ini-options-t">{{ cms('initiative.options.title', 'خيارات تدعم تطورك الشخصي والمهني') }}</h2>
        <p>{{ cms('initiative.options.subtitle', 'اكتشف ذاتك، وطوّر مهاراتك، وارتقِ بمسارك') }}</p>
      </header>
      <div class="ini-options-row">
        <ul class="ini-options-list">
          @foreach ($options as [$icon, $title, $text])
            <li>
              <span class="ini-option-ico"><img src="{{ $ii }}/{{ $icon }}.svg" alt="" aria-hidden="true" /></span>
              <div><h3>{{ $title }}</h3><p>{!! nl2br(e($text)) !!}</p></div>
            </li>
          @endforeach
        </ul>
        <img src="{{ cms_image('initiative.options.image', '/assets/website/images/initiative/training.webp') }}" alt="مدرب يشرح لمتدربين في قاعة تدريب" width="458" height="521" class="ini-options-img" loading="lazy" decoding="async" />
      </div>
    </div>
  </section>

  {{-- ==================== GROUP NOMINATION FORM ==================== --}}
  <section class="ini-wrap ini-nomination" id="nomination" aria-labelledby="ini-form-t">
    <header class="ini-head">
      <h2 id="ini-form-t">{{ cms('initiative.form.title', 'نموذج الترشيح الجماعي') }}</h2>
      <p>{{ cms('initiative.form.subtitle', 'سجّل بيانات جهتك وابدأ ترشيح منسوبيك بسهولة') }}</p>
    </header>

    <form id="ini-form" class="ini-form" action="{{ route('initiative.nominations.store') }}" method="post" enctype="multipart/form-data" novalidate>
      @csrf
      <div class="ini-form-bar">
        <strong><img src="{{ $ii }}/clipboard-list.svg" alt="" aria-hidden="true" />نموذج الترشيح الجماعي</strong>
        <span>بيانات الجهة ← البرنامج ← الموظفون</span>
      </div>

      <div class="ini-form-body">
        <h3 class="ini-step"><i>١</i>بيانات الجهة ومنسق التدريب</h3>
        <div class="ini-fields ini-fields--4">
          <x-initiative.field name="entity_name" label="اسم الجهة الحكومية / الخاصة" placeholder="أدخل اسم الجهة" autocomplete="organization" />
          <x-initiative.field name="coordinator_name" label="اسم منسق التدريب" placeholder="أدخل اسم المنسق" autocomplete="name" />
          <x-initiative.field name="email" type="email" label="البريد الإلكتروني" placeholder="user@gmail.com" autocomplete="email" />
          <x-initiative.field name="phone" type="tel" label="رقم الجوال" placeholder="5XXXXXXXX" autocomplete="tel-national" />
        </div>

        <div class="ini-field ini-field--logo" data-field="logo">
          <label for="ini-logo">شعار الجهة<img src="{{ $di }}/asterisk.svg" alt="" aria-hidden="true" /></label>
          <label class="ini-drop" data-drop>
            <img src="{{ $ii }}/image-up.svg" alt="" class="ini-drop-ico" aria-hidden="true" data-drop-icon />
            <span data-drop-text data-empty="اسحب الشعار هنا أو اختر ملفاً من جهازك">اسحب الشعار هنا أو اختر ملفاً من جهازك</span>
            <input type="file" id="ini-logo" name="logo" accept="image/png,image/jpeg,image/webp" required />
          </label>
          <p class="ini-error" id="ini-err-logo" hidden></p>
        </div>

        <h3 class="ini-step ini-step--2"><i>٢</i>الدورات التدريبية</h3>
        <div class="ini-fields ini-fields--2">
          <div class="ini-field ini-field--course" data-field="course">
            <label for="ini-course">اختر الدورة<img src="{{ $di }}/asterisk.svg" alt="" aria-hidden="true" /></label>
            <select id="ini-course" name="course" class="ini-input ini-select" required>
              <option value="" selected disabled hidden>اختر الدورة التدريبية</option>
              @foreach ($courses as $slug => $c)<option value="{{ $slug }}" data-date="{{ $c['date'] }}">{{ $c['title'] }}</option>@endforeach
            </select>
            <p class="ini-error" id="ini-err-course" hidden></p>
          </div>
          <div class="ini-field">
            <label for="ini-course-date">موعد الدورة</label>
            <input type="text" id="ini-course-date" class="ini-input ini-date" placeholder="يظهر تلقائياً بعد اختيار الدورة" readonly tabindex="-1" />
          </div>
        </div>

        <h3 class="ini-step ini-step--3" id="ini-method-t"><i>٣</i>كيف تود إضافة المرشحين؟</h3>
        <div data-field="entry_method">
          <div class="ini-methods" role="radiogroup" aria-labelledby="ini-method-t">
            <label class="ini-method"><input type="radio" name="entry_method" value="file" required /><span><strong>إرفاق ملف</strong><small>ارفع ملف Excel لإضافة الموظفين دفعة واحدة</small></span></label>
            <label class="ini-method"><input type="radio" name="entry_method" value="manual" required /><span><strong>إدخال يدوي</strong><small>أضف موظفًا أو أكثر مباشرة</small></span></label>
          </div>
          <p class="ini-error" id="ini-err-entry_method" hidden></p>
        </div>

        {{-- Excel file --}}
        <div class="ini-panel" data-panel="file" data-field="nominees_file" hidden>
          <div class="ini-excel" data-drop>
            <div class="ini-excel-text">
              <h4>إضافة المرشحين عبر ملف Excel</h4>
              <p>يوفّر مركز التدريب نموذج Excel جاهزًا. حمّله، وأضف أسماء الموظفين وبياناتهم، ثم ارفع الملف بعد استكماله.</p>
              <p class="ini-excel-file" data-drop-text data-empty="" hidden></p>
            </div>
            <div class="ini-excel-btns">
              <a href="/assets/website/files/nominees-template.xlsx?v=2" download="نموذج المرشحين.xlsx" class="ini-btn ini-btn--fill"><img src="{{ $ii }}/download.svg" alt="" aria-hidden="true" /><span>تنزيل النموذج</span></a>
              <label class="ini-btn ini-btn--line"><img src="{{ $ii }}/cloud-upload.svg" alt="" aria-hidden="true" /><span>رفع الملف</span><input type="file" name="nominees_file" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" /></label>
            </div>
          </div>
          <div class="ini-error" id="ini-err-nominees_file" hidden></div>
        </div>

        {{-- Typed in the page: a wide table that scrolls sideways on desktop, one card per employee on phones --}}
        <div class="ini-panel" data-panel="manual" data-field="nominees" hidden>
          <div class="ini-people" id="ini-people"></div>
          <button type="button" class="ini-add ini-add--table" data-add><img src="{{ $ii }}/add.svg" alt="" aria-hidden="true" />إضافة موظف</button>
          <p class="ini-error" id="ini-err-nominees" hidden></p>
        </div>

        <div data-field="confirm">
          <label class="ini-confirm"><input type="checkbox" name="confirm" value="1" required /><span>أؤكد صحة البيانات وأن ترشيح الموظفين ومشاركتهم بانتظام بموافقتهم أو وفق صلاحيات الجهة.</span></label>
          <p class="ini-error" id="ini-err-confirm" hidden></p>
        </div>

        <p class="ini-error ini-error--form" id="ini-form-error" role="alert" hidden></p>
        <button type="submit" class="ini-btn ini-btn--fill ini-submit"><span>إرسال الترشيح</span><img src="/assets/website/icons/courses/arrow-left.svg" alt="" aria-hidden="true" /></button>
      </div>
    </form>

    <template id="ini-person">
      <div class="ini-person" role="group">
        <div class="ini-person-no">الموظف: <b data-no>1</b></div>
        <x-initiative.field name="first_name" nominee label="الاسم الأول (بالعربي)" placeholder="أدخل الاسم الأول" />
        <x-initiative.field name="father_name" nominee label="اسم الأب (بالعربي)" placeholder="أدخل اسم الأب" />
        <x-initiative.field name="grandfather_name" nominee label="اسم الجد (بالعربي)" placeholder="أدخل اسم الجد" />
        <x-initiative.field name="last_name" nominee label="الاسم الأخير (بالعربي)" placeholder="أدخل الاسم الأخير" />
        <x-initiative.field name="national_id" nominee type="digits" label="رقم الهوية" placeholder="أدخل رقم الهوية" />
        <x-initiative.field name="nationality" nominee type="select" label="الجنسية" placeholder="أدخل الجنسية" :options="array_keys($nationalities)" :flags="$nationalities" />
        <x-initiative.field name="email" nominee type="email" label="البريد الإلكتروني" placeholder="user@gmail.com" />
        <x-initiative.field name="phone" nominee type="tel" label="رقم الجوال" placeholder="5XXXXXXXX" />
        <div class="ini-person-actions">
          <button type="button" class="ini-add ini-add--card" data-add><img src="{{ $ii }}/add.svg" alt="" aria-hidden="true" />إضافة موظف</button>
          <button type="button" class="ini-remove" data-remove>حذف</button>
        </div>
      </div>
    </template>
  </section>

  {{-- ==================== FAQ ==================== --}}
  <section class="ini-wrap ini-faq" aria-labelledby="ini-faq-t">
    <header class="ini-head">
      <h2 id="ini-faq-t">{{ cms('initiative.faq.title', 'الأسئلة الشائعة') }}</h2>
      <p>{{ cms('initiative.faq.subtitle', 'إجابات لأهم استفساراتك حول المبادرة') }}</p>
    </header>
    <div class="ini-faq-list">
      @foreach ($faqs as [$question, $answer, $button])
        <div class="ini-faq-item">
          <h3><button type="button" class="ini-faq-q" aria-expanded="false" aria-controls="ini-faq-{{ $loop->index }}"><span>{{ $question }}</span><i aria-hidden="true"><img src="{{ $ii }}/plus.svg" alt="" /><img src="{{ $ii }}/minus.svg" alt="" /></i></button></h3>
          <div class="ini-faq-body" id="ini-faq-{{ $loop->index }}"><div class="ini-faq-inner"><div class="ini-faq-answer">
            @foreach (preg_split('/\R\s*\R/u', trim($answer)) as $paragraph)<p>{!! nl2br($rich($paragraph)) !!}</p>@endforeach
            @if ($button)<button type="button" class="ini-faq-btn" data-bs-toggle="modal" data-bs-target="#cd-corp-modal">{{ $button }} ←</button>@endif
          </div></div></div>
        </div>
      @endforeach
    </div>
  </section>

  {{-- ==================== ENTITIES ==================== --}}
  <section class="ini-wrap ini-entities" aria-labelledby="ini-entities-t">
    <header class="ini-head">
      <h2 id="ini-entities-t">{{ cms('initiative.entities.title', 'جهات انضمت إلى المبادرة') }}</h2>
      <p>{{ cms('initiative.entities.subtitle', 'نعتز بمشاركة الجهات في تطوير مهارات منسوبيها') }}</p>
    </header>
    <ul class="ini-entities-row">
      @foreach ($entities as [$file, $name, $x, $y, $w, $wm])
        <li><img src="{{ $im }}/{{ $file }}.webp" alt="{{ $name }}" style="--x:{{ $x }}%;--y:{{ $y }}%;--w:{{ $w }}%;--wm:{{ $wm }}%" loading="lazy" decoding="async" /></li>
      @endforeach
    </ul>
  </section>
</div>

{{-- quote dialog + success dialog --}}
@include('website.bootstrap.partials.course-corp-modal')
@endsection

{{-- One course card ($c from resources/data/courses.php). Used by the courses page and the training initiative page; styles in bootstrap/courses.css --}}
@php
    $img = '/assets/website/images/courses';
    $ico = '/assets/website/icons/courses';
@endphp
<article class="course-card">
  @php($coverFile = 'assets/website/images/courses/covers/'.($c['slug'] ?? '').'.webp')
  @if (! empty($c['slug']) && is_file(public_path($coverFile)))
  @php($coverV = filemtime(public_path($coverFile))) {{-- new URL when the image changes, so browsers drop the old one --}}
  {{-- Figma cover: photo + title + details flattened into one image (Figma 4165:18294–18311), so "Save image as" keeps the details --}}
  <div class="course-cover course-cover--img">
    <a href="{{ route('courses.show', $c['slug']) }}" class="course-cover-link" tabindex="-1" aria-hidden="true"><img src="/{{ $coverFile }}?v={{ $coverV }}" srcset="/{{ str_replace('.webp', '-2x.webp', $coverFile) }}?v={{ $coverV }} 796w, /{{ $coverFile }}?v={{ $coverV }} 1194w" sizes="(min-width: 1200px) 400px, (min-width: 768px) 50vw, 100vw"
      width="1194" height="1077" class="course-cover-flat" loading="lazy" decoding="async"
      alt="{{ $c['title'] }} – دار الرؤى للتدريب، {{ $c['status'] ?? 'أونلاين | حضوري' }}. الساعات التدريبية: {{ $c['hours'] }}، المدة الكلية: {{ $c['days'] }}، مجانية (التسجيل المبدئي والمادة العلمية)، معتمدة برقم اعتماد {{ $c['accr'] }}" /></a>
    {{-- live status pill over the image (the image has none); a course can set 'status' in resources/data/courses.php --}}
    <span class="status-pill"><i aria-hidden="true"></i>{{ $c['status'] ?? 'أونلاين | حضوري' }}</span>
  </div>
  @else
  <div class="course-cover">
    @php($p = $c['pos'] ?? null)
    <img src="{{ $img }}/{{ $c['img'] }}" alt="" class="course-cover-img{{ $p ? ' has-pos' : '' }}" loading="lazy"
      @if ($p) style="--mw:{{ $p['m'][0] }}%;--mh:{{ $p['m'][1] }}%;--mx:{{ $p['m'][2] }}%;--my:{{ $p['m'][3] }}%;--dw:{{ $p['d'][0] }}%;--dh:{{ $p['d'][1] }}%;--dx:{{ $p['d'][2] }}%;--dy:{{ $p['d'][3] }}%" @endif />
    <span class="course-cover-shade" aria-hidden="true"></span>

    <div class="course-cover-inner">
      <div class="cover-top">
        <span class="brand-pill">
          <span class="brand-pill-logo"><img src="/assets/website/images/logo.png" alt="" /></span>
          <span class="brand-pill-text"><b>دار الرؤى</b><small>DAR AL-RUAA</small></span>
        </span>
        <span class="status-pill"><i aria-hidden="true"></i>{{ $c['status'] ?? 'أونلاين | حضوري' }}</span>
      </div>

      <div class="cover-title-block">
        <h3 class="cover-title {{ count($c['cover']) > 1 ? 'cover-title--2' : '' }}">
          @foreach ($c['cover'] as $line)<span>{{ $line }}</span>@endforeach
        </h3>
        <span class="cover-title-bar" aria-hidden="true"></span>
      </div>

      <div class="cover-details">
        <div class="info-box">
          <div class="info-row">
            <div><small>الساعات التدريبية</small><strong>{{ $c['hours'] }}</strong></div>
            <span class="info-ico"><img src="{{ $ico }}/clock.svg" alt="" aria-hidden="true" /></span>
          </div>
          <hr />
          <div class="info-row">
            <div><small>المدة الكلية</small><strong>{{ $c['days'] }}</strong></div>
            <span class="info-ico"><img src="{{ $ico }}/calendar-check.svg" alt="" aria-hidden="true" /></span>
          </div>
        </div>

        <div class="trust-box">
          <div class="trust-row">
            <span class="trust-ico trust-ico--green"><img src="{{ $ico }}/gift.svg" alt="" aria-hidden="true" /></span>
            <div><strong>مجـانـيــة</strong><small>التسجيل المبدئي والمادة العلمية</small></div>
          </div>
          <div class="trust-row trust-row--accr">
            <span class="trust-ico trust-ico--gold"><img src="{{ $ico }}/accredited-check.svg" alt="" aria-hidden="true" /></span>
            <div><strong>مـعـتـمـدة</strong><small>رقم الاعتماد : {{ $c['accr'] }}</small></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  @endif

  <div class="course-body">
    <span class="course-tag">الدورات التطويرية</span>
    <h3 class="course-title">@if (! empty($c['slug']))<a href="{{ route('courses.show', $c['slug']) }}">{{ $c['title'] }}</a>@else{{ $c['title'] }}@endif</h3>
    <p class="course-desc">{!! nl2br(e($c['desc'])) !!}</p>

    <?php
        // "25–30 نوفمبر 2026" → "25 - 30 نوفمبر" + "2026"; "09:00 - 4:00" → "09:00 - 04:00" + "مساءً"
        preg_match('/^(\d+)\s*[–-]\s*(\d+)\s+(\S+)\s+(\d{4})$/u', trim($c['date']), $dm);
        $dRange = isset($dm[1]) ? $dm[1].' - '.$dm[2].' '.$dm[3] : $c['date'];
        $dYear = $dm[4] ?? '';
        $tRange = preg_replace('/(?<!\d)(\d):(\d\d)/', '0${1}:$2', $c['time']);
    ?>
    <div class="course-minis">
      <div class="course-mini course-mini--date"><span class="mini-ico"><img src="{{ $ico }}/mini-calendar.svg" alt="" aria-hidden="true" /></span><span class="mini-txt"><small>تاريخ الدورة</small><strong>{{ $dRange }}</strong><em>{{ $dYear }}</em></span></div>
      <div class="course-mini"><span class="mini-ico"><img src="{{ $ico }}/mini-clock.svg" alt="" aria-hidden="true" /></span><span class="mini-txt"><small>التوقيت اليومي</small><strong dir="ltr">{{ $tRange }}</strong><em>مساءً</em></span></div>
      <div class="course-mini"><span class="mini-ico"><img src="{{ $ico }}/mini-moon.svg" alt="" aria-hidden="true" /></span><span class="mini-txt"><small>الفترة الزمنية</small><strong>مسائي</strong><em>&nbsp;الحضور</em></span></div>
    </div>

    <a href="{{ ! empty($c['slug']) ? route('courses.show', $c['slug']) : '#' }}" class="course-register" aria-label="سجل الآن في {{ $c['title'] }}">
      <span>سجل الآن</span><img src="{{ $ico }}/arrow-left.svg" alt="" aria-hidden="true" />
    </a>
  </div>
</article>

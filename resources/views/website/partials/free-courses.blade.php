{{-- "دورتنا المجانية" — sticky panel beside the home sections (Figma 4195:14309 mobile / 4195:15609). Data: resources/data/free-courses.php --}}
@php
  $freeCourses = require resource_path('data/free-courses.php');
  $freeStatus = [
    'running' => ['label' => 'جارية', 'class' => 'is-running'],
    'upcoming' => ['label' => 'قادمة', 'class' => 'is-upcoming'],
    'tbd' => ['label' => 'لم يحدد', 'class' => 'is-tbd'],
  ];
@endphp
{{-- the slot fills its grid area, so the sticky panel inside it stops where its column ends --}}
<div class="free-courses-slot">
<aside id="free-courses" class="free-courses" aria-labelledby="free-courses-title">
  <div class="free-courses__card">
    <h2 id="free-courses-title" class="free-courses__head">{{ cms('home.free_courses.title', 'دورتنا المجانية') }}</h2>

    <ul class="free-courses__list">
      @foreach ($freeCourses as $course)
        @php $st = $freeStatus[$course['status']] ?? $freeStatus['tbd']; @endphp
        <li class="free-courses__item">
          <h3 class="free-courses__title">
            @if (! empty($course['slug']))
              <a href="{{ route('courses.show', $course['slug']) }}">{{ $course['title'] }}</a>
            @else
              {{ $course['title'] }}
            @endif
          </h3>
          <p class="free-courses__date">{{ $course['date'] ?? 'الموعد لم يحدد بعد' }}</p>
          <span class="free-courses__pill {{ $st['class'] }}">{{ $st['label'] }}</span>
        </li>
      @endforeach
    </ul>

    <a href="{{ route('courses.index') }}" class="free-courses__more">{{ cms('home.free_courses.more', 'عرض المزيد') }}</a>
  </div>
</aside>
</div>

{{-- Link preview tags shared by every course page. Text: resources/data/course-share.php. --}}
@php
    $share = (require resource_path('data/course-share.php'))[$slug] ?? [];
    $shareTitle = $share['title'] ?? trim($course['title'].' '.$course['title_en']).' - مركز دار الرؤى للتدريب';
    $shareDescription = $share['description'] ?? trim(preg_replace('/\s+/u', ' ', $course['lead']));

    // The course's own image, or the site cover until it has one.
    $shareImage = "assets/website/images/share/{$slug}.jpg";
    if (! is_file(public_path($shareImage))) {
        $shareImage = 'assets/website/images/hero_cover.png';
    }
    [$shareWidth, $shareHeight] = getimagesize(public_path($shareImage));
    // WhatsApp and Facebook cache previews by URL, so the version changes whenever the file does.
    $shareImageUrl = asset($shareImage).'?v='.filemtime(public_path($shareImage));
@endphp
<meta property="og:type" content="website" />
<meta property="og:url" content="{{ url()->current() }}" />
<meta property="og:title" content="{{ $shareTitle }}" />
<meta property="og:description" content="{{ $shareDescription }}" />
<meta property="og:image" content="{{ $shareImageUrl }}" />
<meta property="og:image:type" content="{{ str_ends_with($shareImage, '.png') ? 'image/png' : 'image/jpeg' }}" />
<meta property="og:image:width" content="{{ $shareWidth }}" />
<meta property="og:image:height" content="{{ $shareHeight }}" />
<meta property="og:image:alt" content="{{ $shareTitle }}" />
<meta property="og:locale" content="ar_SA" />
<meta property="og:site_name" content="دار الرؤى للتدريب" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ $shareTitle }}" />
<meta name="twitter:description" content="{{ $shareDescription }}" />
<meta name="twitter:image" content="{{ $shareImageUrl }}" />

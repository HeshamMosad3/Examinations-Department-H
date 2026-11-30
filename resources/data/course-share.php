<?php

/**
 * Link preview text (WhatsApp, Facebook, X, LinkedIn) for course pages, keyed by slug. Both keys are optional:
 * without them the preview uses the course title + the centre name, and the course lead.
 *
 * The preview image is not listed here: put a 1200×630 JPG (under 300KB) at
 * public/assets/website/images/share/{slug}.jpg. It only shows in shared links, never on the site.
 */
return [
    // Figma 4145:12926
    'tot' => [
        'title' => 'تدريب المتدربين TOT - مركز دار الرؤى للتدريب',
        'description' => 'يؤهل البرنامج المشاركين لتصميم وتنفيذ جلسات تدريبية احترافية، وتحويل خبراتهم إلى محتوى تدريبي منظم وفعّال.',
    ],
];

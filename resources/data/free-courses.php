<?php

/**
 * "دورتنا المجانية" panel on the home page (Figma 4195:14309 mobile / 4195:15609).
 *
 * Keys: title, date (shown as written; null = «الموعد لم يحدد بعد»),
 *       status: running (جارية) | upcoming (قادمة) | tbd (لم يحدد),
 *       slug: course page in resources/data/courses.php (optional).
 */
return [
    ['title' => 'تصميم وإدارة مؤشرات الأداء (KPIs)', 'date' => '29 نوفمبر - 3 ديسمبر', 'status' => 'running', 'slug' => 'kpis'],
    ['title' => 'دورة 6 سيجما', 'date' => '6 ديسمبر - 10 ديسمبر', 'status' => 'upcoming', 'slug' => 'six-sigma'],
    ['title' => 'القيادة الإدارية', 'date' => null, 'status' => 'tbd', 'slug' => 'leadership'],
    ['title' => 'إدارة المشاريع PMP', 'date' => null, 'status' => 'tbd', 'slug' => 'pmp'],
    ['title' => 'تدريب المدربين TOT', 'date' => null, 'status' => 'tbd', 'slug' => 'tot'],
    ['title' => 'خدمة العملاء CBP', 'date' => null, 'status' => 'tbd', 'slug' => 'customer-service'],
    ['title' => 'مهارات الأمن السيبراني', 'date' => null, 'status' => 'tbd', 'slug' => 'cybersecurity'],
];

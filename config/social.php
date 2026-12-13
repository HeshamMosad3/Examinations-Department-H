<?php

// حسابات دار الرؤى على السوشيال ميديا (من الـ .env). الفوتر بيعرض فيسبوك وإنستغرام وإكس؛ لينكد إن محفوظ هنا بس مش ظاهر.
// الأدمن يقدر يغيّر أي رابط من محتوى الموقع (global.footer.*_url) وده بيغلب القيمة دي.
return [
    'facebook' => env('SOCIAL_FACEBOOK_URL', 'https://www.facebook.com/daralruaa/'),
    'instagram' => env('SOCIAL_INSTAGRAM_URL', 'https://www.instagram.com/daralruaa'),
    'x' => env('SOCIAL_X_URL', 'https://x.com/daralruaa'),
    'linkedin' => env('SOCIAL_LINKEDIN_URL', 'https://www.linkedin.com/company/dar-al-rua-a'),
];

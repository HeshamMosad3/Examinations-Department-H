<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', cms('auth.common.site_title', 'دار الرؤى للتدريب'))</title>

    <link rel="icon" type="image/png" href="/assets/website/images/logo.png" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&family=El+Messiri:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Vite Styles -->
    {{ (clone app(\Illuminate\Foundation\Vite::class))->useHotFile(public_path('landing.hot'))->useBuildDirectory('assets/website/build')->withEntryPoints(['resources/landing/style.css']) }}

    <style>
        body {
            font-family: 'El Messiri', 'Cairo', sans-serif;
            background-color: #F5F5F5;
            color: #262626;
        }
        .form-input-focus:focus-within {
            border-color: #4585CF !important;
            box-shadow: 0 0 0 4px rgba(69, 133, 207, 0.12) !important;
            background-color: #F6F6F6 !important;
        }
        .input-error {
            border-color: #E53935 !important;
            background-color: #FFF5F5 !important;
        }
        .input-error:focus-within {
            border-color: #E53935 !important;
            box-shadow: 0 0 0 4px rgba(229, 57, 53, 0.12) !important;
        }
        /* phones: an empty (hidden) error line takes no room, so a field is label 20 + 14 + box 56 = 90 as in Figma */
        @@media (max-width: 639px) { .field-error-msg.hidden { display: none; } }
        /* login / register on wider screens too: the empty error line adds no gap, so label 20 + 12 + box 56 as in Figma */
        #login-form .field-error-msg.hidden, #register-form .field-error-msg.hidden { display: none; }
        /* Sticky screen-high side panel (register): it stays in view while the long form scrolls.
           The gap above the logo and under it shrink with the screen height (Figma 222 / 111 on tall screens),
           so the title and text always sit between the top-left and bottom-right squares. */
        @media (min-width: 1024px) {
            .auth-panel--sticky { position: sticky; top: 24px; align-self: start; height: calc(100vh - 48px) !important; min-height: 680px !important; padding-top: 0 !important; padding-bottom: 0 !important; justify-content: flex-start !important; }
            .auth-panel--sticky .auth-panel__content { margin-top: clamp(60px, calc((100vh - 620px) * 2 / 3), 222px) !important; margin-bottom: 0 !important; }
            .auth-panel--sticky .auth-panel__logo { margin-bottom: clamp(24px, calc((100vh - 620px) / 3), 111px) !important; }
            .auth-panel--sticky .auth-panel__footer { margin-top: auto !important; margin-bottom: 24px !important; }
            /* narrower panels below 1440: smaller squares so they keep clear of the logo */
            .auth-panel--sticky > img { width: 100px !important; }
        }
        @media (min-width: 1280px) { .auth-panel--sticky { top: 32px; height: calc(100vh - 64px) !important; } .auth-panel--sticky > img { width: 116px !important; } }
        @media (min-width: 1440px) { .auth-panel--sticky { top: 28px; height: calc(100vh - 56px) !important; } .auth-panel--sticky > img { width: 148px !important; } }
        .field-error-msg {
            color: #E53935;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 4px;
            margin-top: 2px;
            animation: fadeIn 0.2s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-3px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Custom scrollbar for nationality dropdown */
        .custom-dropdown-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .custom-dropdown-scroll::-webkit-scrollbar-track {
            background: #F1F5F9;
            border-radius: 4px;
        }
        .custom-dropdown-scroll::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }
        .custom-dropdown-scroll::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }
    </style>
</head>
<body class="bg-[#F5F5F5] min-h-screen flex flex-col justify-center p-3 sm:p-5 lg:p-6 xl:p-8 min-[1440px]:p-0 antialiased selection:bg-[#204A7A] selection:text-white @yield('body_class', '')">
    {{-- 1440 and wider: the Figma frame (3362:5176 / 3362:4949) — panel 604 wide at 17px / 28px, form column 686 wide with 64px on the right --}}
    <div class="w-full my-auto max-w-[1440px] mx-auto flex items-stretch justify-center min-[1440px]:pt-[28px] min-[1440px]:pb-[28px] min-[1440px]:pl-[17px] min-[1440px]:pr-[64px] @yield('wrapper_class', '')">
        <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-8 xl:gap-12 items-stretch min-[1440px]:grid-cols-[minmax(0,1fr)_604px] min-[1440px]:gap-[69px] @yield('grid_class', '')">

            <!-- Form Section (Col 7 on LG/XL: Centered, clean, naturally scrollable) -->
            <main class="w-full lg:col-span-7 min-[1440px]:col-span-1 flex flex-col justify-center items-center px-2 sm:px-6 py-4 @yield('main_class', '')">
                @yield('content')
            </main>

            <!-- Brand Side Banner (Figma: Full Height of the UI card area, 604px width, 30px rounded) -->
            {{-- at least 920 tall so the bottom-right squares (252px from the bottom) never reach the text — the page scrolls on shorter screens; it stretches to the full page height. 1440+: as tall as the page less 28px top and bottom; logo 222px from the panel top, title 111px under the logo (Figma 3362:5207) --}}
            <aside class="hidden lg:flex lg:col-span-5 min-[1440px]:col-span-1 w-full max-w-[560px] xl:max-w-[604px] min-h-[920px] min-[1440px]:min-h-[max(calc(100vh-56px),920px)] h-full mx-auto shrink-0 rounded-[20px] xl:rounded-[30px] bg-[#204A7A] text-white p-6 xl:p-10 min-[1440px]:p-0 shadow-[0px_4px_7px_1px_rgba(0,0,0,0.21)] relative overflow-hidden flex-col items-center justify-between min-[1440px]:justify-start text-center select-none py-12 @yield('aside_class', '')">
                <!-- Top Decorative Vector (Figma: 13px from the left, 37px from the top) -->
                <img src="{{ cms_image('auth.common.decor_top_image', '/images/auth/auth-decor-top.svg') }}" alt="" aria-hidden="true" class="absolute top-[28px] left-[14px] min-[1440px]:top-[37px] min-[1440px]:left-[13px] w-[135px] xl:w-[148px] max-w-[148px] pointer-events-none select-none opacity-90" />

                <!-- Bottom Decorative Vector (Figma: 25px from the right, 26px from the bottom) -->
                <img src="{{ cms_image('auth.common.decor_bottom_image', '/images/auth/auth-decor-bottom.svg') }}" alt="" aria-hidden="true" class="absolute bottom-[28px] right-[14px] min-[1440px]:bottom-[26px] min-[1440px]:right-[25px] w-[135px] xl:w-[148px] max-w-[148px] pointer-events-none select-none opacity-90" />

                <!-- Top Spacer -->
                <div class="h-4 min-[1440px]:hidden"></div>

                <!-- Center Logo & Slogan (Figma: 169x171px logo, 36px bold title, 21px medium subtitle) -->
                <div class="auth-panel__content flex flex-col items-center my-auto min-[1440px]:my-0 min-[1440px]:mt-[222px] z-10 max-w-[450px] xl:max-w-[467px] px-2">
                    <div class="auth-panel__logo w-[140px] h-[140px] xl:w-[169px] xl:h-[171px] max-w-[169px] max-h-[171px] mb-6 xl:mb-[56px] min-[1440px]:mb-[111px] flex items-center justify-center overflow-hidden">
                        <img src="{{ cms_image('auth.common.panel_logo', '/images/auth/auth-logo.png') }}" alt="{{ cms('auth.common.site_title', 'دار الرؤى للتدريب') }}" class="w-full h-full object-contain object-bottom" />
                    </div>
                    
                    <h2 class="text-white font-bold text-[30px] xl:text-[36px] leading-[1.3] xl:leading-[1.2] mb-3 xl:mb-[18px]">
                        {{ cms('auth.common.panel_title', 'تعلّم اليوم، لتصنع غدك!') }}
                    </h2>
                    
                    <p class="text-[#DDDDDD] font-medium text-[18px] xl:text-[21px] leading-[1.6] xl:max-w-[433px] mx-auto">
                        {{ cms('auth.common.panel_text', 'مع دار الرؤى للتدريب... نصنع مستقبلك بخبرات علمية ومهارات عملية.') }}
                    </p>
                </div>

                <!-- Footer Badge -->
                <div class="auth-panel__footer text-[#DDDDDD]/70 text-sm font-medium z-10 pb-1 min-[1440px]:mt-auto min-[1440px]:mb-6">
                    {{ cms('auth.common.copyright', 'دار الرؤى للتدريب') }} © {{ date('Y') }}
                </div>
            </aside>

        </div>
    </div>

    <!-- Toggle Password Visibility Script -->
    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>

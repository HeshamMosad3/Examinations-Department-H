@extends('layouts.auth')

@section('title', cms('auth.otp.page_title', 'إدخال رمز التحقق — دار الرؤى'))

@section('content')
<div class="w-full max-w-[686px]">
    <!-- Top Back Arrow -->
    <div class="w-full hidden md:flex justify-end mb-2">
        <a href="{{ route('password.request') }}" class="p-2 text-[#204A7A] hover:bg-[#204A7A]/10 rounded-full transition-colors flex items-center justify-center" aria-label="الرجوع">
            <i class="fa-solid fa-arrow-right text-[22px]"></i>
        </a>
    </div>

    <!-- Header: Mail Icon, Title, Subtitle -->
    <div class="flex flex-col items-center text-center mb-8 sm:mb-[64px]">
        <div class="w-[90px] h-[90px] rounded-[16px] bg-[#FEFEFE] sm:bg-[#FEFEFE] border border-[#204A7A] flex items-center justify-center mb-5 sm:mb-6">
            <img src="{{ cms_image('auth.otp.icon', '/images/auth/mail-icon.svg') }}" alt="" aria-hidden="true" class="w-[50px] h-[50px] sm:w-[55px] sm:h-[55px] object-contain" />
        </div>

        <h1 class="text-[#204A7A] font-bold text-[28px] sm:text-[25px] leading-tight sm:leading-[35px] mb-2 sm:mb-1">
            {{ cms('auth.otp.title', 'إدخال رمز التحقق') }}
        </h1>
        <p class="text-[#565656] font-medium text-[16px] sm:text-[17px] sm:leading-[1.5]">
            {{ cms('auth.otp.subtitle', 'لقد قمنا بإرسال رمز التأكيد إلى') }} <span dir="ltr" class="font-bold sm:font-medium text-[#204A7A] sm:text-[#565656]">{{ $maskedEmail }}</span>
        </p>
        <div class="w-full h-[1px] bg-[#E9E9E9] mt-6 sm:mt-[14px] sm:max-w-[590px]"></div>
    </div>

    @if(session('dev_otp'))
        <div class="mb-5 p-3 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-sm text-center">
            {{ cms('auth.otp.dev_code', 'رمز التحقق التجريبي (يظهر على جهاز التطوير فقط):') }} <strong class="text-base tracking-widest text-[#204A7A]">{{ session('dev_otp') }}</strong>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-3">
            <i class="fa-solid fa-circle-exclamation text-red-500 text-lg"></i>
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    <!-- OTP Form -->
    <form method="POST" action="{{ route('password.verify-otp.post') }}" id="otp-form" class="flex flex-col gap-6 sm:gap-0">
        @csrf

        <!-- 4 Digit Inputs (codes read left-to-right, so the first digit goes in the left box) -->
        <div class="flex items-center justify-center gap-3 sm:gap-[40px] my-2 sm:my-0" dir="ltr">
            @for($i = 0; $i < 4; $i++)
                <input 
                    type="text" 
                    name="otp[]" 
                    maxlength="1" 
                    inputmode="numeric" 
                    pattern="[0-9]"
                    required
                    autocomplete="one-time-code"
                    aria-label="{{ cms('auth.otp.digit_label', 'رقم من رمز التحقق') }} {{ $i + 1 }}"
                    class="otp-box w-[60px] h-[60px] sm:w-[100px] sm:h-[100px] text-center text-[26px] sm:text-[36px] font-bold text-[#204A7A] rounded-[10px] sm:rounded-[8px] border border-[#DADADA] sm:border-[#BAC7D6] bg-white sm:bg-transparent focus:outline-none focus:border-[#204A7A] focus:ring-1 focus:ring-[#204A7A] transition-all sm:shadow-none shadow-sm font-sans"
                    data-index="{{ $i }}"
                />
            @endfor
        </div>

        <!-- Timer / Resend Block -->
        <div class="text-center min-h-[30px] sm:mt-6 flex items-center justify-center">
            <div id="timer-container" class="text-[#565656] text-[16px] sm:text-[17px] sm:font-medium">
                {{ cms('auth.otp.resend_wait_before', 'لم يصلك الرمز؟ إعادة الإرسال خلال') }} <span id="countdown" class="font-bold text-[#204A7A]">{{ cms_number('auth.otp.resend_seconds', '30') }}</span> {{ cms('auth.otp.resend_wait_after', 'ثانية') }}
            </div>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit" 
            class="w-full h-[56px] rounded-[10px] bg-[#204A7A] hover:bg-[#163558] text-[#F6F6F6] font-semibold text-[18px] sm:text-[21px] transition-all duration-200 shadow-md hover:shadow-lg flex items-center justify-center mt-2 sm:mt-[96px]"
        >
            {{ cms('auth.otp.submit', 'تحقق من الرمز') }}
        </button>

        <!-- Resend link (Figma 3362:5415): always shown under the button, active once the countdown ends -->
        <button type="button" id="resend-btn" onclick="resendOtpCode()" disabled class="mt-6 sm:mt-8 mx-auto text-[#204A7A] underline underline-offset-[4px] decoration-[1.5px] font-medium text-[16px] sm:text-[17px] opacity-60 enabled:opacity-100 enabled:hover:text-[#163558] transition-all">
            {{ cms('auth.otp.resend_button', 'إرسال رمز جديد') }}
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // OTP Box Navigation Logic
    const otpBoxes = document.querySelectorAll('.otp-box');
    if (otpBoxes.length > 0) {
        otpBoxes[0].focus();

        otpBoxes.forEach((box, index) => {
            box.addEventListener('input', (e) => {
                const val = e.target.value.replace(/[^0-9]/g, '');
                e.target.value = val ? val[0] : '';
                if (val && index < otpBoxes.length - 1) {
                    otpBoxes[index + 1].focus();
                }
            });

            box.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !box.value && index > 0) {
                    otpBoxes[index - 1].focus();
                }
            });

            box.addEventListener('paste', (e) => {
                e.preventDefault();
                const pasteData = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
                if (!pasteData) return;
                for (let i = 0; i < otpBoxes.length; i++) {
                    otpBoxes[i].value = pasteData[i] || '';
                }
                const focusIdx = Math.min(pasteData.length, otpBoxes.length - 1);
                otpBoxes[focusIdx].focus();
            });
        });
    }

    // 30 Seconds Countdown Timer
    let timeLeft = {{ cms_number('auth.otp.resend_seconds', '30') }};
    const countdownEl = document.getElementById('countdown');
    const timerContainer = document.getElementById('timer-container');
    const resendBtn = document.getElementById('resend-btn');

    const timer = setInterval(() => {
        timeLeft--;
        if (countdownEl) countdownEl.textContent = timeLeft;
        if (timeLeft <= 0) {
            clearInterval(timer);
            if (timerContainer) timerContainer.classList.add('hidden');
            if (resendBtn) resendBtn.disabled = false;
        }
    }, 1000);

    function resendOtpCode() {
        resendBtn.disabled = true;
        resendBtn.textContent = @json(cms('auth.otp.sending', 'جاري الإرسال...'));

        fetch('{{ route("password.resend-otp") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(res => res.json().then(data => ({ status: res.status, data })))
        .then(({ status, data }) => {
            if (status === 200 && data.success) {
                alert(@json(cms('auth.otp.resent', 'تم إرسال رمز تحقق جديد بنجاح.')));
                location.reload();
            } else if (status === 400) {
                // Session expired: start the reset again
                alert(data.message);
                location.href = '{{ route("password.request") }}';
            } else {
                throw new Error();
            }
        })
        .catch(() => {
            alert(@json(cms('auth.otp.resend_failed', 'تعذر إرسال رمز جديد، يرجى المحاولة بعد قليل.')));
            resendBtn.disabled = false;
            resendBtn.textContent = @json(cms('auth.otp.resend_button', 'إرسال رمز جديد'));
        });
    }
</script>
@endpush

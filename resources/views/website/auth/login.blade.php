@extends('layouts.auth')

@section('title', cms('auth.login.page_title', 'تسجيل الدخول — دار الرؤى'))

@section('main_class', 'max-sm:!px-1 min-[1440px]:justify-start min-[1440px]:px-0 min-[1440px]:pt-[37px] min-[1440px]:pb-0') {{-- Figma phone: the form is 361 wide (16px sides); 1440+: logo 65px from the top (Figma 3362:5177) --}}

@section('content')
<div class="w-full max-w-[580px] min-[1440px]:max-w-[686px]">
    <!-- Header: Logo, Title, Subtitle (Figma desktop: logo 24 title 8 subtitle 14 line, then 64 to the form) -->
    <div class="flex flex-col items-center text-center mb-6 sm:mb-16">
        <a href="{{ route('home') }}" class="relative block overflow-hidden w-[98px] h-[98px] shrink-0 mb-3 sm:mb-6 transition-transform hover:scale-105">
            <img src="{{ cms_image('auth.common.logo', '/images/auth/auth-logo-form.png') }}" alt="{{ cms('auth.common.logo_alt', 'دار الرؤى') }}" class="absolute max-w-none object-contain" style="width:124.76%;height:119.09%;left:-12.38%;top:-11.82%" />
        </a>
        <h1 class="text-[#204A7A] font-bold text-[28px] sm:text-[25px] leading-tight sm:leading-[35px] mb-1.5 sm:mb-2">
            {{ cms('auth.login.title', 'تسجيل الدخول') }}
        </h1>
        <p class="text-[#565656] font-medium text-[16px] sm:text-[17px]">
            {{ cms('auth.login.subtitle', 'مرحباً بعودتك! أدخل بياناتك للمتابعة.') }}
        </p>
        <div class="w-full h-[1px] bg-[#E9E9E9] mt-4 sm:mt-[14px]"></div>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-3">
            <i class="fa-solid fa-circle-exclamation text-red-500 text-lg"></i>
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    @if(session('info'))
        <div class="mb-6 p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-sm flex items-center gap-3">
            <i class="fa-solid fa-circle-info text-[#204A7A] text-lg"></i>
            <div>{{ session('info') }}</div>
        </div>
    @endif

    @if(session('status'))
        <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-green-500 text-lg"></i>
            <div>{{ session('status') }}</div>
        </div>
    @endif

    <!-- Login Form -->
    <form id="login-form" method="POST" action="{{ route('login.post') }}" novalidate class="flex flex-col gap-5 sm:gap-8">
        @csrf

        @if(request()->filled('next'))
            <input type="hidden" name="next" value="{{ request('next') }}">
        @endif

        <!-- Email -->
        <div class="flex flex-col gap-1.5 sm:gap-3" id="group-email">
            <label for="email" class="text-[#262626] font-medium text-[16px] sm:leading-[20px] flex items-center gap-1">
                {{ cms('auth.login.email_label', 'البريد الإلكتروني') }}
                <span class="text-[#E53935] font-bold text-xs">*</span>
            </label>
            <div id="wrapper-email" class="w-full h-[56px] px-4 rounded-[10px] border border-[#DADADA] bg-white flex items-center form-input-focus transition-all">
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    placeholder="{{ cms('auth.login.email_placeholder', 'user@gmail.com') }}" 
                    required 
                    autofocus
                    dir="rtl"
                    class="w-full h-full bg-transparent text-[#262626] placeholder-[#949494] text-[16px] focus:outline-none text-right font-sans"
                />
            </div>
            <div id="error-email" class="field-error-msg hidden"></div>
        </div>

        <!-- Password -->
        <div class="flex flex-col gap-1.5 sm:gap-3" id="group-password">
            <label for="password" class="text-[#262626] font-medium text-[16px] sm:leading-[20px] flex items-center gap-1">
                {{ cms('auth.login.password_label', 'كلمة المرور') }}
                <span class="text-[#E53935] font-bold text-xs">*</span>
            </label>
            <div id="wrapper-password" class="w-full h-[56px] px-4 rounded-[10px] border border-[#DADADA] bg-white flex items-center justify-between form-input-focus transition-all">
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="{{ cms('auth.login.password_placeholder', '••••••••') }}" 
                    required 
                    class="w-full h-full bg-transparent text-[#262626] placeholder-[#949494] text-[16px] focus:outline-none"
                />
                <button 
                    type="button" 
                    onclick="togglePassword('password', 'password-toggle-icon')" 
                    class="text-[#949494] hover:text-[#204A7A] transition-colors p-2 focus:outline-none"
                    aria-label="{{ cms('auth.common.toggle_password', 'عرض أو إخفاء كلمة المرور') }}"
                >
                    <i id="password-toggle-icon" class="fa-regular fa-eye-slash text-[18px]"></i>
                </button>
            </div>
            <div id="error-password" class="field-error-msg hidden"></div>
        </div>

        <!-- Remember me & Forgot Password -->
        <div class="flex items-center justify-between pt-1 sm:pt-0 sm:leading-[1.2]">
            <label class="flex items-center gap-2 sm:gap-[10px] cursor-pointer select-none">
                <input 
                    type="checkbox" 
                    name="remember" 
                    id="remember" 
                    class="w-[19px] h-[19px] rounded border-[#565656] text-[#204A7A] focus:ring-[#204A7A] cursor-pointer"
                    {{ old('remember') ? 'checked' : '' }}
                />
                <span class="text-[#565656] font-medium text-[16px]">{{ cms('auth.login.remember', 'تذكرني') }}</span>
            </label>

            <a href="{{ route('password.request') }}" class="text-[#204A7A] hover:underline font-semibold text-[16px]">
                {{ cms('auth.login.forgot_link', 'هل نسيت كلمة المرور؟') }}
            </a>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit" 
            class="w-full h-[56px] rounded-[10px] bg-[#204A7A] hover:bg-[#163558] text-[#F6F6F6] font-semibold text-[18px] sm:text-[21px] transition-all duration-200 shadow-md hover:shadow-lg flex items-center justify-center mt-2 sm:mt-4"
        >
            {{ cms('auth.login.submit', 'تسجيل الدخول') }}
        </button>

        <!-- Register Link (phones: Figma 4248:16923 — 14px; desktop: Figma 3362:5200 — 18px, link primary #204A7A, 6px apart, no underline, 32px under the button) -->
        <div class="mt-3 sm:mt-0 flex items-center justify-center gap-[4px] sm:gap-[6px] min-h-[26px] sm:min-h-[34px] leading-[1.2]">
            <span class="text-[#515151] font-normal text-[14px] sm:text-[18px]">{{ cms('auth.login.no_account_mobile', 'ليس لديك حساب؟') }}</span>
            <a href="{{ route('register', request()->only('next')) }}" class="text-[#204A7A] hover:underline font-semibold text-[14px] sm:text-[18px]">
                {{ cms('auth.login.register_link_mobile', 'إنشاء حساب جديد') }}
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('login-form');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');

        function setFieldError(field, msg) {
            const wrapper = document.getElementById(`wrapper-${field}`);
            const errorDiv = document.getElementById(`error-${field}`);
            if (wrapper) wrapper.classList.add('input-error');
            if (errorDiv) {
                errorDiv.innerHTML = `<i class="fa-solid fa-circle-exclamation text-xs"></i><span>${msg}</span>`;
                errorDiv.classList.remove('hidden');
            }
        }

        function clearFieldError(field) {
            const wrapper = document.getElementById(`wrapper-${field}`);
            const errorDiv = document.getElementById(`error-${field}`);
            if (wrapper) wrapper.classList.remove('input-error');
            if (errorDiv) {
                errorDiv.textContent = '';
                errorDiv.classList.add('hidden');
            }
        }

        function validateEmail() {
            const val = emailInput.value.trim();
            if (!val) {
                setFieldError('email', @json(cms('auth.login.email_required', 'البريد الإلكتروني مطلوب.')));
                return false;
            }
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(val)) {
                setFieldError('email', @json(cms('auth.validation.email', 'يرجى إدخال بريد إلكتروني صحيح.')));
                return false;
            }
            clearFieldError('email');
            return true;
        }

        function validatePassword() {
            const val = passwordInput.value;
            if (!val) {
                setFieldError('password', @json(cms('auth.login.password_required', 'كلمة المرور مطلوبة.')));
                return false;
            }
            clearFieldError('password');
            return true;
        }

        // On leaving a field, check it only once the visitor has typed in it (or it has a value, or they already
        // pressed submit). The email box has autofocus, so checking every blur showed «البريد الإلكتروني مطلوب»
        // as soon as they clicked anywhere, opened the register link or switched browser tab without typing.
        let submitted = false;
        const edited = new Set();
        const shouldCheck = (field, input) => submitted || edited.has(field) || input.value.trim() !== '';

        emailInput.addEventListener('input', () => { edited.add('email'); clearFieldError('email'); });
        emailInput.addEventListener('blur', () => { if (shouldCheck('email', emailInput)) validateEmail(); });
        passwordInput.addEventListener('input', () => { edited.add('password'); clearFieldError('password'); });
        passwordInput.addEventListener('blur', () => { if (shouldCheck('password', passwordInput)) validatePassword(); });

        form.addEventListener('submit', (e) => {
            submitted = true;
            const isEmailValid = validateEmail();
            const isPasswordValid = validatePassword();

            if (!isEmailValid || !isPasswordValid) {
                e.preventDefault();
                const firstInvalid = !isEmailValid ? emailInput : passwordInput;
                if (firstInvalid) firstInvalid.focus();
            }
        });
    });
</script>
@endpush

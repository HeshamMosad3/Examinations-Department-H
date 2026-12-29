{{-- مش مرسومة في Figma: نفس شكل صفحة إنشاء كلمة المرور، ومطلوبة لرابط «نسيت كلمة المرور؟» --}}
@extends('website.coordinator.layout')

@section('title', cms('coordinator.forgot.title', 'نسيت كلمة المرور؟'))

@section('content')
  <div class="co-card co-card--forgot">
    <span class="co-lock"><img src="/assets/website/icons/coordinator/lock.svg" alt="" /></span>
    <h1>{{ cms('coordinator.forgot.title', 'نسيت كلمة المرور؟') }}</h1>
    <p class="co-lead">{{ cms('coordinator.forgot.text', 'أدخل بريدك الإلكتروني وسنرسل لك رابط إنشاء كلمة المرور') }}</p>
    <form method="POST" action="{{ route('coordinator.password.send') }}" class="co-form" novalidate>
      @csrf
      <x-coordinator.field name="email" type="email" :label="cms('coordinator.login.email_label', 'البريد الإلكتروني')" placeholder="user@gmail.com" :value="old('email')" autocomplete="username" />
      @if (session('status'))<p class="co-status" role="status">{{ session('status') }}</p>@endif
      <button type="submit" class="co-btn">{{ cms('coordinator.forgot.submit', 'إرسال الرابط') }}</button>
      <a href="{{ route('coordinator.login') }}" class="co-forgot co-forgot--back">{{ cms('coordinator.forgot.back', 'العودة إلى تسجيل الدخول') }}</a>
    </form>
  </div>
@endsection

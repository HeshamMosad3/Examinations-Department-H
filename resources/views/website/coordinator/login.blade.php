@extends('website.coordinator.layout')

@section('title', cms('coordinator.login.title', 'تسجيل دخول المنسق'))

@section('content')
  <div class="co-card co-card--login">
    <div class="co-logo co-logo--card"><img src="/images/auth/auth-logo-form.png" alt="" /></div>
    <h1>{{ cms('coordinator.login.title', 'تسجيل دخول المنسق') }}</h1>
    <p class="co-lead">{{ cms('coordinator.login.text', 'سجّل الدخول لإدارة ترشيحات الموظفين ومتابعة تقارير التدريب') }}</p>
    <form method="POST" action="{{ route('coordinator.login.post') }}" class="co-form" novalidate>
      @csrf
      <x-coordinator.field name="email" type="email" :label="cms('coordinator.login.email_label', 'البريد الإلكتروني')" placeholder="user@gmail.com" :value="old('email')" autocomplete="username" />
      <x-coordinator.field name="password" type="password" :label="cms('coordinator.login.password_label', 'كلمة المرور')" placeholder="********" autocomplete="current-password" />
      <a href="{{ route('coordinator.password.forgot') }}" class="co-forgot">{{ cms('coordinator.login.forgot', 'نسيت كلمة المرور؟') }}</a>
      <button type="submit" class="co-btn">{{ cms('coordinator.login.submit', 'تسجيل الدخول') }}</button>
    </form>
  </div>
@endsection

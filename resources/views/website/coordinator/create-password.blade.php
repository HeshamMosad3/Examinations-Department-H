@extends('website.coordinator.layout')

@section('title', cms('coordinator.create.title', 'إنشاء كلمة المرور'))

@section('content')
  <div class="co-card co-card--create">
    <span class="co-lock"><img src="/assets/website/icons/coordinator/lock.svg" alt="" /></span>
    <h1>{{ cms('coordinator.create.title', 'إنشاء كلمة المرور') }}</h1>
    <p class="co-lead">{{ cms('coordinator.create.text', 'أنشئ كلمة مرور خاصة بك للوصول إلى حساب المنسق') }}</p>
    <form method="POST" action="{{ route('coordinator.password.store') }}" class="co-form" novalidate>
      @csrf
      <input type="hidden" name="token" value="{{ $token }}" />
      <input type="email" name="email" value="{{ $email }}" autocomplete="username" hidden />
      <x-coordinator.field name="password" type="password" :label="cms('coordinator.create.password_label', 'كلمة المرور الجديدة')" placeholder="********" autocomplete="new-password" data-new="1" />
      <x-coordinator.field name="password_confirmation" type="password" :label="cms('coordinator.create.confirm_label', 'تأكيد كلمة المرور')" placeholder="********" autocomplete="new-password" />
      <div class="co-rules">
        <strong>{{ cms('coordinator.create.rules_title', 'متطلبات كلمة المرور') }}</strong>
        <ul>
          <li>{{ cms('coordinator.create.rule_length', '٨ أحرف على الأقل') }}</li>
          <li>{{ cms('coordinator.create.rule_letters', 'حرف إنجليزي كبير وحرف صغير على الأقل') }}</li>
        </ul>
      </div>
      <button type="submit" class="co-btn">{{ cms('coordinator.create.submit', 'حفظ كلمة المرور') }}</button>
    </form>
  </div>
@endsection

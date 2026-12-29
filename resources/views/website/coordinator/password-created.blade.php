@extends('website.coordinator.layout')

@section('title', cms('coordinator.created.title', 'تم إنشاء كلمة المرور بنجاح!'))

@section('content')
  <div class="co-card co-card--done">
    <span class="co-check"><span><img src="/assets/website/icons/coordinator/check.svg" alt="" /></span></span>
    <h1>{{ cms('coordinator.created.title', 'تم إنشاء كلمة المرور بنجاح!') }}</h1>
    <p class="co-lead">{{ cms('coordinator.created.text', 'أصبح حسابك جاهزًا الآن. يمكنك تسجيل الدخول للبدء في إدارة الموظفين ومتابعة تقاريرهم') }}</p>
    <a href="{{ route('coordinator.login') }}" class="co-btn">{{ cms('coordinator.created.button', 'تسجيل الدخول') }}</a>
  </div>
@endsection

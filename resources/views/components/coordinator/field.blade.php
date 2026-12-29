@props(['name', 'label', 'type' => 'text', 'placeholder' => ''])
@php($error = $errors->first($name))
<div class="co-field">
  <label for="co-{{ $name }}">{{ $label }}<img src="/assets/website/icons/coordinator/asterisk.svg" alt="" aria-hidden="true" /></label>
  <div class="co-input">
    <input type="{{ $type }}" id="co-{{ $name }}" name="{{ $name }}" placeholder="{{ $placeholder }}" required aria-describedby="co-err-{{ $name }}" @if ($error) aria-invalid="true" @endif {{ $attributes }} />
    @if ($type === 'password')
      <button type="button" class="co-eye" aria-pressed="false" aria-label="{{ cms('coordinator.common.toggle_password', 'عرض كلمة المرور') }}"><img src="/assets/website/icons/coordinator/eye-closed.svg" alt="" /><img src="/assets/website/icons/coordinator/eye.svg" alt="" /></button>
    @endif
  </div>
  <p class="co-error" id="co-err-{{ $name }}" @if (! $error) hidden @endif>{{ $error }}</p>
</div>

{{-- One field of the group nomination form. nominee: a field inside the employee template (initiative.js fills in the row number and ids) --}}
@props(['name', 'label', 'type' => 'text', 'placeholder' => '', 'nominee' => false, 'autocomplete' => 'off', 'options' => [], 'flags' => []])
@php
    $di = '/assets/website/icons/course-details/dialog';
    $id = $nominee ? null : 'ini-'.$name;
    $control = $nominee ? ['data-name' => $name] : ['name' => $name, 'id' => $id];
    $input = $attributes->merge($control + ['class' => 'ini-input', 'placeholder' => $placeholder, 'autocomplete' => $autocomplete]);
@endphp
<div class="ini-field ini-field--{{ $name }}" @if (! $nominee) data-field="{{ $name }}" @endif>
  <label @if ($id) for="{{ $id }}" @endif>{{ $label }}<img src="{{ $di }}/asterisk.svg" alt="" aria-hidden="true" /></label>
  @if ($type === 'select')
    <select {{ $attributes->merge($control + ['class' => 'ini-input ini-select']) }} required>
      <option value="" selected disabled hidden>{{ $placeholder }}</option>
      @foreach ($options as $option)<option @isset($flags[$option]) data-flag="{{ $flags[$option] }}" @endisset>{{ $option }}</option>@endforeach
    </select>
  @elseif ($type === 'tel')
    <div class="ini-phone">
      <span class="ini-dial"><img src="{{ $di }}/flag.svg" alt="" aria-hidden="true" /><span dir="ltr">+966</span></span>
      <input type="tel" inputmode="numeric" dir="ltr" maxlength="16" {{ $input }} required />
    </div>
  @elseif ($type === 'digits')
    <input type="text" inputmode="numeric" maxlength="20" {{ $input }} required />
  @else
    <input type="{{ $type }}" maxlength="{{ $nominee && $type === 'text' ? 100 : 255 }}" {{ $input }} required />
  @endif
  <p class="ini-error" @if ($id) id="ini-err-{{ $name }}" @endif hidden></p>
</div>

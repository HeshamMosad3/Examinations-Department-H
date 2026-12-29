// بوابة المنسقين: show / hide the password, and check the form before it is sent (the server checks the same rules)
import $ from 'jquery';
import './coordinator.css';

$(function () {
  $('.co-eye').on('click', function () {
    var show = $(this).attr('aria-pressed') !== 'true';
    $(this).attr('aria-pressed', String(show)).siblings('input').attr('type', show ? 'text' : 'password');
  });

  function message(input) {
    var value = input.value.trim();
    if (input.name === 'email') {
      if (!value) return 'البريد الإلكتروني مطلوب.';
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) ? '' : 'يرجى إدخال بريد إلكتروني صحيح.';
    }
    if (input.name === 'password_confirmation') {
      if (!input.value) return 'يرجى تأكيد كلمة المرور.';
      return input.value === $('#co-password').val() ? '' : 'كلمة المرور وتأكيدها غير متطابقين.';
    }
    if (!input.value) return 'كلمة المرور مطلوبة.';
    if (!input.dataset.new) return '';
    if (input.value.length < 8) return 'يجب أن تكون كلمة المرور ٨ أحرف على الأقل.';
    return /[A-Z]/.test(input.value) && /[a-z]/.test(input.value) ? '' : 'يجب أن تحتوي كلمة المرور على حرف إنجليزي كبير وحرف صغير على الأقل.';
  }

  function show(input, text) {
    $(input).attr('aria-invalid', text ? 'true' : null);
    $('#co-err-' + input.name).text(text).prop('hidden', !text);
  }

  $('.co-input input').on('input', function () { show(this, ''); });

  $('.co-form').on('submit', function (e) {
    var bad = $(this).find('.co-input input').filter(function () {
      var text = message(this);
      show(this, text);
      return !!text;
    });
    if (bad.length) { e.preventDefault(); bad[0].focus(); return; }
    // one click sends once; the button works again if the visitor comes back to this page
    $(this).find('.co-btn').prop('disabled', true);
  });
  $(window).on('pageshow', function () { $('.co-btn').prop('disabled', false); });
});

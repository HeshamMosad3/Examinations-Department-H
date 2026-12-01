// "اطلب عرض سعر لجهتك" dialog (partials/course-corp-modal, Bootstrap modal) — client-side validation only, nothing is sent.
// Imported by the course page entries (course-details.js and course-details-v2.js).
import $ from 'jquery';
import './course-details-modal.css';

$(function () {
  var $form = $('#cd-corp-form');
  var modalEl = document.getElementById('cd-corp-modal');
  if (!$form.length || !modalEl) return;

  // Arabic-Indic (٠-٩) and Persian (۰-۹) digits -> 0-9
  var westernDigits = function (v) {
    return String(v).replace(/[٠-٩]/g, function (c) { return c.charCodeAt(0) - 0x0660; }).replace(/[۰-۹]/g, function (c) { return c.charCodeAt(0) - 0x06F0; });
  };
  // Saudi mobile without the country code: 5XXXXXXXX (a leading 0 / 966 is accepted and dropped)
  var phoneDigits = function (v) { return westernDigits(v).replace(/\D/g, '').replace(/^966/, '').replace(/^0/, ''); };

  function markInvalid($el, bad) {
    ($el.closest('.cd-phone').length ? $el.closest('.cd-phone') : $el).toggleClass('is-invalid', bad);
  }

  $form.on('input change', '.cd-input', function () {
    markInvalid($(this), false);
    if (this.type === 'date') { $(this).toggleClass('has-value', !!this.value); }
  });

  // training place: not needed for online training — cleared, disabled and no longer required
  var $city = $('#cd-f-city');
  $('#cd-f-method').on('change', function () {
    var online = $(this).val() === 'أونلاين';
    $city.prop('disabled', online);
    if (online) { $city.val(''); markInvalid($city, false); }
  });

  $form.on('submit', function (e) {
    e.preventDefault();
    var ok = true;
    $form.find('.cd-input[required]:not(:disabled)').each(function () {
      var v = $.trim($(this).val());
      var bad = !v
        || (this.type === 'tel' && !/^5\d{8}$/.test(phoneDigits(v)))
        || ($(this).data('kind') === 'count' && !(parseInt(westernDigits(v), 10) > 0));
      markInvalid($(this), bad);
      if (bad && ok) { $(this).trigger('focus'); }
      ok = ok && !bad;
    });
    if (!ok) return;
    window.bootstrap.Modal.getOrCreateInstance(modalEl).hide();
  });

  modalEl.addEventListener('hidden.bs.modal', function () {
    $form[0].reset();
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.cd-date').removeClass('has-value');
    $city.prop('disabled', false);
  });
});

// مبادرة التدريب للجميع: group nomination form (logo, course date, employees from an Excel file or typed) and the quote dialog.
import $ from 'jquery';
import './courses.css';
import './initiative.css';
import './corp-modal.js';
import { enhanceSelects } from './select-menu.js';

$(function () {
  // More than this is what the Excel file is for (it also keeps the request under PHP's max_input_vars)
  var MAX_TYPED = 50;
  var MAX_FILE = 2 * 1024 * 1024;

  // ---------- Questions: every one opens / closes on its own ----------
  $('.ini-faq-q').on('click', function () {
    var open = $(this).closest('.ini-faq-item').toggleClass('is-open').hasClass('is-open');
    $(this).attr('aria-expanded', String(open));
  });

  // Shows / hides a block smoothly (the same time and curve as the questions). gap: the space the block adds in a list
  function slide(el, show, gap, done) {
    el.getAnimations().forEach(function (a) { a.cancel(); });
    if (show) el.hidden = false;
    var finish = function () { el.style.overflow = ''; if (!show) el.hidden = true; if (done) done(); };
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { finish(); return; }
    var css = getComputedStyle(el);
    var full = { height: el.offsetHeight + 'px', marginTop: css.marginTop, paddingTop: css.paddingTop, paddingBottom: css.paddingBottom, opacity: 1 };
    var none = { height: '0px', marginTop: -(gap || 0) + 'px', paddingTop: '0px', paddingBottom: '0px', opacity: 0 };
    el.style.overflow = 'hidden';
    el.animate(show ? [none, full] : [full, none], { duration: 400, easing: 'cubic-bezier(.4,0,.2,1)' }).onfinish = finish;
  }

  var $form = $('#ini-form');
  if (!$form.length) return;
  var form = $form[0];
  var $people = $('#ini-people');
  var personTemplate = document.getElementById('ini-person');
  var serial = 0;

  function showDone() { window.bootstrap.Modal.getOrCreateInstance(document.getElementById('request-done')).show(); }

  // ---------- Errors ----------
  // $box: the .ini-field / [data-field] block of the control
  function setError($box, messages) {
    messages = [].concat(messages || []);
    var $error = $box.find('.ini-error').first().empty();
    if (messages.length > 1) {
      var $list = $('<ul>').appendTo($error);
      messages.forEach(function (m) { $('<li>').text(m).appendTo($list); });
    } else {
      $error.text(messages[0] || '');
    }
    $error.prop('hidden', !messages.length);
    $box.toggleClass('is-invalid', messages.length > 0);
    $box.find('.ini-input, input').attr('aria-invalid', messages.length ? 'true' : null);
  }
  function boxOf(el) { return $(el).closest('.ini-field, [data-field]'); }

  // (the file boxes set their own message when a file is chosen)
  $form.on('input change', 'input:not([type="file"]), select', function () {
    setError(boxOf(this), []);
    $('#ini-form-error').prop('hidden', true);
  });

  // ---------- Course date ----------
  $('#ini-course').on('change', function () {
    $('#ini-course-date').val($(this).find(':selected').data('date') || '');
  });

  // ---------- File boxes (logo / Excel): choose or drop ----------
  function fileError(input) {
    var file = input.files[0];
    if (!file) return '';
    var isLogo = input.name === 'logo';
    if (isLogo ? !/^image\/(png|jpeg|webp)$/.test(file.type) : !/\.xlsx$/i.test(file.name)) {
      return isLogo ? 'يرجى اختيار صورة بصيغة PNG أو JPG أو WebP.' : 'يرجى رفع ملف Excel بصيغة xlsx.';
    }
    return file.size > MAX_FILE ? 'حجم الملف أكبر من 2 ميجابايت.' : '';
  }

  function renderFile($drop) {
    var input = $drop.find('input[type="file"]')[0];
    var file = input.files[0];
    var $text = $drop.find('[data-drop-text]');
    $text.text(file ? file.name : $text.data('empty')).prop('hidden', !file && !$text.data('empty'));
    var $icon = $drop.find('[data-drop-icon]');
    if ($icon.length) {
      var url = $icon.data('url');
      if (url) URL.revokeObjectURL(url);
      if (!$icon.data('icon')) $icon.data('icon', $icon.attr('src'));
      url = file ? URL.createObjectURL(file) : '';
      $icon.data('url', url).attr('src', url || $icon.data('icon')).toggleClass('is-preview', !!url);
    }
  }

  $form.find('[data-drop]').each(function () {
    var $drop = $(this);
    var input = $drop.find('input[type="file"]')[0];
    $(input).on('change', function () {
      var error = fileError(input);
      if (error) input.value = '';
      renderFile($drop);
      setError(boxOf(input), error ? [error] : []);
    });
    $drop.on('dragenter dragover', function (e) { e.preventDefault(); $drop.addClass('is-over'); })
      .on('dragleave drop', function () { $drop.removeClass('is-over'); })
      .on('drop', function (e) {
        e.preventDefault();
        var files = e.originalEvent.dataTransfer.files;
        if (!files.length) return;
        var one = new DataTransfer();
        one.items.add(files[0]);
        input.files = one.files;
        $(input).trigger('change');
      });
  });

  // ---------- Employees ----------
  function rows() { return $people.children(':not(.is-leaving)'); }
  function listGap() { return parseFloat(getComputedStyle($people[0]).rowGap) || 0; }

  function renumber() {
    rows().each(function (i) {
      $(this).attr('aria-label', 'الموظف ' + (i + 1)).find('[data-no]').text(i + 1);
      $(this).find('[data-name]').each(function () { this.name = 'nominees[' + i + '][' + $(this).data('name') + ']'; });
    });
    $form.find('[data-add]').prop('disabled', rows().length >= MAX_TYPED);
  }

  function addPerson(focus) {
    if (rows().length >= MAX_TYPED) return;
    var $person = $(personTemplate.content.cloneNode(true)).children();
    serial++;
    $person.find('[data-name]').each(function () {
      var id = 'ini-p' + serial + '-' + $(this).data('name');
      var $box = $(this).closest('.ini-field');
      this.id = id;
      $box.children('label').attr('for', id);
      $box.find('.ini-error').attr('id', id + '-err');
      $(this).attr('aria-describedby', id + '-err');
    });
    $people.append($person);
    enhanceSelects($person[0]);
    renumber();
    if (rows().length > 1 || $people.children().length > 1) slide($person[0], true, listGap());
    if (focus) $person.find('.ini-input').first().trigger('focus');
  }

  $form.on('click', '[data-add]', function () { addPerson(true); });
  $form.on('click', '[data-remove]', function () {
    var $person = $(this).closest('.ini-person').addClass('is-leaving');
    $person.find('input, select, button').prop('disabled', true);
    slide($person[0], false, listGap(), function () { $person.remove(); });
    if (!rows().length) addPerson(false);
    renumber();
  });

  $form.on('change', '[name="entry_method"]', function () {
    var method = this.value;
    if (method === 'manual' && !rows().length) addPerson(false);
    $form.find('[data-panel]').each(function () {
      var show = $(this).data('panel') === method;
      if (show || !this.hidden) slide(this, show);
    });
  });

  // ---------- Send ----------
  function digits(v) {
    return String(v).replace(/[٠-٩]/g, function (c) { return c.charCodeAt(0) - 0x0660; })
      .replace(/[۰-۹]/g, function (c) { return c.charCodeAt(0) - 0x06F0; }).replace(/[\s\-()+]/g, '');
  }

  // The server checks everything again; these are the same rules
  function controlError(el) {
    if (el.type === 'radio') return form.elements.entry_method.value ? '' : 'يرجى اختيار طريقة إضافة المرشحين.';
    if (el.type === 'checkbox') return el.checked ? '' : 'يرجى تأكيد صحة البيانات.';
    if (el.type === 'file') return el.files.length ? '' : (el.name === 'logo' ? 'شعار الجهة مطلوب.' : 'يرجى رفع ملف المرشحين.');
    var value = $.trim($(el).val());
    if (!value) return 'هذا الحقل مطلوب.';
    if (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) return 'البريد الإلكتروني غير صحيح.';
    if (el.type === 'tel' && !/^(00966|966)?0?5\d{8}$/.test(digits(value))) return 'رقم الجوال غير صحيح.';
    if ($(el).data('name') === 'national_id' && !/^\d{8,15}$/.test(digits(value))) return 'رقم الهوية غير صحيح.';
    return '';
  }

  function goToFirstError() {
    var box = $form.find('.is-invalid').filter(function () { return !$(this).find('.is-invalid').length; })[0];
    if (!box) return;
    var smooth = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    box.scrollIntoView({ block: 'center', inline: 'center', behavior: smooth ? 'smooth' : 'auto' });
    var control = $(box).find('.ini-input, input')[0];
    if (control) control.focus({ preventScroll: true });
  }

  function showServerErrors(errors) {
    var fileErrors = [];
    $.each(errors, function (key, messages) {
      var person = key.match(/^nominees\.(\d+)\.(\w+)$/);
      if (person && form.elements.entry_method.value === 'manual') {
        var $box = rows().eq(+person[1]).find('[data-name="' + person[2] + '"]').closest('.ini-field');
        // "الموظف 2: رقم الهوية مكرر." → the row is already clear from its place
        setError($box, [messages[0].replace(/^الموظف \d+: /, '')]);
      } else if (person) {
        fileErrors.push(messages[0]);
      } else {
        setError($form.find('[data-field="' + key + '"]'), [messages[0]]);
      }
    });
    if (fileErrors.length) {
      var shown = fileErrors.slice(0, 10);
      if (fileErrors.length > shown.length) shown.push('و' + (fileErrors.length - shown.length) + ' أخطاء أخرى في الملف.');
      setError($form.find('[data-field="nominees_file"]'), shown);
    }
  }

  function resetForm() {
    form.reset();
    $people.empty();
    $form.find('[data-panel]').prop('hidden', true);
    $form.find('[data-drop]').each(function () { renderFile($(this)); });
    $form.find('.is-invalid').each(function () { setError($(this), []); });
  }

  $form.on('submit', function (e) {
    e.preventDefault();
    var method = form.elements.entry_method.value;
    var ok = true;
    $form.find('input, select').not('[type="hidden"], [readonly], :disabled').each(function () {
      var panel = $(this).closest('[data-panel]').data('panel');
      if (panel && panel !== method) return;
      var error = controlError(this);
      if (error) { ok = false; setError(boxOf(this), [error]); }
    });
    if (!ok) { goToFirstError(); return; }

    var data = new FormData(form);
    // only the chosen way is sent
    if (method === 'file') {
      Array.from(data.keys()).forEach(function (k) { if (k.indexOf('nominees[') === 0) data.delete(k); });
    } else {
      data.delete('nominees_file');
    }

    var $submit = $form.find('.ini-submit').prop('disabled', true);
    $.ajax({ url: form.action, method: 'POST', data: data, dataType: 'json', processData: false, contentType: false })
      .done(function (res) {
        resetForm();
        // a new coordinator goes on to create the account password; otherwise the "sent" message
        if (res && res.next) window.location.assign(res.next); else showDone();
      })
      .fail(function (xhr) {
        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
          showServerErrors(xhr.responseJSON.errors);
          goToFirstError();
          return;
        }
        var text = xhr.status === 419 ? 'انتهت صلاحية الصفحة. يرجى تحديثها ثم إعادة الإرسال.'
          : xhr.status === 413 ? 'حجم الملفات أكبر من المسموح.'
            : xhr.status === 429 ? 'محاولات كثيرة. يرجى الانتظار دقيقة ثم إعادة المحاولة.'
              : 'تعذّر إرسال الترشيح. يرجى المحاولة مرة أخرى.';
        $('#ini-form-error').text(text).prop('hidden', false);
      })
      .always(function () { $submit.prop('disabled', false); });
  });
});

// لوحة المنسق: mobile side menu drawer, mobile user popover, accordion rows, filter auto-submit, coming-soon notices
import $ from 'jquery';
import './coordinator-dashboard.css';

$(function () {
  // ---------- Mobile Drawer (Figma 4489:22589) ----------
  var $drawer = $('#cd-drawer');
  var $backdrop = $('#cd-drawer-backdrop');
  var $openBtn = $('#cd-drawer-open');
  var $body = $('body');

  function setDrawerOpen(open) {
    if (!$drawer.length || !$backdrop.length || !$openBtn.length) return;
    $openBtn.attr('aria-expanded', String(open));
    $drawer.attr('aria-hidden', String(!open));
    $body.toggleClass('is-drawer-open', open);

    if (open) {
      $backdrop.prop('hidden', false);
      window.requestAnimationFrame(function () {
        $backdrop.addClass('is-open');
        $drawer.addClass('is-open');
      });
    } else {
      $backdrop.removeClass('is-open');
      $drawer.removeClass('is-open');
      window.setTimeout(function () {
        if (!$drawer.hasClass('is-open')) {
          $backdrop.prop('hidden', true);
        }
      }, 240);
    }
  }

  $openBtn.on('click', function () {
    setDrawerOpen(!$drawer.hasClass('is-open'));
  });

  $backdrop.on('click', function () {
    setDrawerOpen(false);
  });

  // ---------- Mobile User Popover ----------
  var $userBtn = $('#cd-mobile-user-btn');
  var $userPop = $('#cd-mobile-user-pop');

  function setUserPop(open) {
    if (!$userBtn.length || !$userPop.length) return;
    $userBtn.attr('aria-expanded', String(open));
    $userPop.prop('hidden', !open);
  }

  $userBtn.on('click', function (e) {
    e.stopPropagation();
    setUserPop($userPop.prop('hidden'));
  });

  $(document).on('click', function (e) {
    if ($userPop.length && !$userPop.prop('hidden') && !$(e.target).closest('#cd-mobile-user-pop, #cd-mobile-user-btn').length) {
      setUserPop(false);
    }
  });

  $(document).on('keydown', function (e) {
    if (e.key === 'Escape') {
      setDrawerOpen(false);
      setUserPop(false);
    }
  });

  // ---------- Mobile Table Accordions ----------
  $(document).on('click', '[data-accordion-toggle]', function () {
    var $btn = $(this);
    var $row = $btn.closest('[data-accordion-row]');
    var $panel = $row.find('[data-accordion-panel]').first();
    if (!$row.length || !$panel.length) return;

    var nextOpen = $btn.attr('aria-expanded') !== 'true';
    $btn.attr('aria-expanded', String(nextOpen));
    $row.toggleClass('is-open', nextOpen);
    $panel.prop('hidden', !nextOpen);
  });

  // ---------- Status Filter Auto-Submit ----------
  $('[data-auto-submit]').on('change', 'select', function () {
    $(this).closest('form').trigger('submit');
  });

  // ---------- Upcoming Sections Toast ----------
  var $toast = $('#cd-toast');
  var toastTimer = null;

  function showToast(msg) {
    if (!$toast.length) return;
    $toast.text(msg).prop('hidden', false);
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(function () {
      $toast.prop('hidden', true);
    }, 2800);
  }

  $(document).on('click', '[data-coming-soon]', function (e) {
    var $link = $(this);
    var label = $link.data('coming-soon') || '';
    var href = $link.attr('href') || '';
    if (href.indexOf('#') === 0 || href.indexOf('#latest-courses') !== -1) {
      e.preventDefault();
      setDrawerOpen(false);
      showToast('صفحة «' + label + '» قيد الإعداد وستُتاح قريبًا');
    }
  });
});

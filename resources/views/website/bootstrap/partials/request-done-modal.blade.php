{{-- "تم إرسال طلبكم بنجاح!" (Figma 4422:18539 desktop / 4422:18564 phone): shown after a quote request or a group nomination is saved --}}
@php $ii = '/assets/website/icons/initiative'; @endphp
<div class="modal fade rq-done" id="request-done" tabindex="-1" aria-labelledby="request-done-t" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <button type="button" class="rq-done-close" data-bs-dismiss="modal" aria-label="إغلاق"><img src="{{ $ii }}/close.svg" alt="" aria-hidden="true" /></button>
      <span class="rq-done-ico"><i><img src="{{ $ii }}/success.svg" alt="" aria-hidden="true" /></i></span>
      <h2 id="request-done-t">تم إرسال طلبكم بنجاح!</h2>
      <p>سيتم مراجعة طلبكم من قبل الإدارة وسنوافيكم <br>بآخر المستجدات عبر البريد الإلكتروني.</p>
      <a href="{{ route('home') }}" class="rq-done-btn"><img src="{{ $ii }}/home.svg" alt="" aria-hidden="true" /><span>العودة إلى الرئيسية</span></a>
    </div>
  </div>
</div>

@extends('layouts.site-app') @section('sitecontent')
<section class="headerbg headerbg-inner">
    <div class="container">
        <div class="header">
            @include('partials.site.header-menu')
        </div>
        <div class="inner-heading">Payment</div>
    </div>
</section>
<section class="aboutbg">
    <div class="container">
        @if(Session()->has('ndc_id'))
            <script src="https://test.oppwa.com/v1/paymentWidgets.js?checkoutId={{Session()->get('ndc_id')}}"></script>
            <form action="{{url('do-confirm-payment/')}}/{{$order_id}}" class="paymentWidgets" data-brands="VISA MASTER MADA"></form>
        @endif
    </div>
</section>
<footer class="footer">
    @include('partials.site.footer')
</footer>
<!-- END: Content-->
@endsection
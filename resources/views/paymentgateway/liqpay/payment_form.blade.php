@extends('layouts.site-app')
@section('sitecontent')

<div class="container">
    <h2>Payment with LiqPay</h2>
    <div class="liqpay-payment-form text-center">
        {!! $form !!}
    </div>
</div>

@endsection

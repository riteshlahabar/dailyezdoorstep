@extends('layouts.app')
@section('content')
<style>
    .publisbnt { margin-top: 22px;}
</style>
<!-- BEGIN: Content-->
<div class="app-content content ">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>
    <div class="content-wrapper container-xxl p-0">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-start mb-0">{{__('lang.admin_menu_orders')}}</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{!! route('dashboard')!!}">{{__('lang.admin_menu_dashboard')}}</a></li>
                                <li class="breadcrumb-item"><a href="{!! route('orders.index') !!}">{{__('lang.admin_menu_orders_list')}}</a></li>
                                <li class="breadcrumb-item active">{{__('lang.admin_order_detail')}}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-header-right text-md-end col-md-3 col-12 d-md-block">
                <div class="mb-1 breadcrumb-right">
                    <a class="btn btn-icon btn-outline-secondary" href="{!! url('admin/orders') !!}">
                        <i data-feather="arrow-left" class="me-25"></i>
                        <span>{{__('lang.back_button')}}</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="content-body">
            <div class="row match-height">
                <div class="col-lg-4 col-md-6 col-12">
                    @include('orders.order-info')
                </div>
                <div class="col-lg-4 col-md-6 col-12">
                    @include('orders.order-address')
                </div>
                <div class="col-lg-4 col-md-6 col-12">
                    @include('orders.order-user-info')
                </div>
            </div>
            <div class="row match-height">
                <div class="col-xl-12 col-md-6 col-12">
                    <div class="card card-statistics">
                        <div class="card-body statistics-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-1">
                                        <label class="form-label" for="username">{{__('lang.admin_order_status')}}</label>
                                        <input type="text" class="form-control" placeholder="{{__('lang.admin_order_status')}}" value="{{$data->order_status->status}}" name="order_status_id" id="order_status_id" readonly/>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row match-height">
                <div class="col-xl-12 col-md-6 col-12">
                    @include('orders.order-products')
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END: Content-->
@endsection

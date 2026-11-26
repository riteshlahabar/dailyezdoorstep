@extends('layouts.app')
@section('content')

<div class="app-content content ">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>
    <div class="content-wrapper container-xxl p-0">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-start mb-0">{{__('lang.admin_check_update')}}</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{!! route('dashboard')!!}">{{__('lang.admin_menu_dashboard')}}</a>
                                </li>
                                <li class="breadcrumb-item active">{{__('lang.admin_check_update_list')}}
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

<div class="card mb-4">
    <h5 class="card-header">{{__('lang.admin_check_update')}}</h5>
    <div class="card-body">
      <h6 class="fw-semibold mb-3">{{__('lang.admin_check_update_subtitle')}}</h6>
      <p class="w-50">
        {{__('lang.admin_check_update_description')}}
      </p>
      <p class="w-50 required text-danger">
        {{__('lang.admin_note')}} : {{__('lang.admin_check_update_note')}}
      </p>
      @if(setting('website_updates')==true)
        <a href="{{url('update-website')}}" class="btn btn-primary mt-2">
            {{__('lang.admin_update_website')}}
        </a>
      @endif
    </div>
</div>

        
    </div>
</div>
@endsection
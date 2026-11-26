@extends('layouts.site-app')
@section('sitecontent')
<section class="headerbg headerbg-inner">
    <div class="container">
        <div class="header">
            @include('partials.site.header-menu')
        </div>
        <div class="inner-heading">{{__('lang.create_your_account')}}</div>
    </div>
</section>

<section class="loginbg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="loginform">
                    <form>
                        <div class="row">
                            <div class="form-group col-md-12">
                                <span><img src="{{asset('site-assets/images/name-icon.png')}}" /></span>
                                <input type="text" class="form-control" placeholder="{{__('lang.placeholder_your_name')}}" />
                            </div>

                            <div class="form-group col-md-12">
                                <span><img src="{{asset('site-assets/images/mob-icon.png')}}" /></span>
                                <input type="text" class="form-control" placeholder="{{__('lang.placeholder_mobile_num')}}" />
                            </div>

                            <div class="form-group col-md-12">
                                <span><img src="{{asset('site-assets/images/password-icon.png')}}" /></span>
                                <input type="password" class="form-control" placeholder="{{__('lang.password')}}" />
                            </div>

                            <div class="form-group col-md-12">
                                <button class="submit-btn text-uppercase"><img src="{{asset('site-assets/images/arrowright.png')}}" /> {{__('lang.create_your_account')}}</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="createacc"><a href="#">{{__('lang.sign_in_title')}}</a></div>
            </div>
        </div>
    </div>
</section>
<footer class="footer">
    @include('partials.site.footer')
</footer>
@endsection
@extends('layouts.site-app') @section('sitecontent')
<section class="headerbg headerbg-inner">
    <div class="container">
        <div class="header">
            @include('partials.site.header-menu')
        </div>
        <div class="inner-heading">{{__('lang.account_deletion_title')}}</div>
    </div>
</section>
<section class="aboutbg">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="about-content">
                    <h1>{{$data->page_title ?? __('lang.account_deletion_title')}}</h1>
                    <div class="about-content-inner">
                        <p><?php echo $data->description ?? ''; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<footer class="footer">
    @include('partials.site.footer')
</footer>
<!-- END: Content-->
@endsection
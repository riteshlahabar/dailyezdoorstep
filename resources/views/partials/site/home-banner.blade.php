<div class="banner-bg">
    <div id="demo" class="carousel slide" data-ride="carousel">
        <ul class="carousel-indicators">
            <?php $i =0; ?>
            @foreach($banners as $banner)
                <li data-target="#demo" data-slide-to="<?php echo $i; ?>" class=" <?php if($i==0){ ?>active <?php } ?>"></li><?php $i++; ?>
            @endforeach
        </ul>
        <div class="carousel-inner">
            <?php $i =0; ?>
            @foreach($banners as $banner) <?php $i++; ?>
            <div class="carousel-item <?php if($i==1){ ?>active <?php } ?>">
                <div class="banner-img"><img src="{{asset('app-assets/images/banners/'.$banner->image)}}" alt="{{$banner->title}}" onerror="this.onerror=null;this.src=`{{ asset('uploads/banner-image.jpg') }}`" style="width: 100%"/></div>
                <div class="banner-content">
                    <!-- <h1>{{$banner->title}}</h1> -->
                    <!-- <p>{{$banner->sub_title}}</p> -->
                    <!-- <a href="#populargoods">{{__('lang.home_product_banner_order_now_button')}} <img src="{{asset('site-assets/images/arrowright.png')}}" alt="{{$banner->title}}"></a> -->
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
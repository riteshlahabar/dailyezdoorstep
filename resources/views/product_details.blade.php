@extends('layouts.site-app')
@section('sitecontent')

<style>
    .headerbg {
        background: #ebeff5;        
        margin-bottom: 15px;
    }
    
    .product-details-container {
        padding: 20px 0 40px 0;
        background: #fff;
    }
    
    .breadcrumb-nav {
        font-size: 14px;
        color: #565959;
        margin-bottom: 30px;
        padding-top: 20px;
    }
    
    .breadcrumb-nav a {
        color: #007185;
        text-decoration: none;
    }
    
    .breadcrumb-nav a:hover {
        color: #C7511F;
        text-decoration: underline;
    }
    
    .product-image-section {
        position: relative;
    }
    
    .main-product-image {
        width: 100%;
        max-height: 500px;
        object-fit: contain;
        border: 1px solid #ddd;
        padding: 20px;
        background: #fff;
        border-radius: 8px;
    }
    
    .product-thumbnails {
        display: flex;
        gap: 10px;
        margin-top: 15px;
        overflow-x: auto;
    }
    
    .product-thumbnails img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border: 2px solid #ddd;
        cursor: pointer;
        border-radius: 4px;
        transition: all 0.3s;
    }
    
    .product-thumbnails img:hover,
    .product-thumbnails img.active {
        border-color: #C7511F;
        box-shadow: 0 0 5px rgba(0,0,0,0.3);
    }
    
    .product-info-section {
        padding-left: 30px;
    }
    
    .product-title {
        font-size: 24px;
        font-weight: 400;
        line-height: 32px;
        margin-bottom: 20px;
        color: #0F1111;
    }
    
    .product-price-section {
        margin: 20px 0;
        padding: 15px 0;
        border-top: 1px solid #ddd;
        border-bottom: 1px solid #ddd;
    }
    
    .discount-percentage {
        color: #CC0C39;
        font-size: 28px;
        font-weight: 400;
        margin-right: 10px;
    }
    
    .current-price {
        font-size: 28px;
        color: #0F1111;
        font-weight: 400;
    }
    
    .price-symbol {
        font-size: 18px;
        vertical-align: top;
        margin-right: 2px;
    }
    
    .original-price {
        color: #565959;
        font-size: 14px;
        margin-top: 5px;
    }
    
    .original-price .mrp-label {
        text-decoration: none;
    }
    
    .original-price .strike-price {
        text-decoration: line-through;
        margin-left: 5px;
    }
    
    .tax-info {
        color: #565959;
        font-size: 14px;
        margin-top: 5px;
    }
    
    .product-description-section {
        margin: 20px 0;
        padding: 20px;
        background: #F7F8F8;
        border-radius: 8px;
    }
    
    .product-description-section h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 10px;
        color: #0F1111;
    }
    
    .product-description-section p {
        font-size: 14px;
        line-height: 1.6;
        color: #0F1111;
        margin: 0;
    }
    
    .in-stock {
        color: #007600;
        font-size: 18px;
        font-weight: 400;
        margin: 15px 0;
    }
    
    .quantity-section {
        margin: 20px 0;
    }
    
    .quantity-section label {
        display: block;
        font-weight: 700;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .quantity-select {
        padding: 8px 30px 8px 10px;
        border: 1px solid #888C8C;
        border-radius: 8px;
        background: #F0F2F2;
        font-size: 14px;
        cursor: pointer;
    }
    
    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 20px;
    }
    
    .btn-add-cart {
        background: #FFD814;
        border: 1px solid #FCD200;
        border-radius: 20px;
        padding: 12px;
        font-size: 14px;
        color: #0F1111;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: 400;
        text-align: center;
        text-decoration: none;
        display: block;
    }
    
    .btn-add-cart:hover {
        background: #F7CA00;
        color: #0F1111;
        text-decoration: none;
    }
    
    .btn-buy-now {
        background: #FFA41C;
        border: 1px solid #FF8F00;
        border-radius: 20px;
        padding: 12px;
        font-size: 14px;
        color: #0F1111;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: 400;
    }
    
    .btn-buy-now:hover {
        background: #FA8900;
    }
    
    .btn-disabled {
        background: #e7e9ec;
        cursor: not-allowed;
        opacity: 0.6;
    }
    
    @media (max-width: 768px) {
        .product-info-section {
            padding-left: 0;
            margin-top: 20px;
        }
        
        .product-title {
            font-size: 20px;
            line-height: 28px;
        }
        
        .breadcrumb-nav {
            padding-top: 10px;
            margin-bottom: 20px;
        }
    }
</style>

<!-- Header Section with Menu -->
<section class="headerbg">
    <div class="header header-padding">
        @include('partials.site.header-menu')
    </div>
</section>

<!-- Product Details Section -->
<section class="product-details-container">
    <div class="container">
        <!-- Breadcrumb Navigation -->
        <nav class="breadcrumb-nav">
            <a href="{{url('/')}}">Home</a> › 
            <a href="{{url('/')}}#populargoods">Products</a> › 
            <span>{{$product->name}}</span>
        </nav>
        
        <div class="row">
            <!-- Left Section - Product Images -->
            <div class="col-md-6">
                <div class="product-image-section">
                    <img src="{{asset('app-assets/images/products')}}/{{$product->image}}" 
                         alt="{{$product->name}}" 
                         class="main-product-image" 
                         id="mainImage"
                         onerror="this.src='{{asset('app-assets/images/no-image.png')}}';">
                    
                    @if($product->images && count($product->images) > 0)
                    <div class="product-thumbnails">
                        <img src="{{asset('app-assets/images/products')}}/{{$product->image}}" 
                             alt="{{$product->name}}" 
                             class="thumbnail-img active"
                             onclick="changeMainImage(this)">
                        @foreach($product->images as $image)
                        <img src="{{asset('app-assets/images/products')}}/{{$image->image}}" 
                             alt="{{$product->name}}" 
                             class="thumbnail-img"
                             onclick="changeMainImage(this)">
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Right Section - Product Info -->
            <div class="col-md-6">
                <div class="product-info-section">
                    <!-- Product Title -->
                    <h1 class="product-title">{{$product->name}}</h1>
                    
                    <!-- Price Section -->
                    <div class="product-price-section">
                        @if($product->discount_price > 0)
                        <?php
                            $discount_percent = round((($product->price - $product->discount_price) / $product->price) * 100);
                        ?>
                        <span class="discount-percentage">-{{$discount_percent}}%</span>
                        <span class="current-price">
                            {{\Helpers::currency($product->discount_price)}}
                        </span>
                        <div class="original-price">
                            <span class="mrp-label">M.R.P.:</span>
                            <span class="strike-price">{{\Helpers::currency($product->price)}}</span>
                        </div>
                        @else
                        <span class="current-price">
                            {{\Helpers::currency($product->price)}}
                        </span>
                        @endif
                        <div class="tax-info">Inclusive of all taxes</div>
                    </div>
                    
                    <!-- Product Description -->
                    <div class="product-description-section">
                        <h3>Product Description</h3>
                        <p>{!! nl2br(e($product->description)) !!}</p>
                    </div>
                    
                    <!-- Stock Status -->
                    @if($product->stock > 0)
                    <div class="in-stock">In Stock</div>
                    @endif
                    
                    <!-- Quantity Selection -->
                    <div class="quantity-section">
                        <label for="quantity">Quantity:</label>
                        <select class="quantity-select" id="quantity">
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{$i}}">{{$i}}</option>
                            @endfor
                        </select>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        @if($in_cart)
                            <button class="btn-add-cart btn-disabled" disabled>
                                Already in Cart
                            </button>
                        @else
                            <button class="btn-add-cart" onclick="showProductModal({{$product->id}})">
                                Add to Cart
                            </button>
                        @endif
                        
                        <button class="btn-buy-now" onclick="buyNow({{$product->id}})">
                            Buy Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Include Modal -->
@include('index_product_popup')

<!-- Footer -->
<footer class="footer">
    @include('partials.site.footer')
</footer>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Change main image on thumbnail click
function changeMainImage(element) {
    document.getElementById('mainImage').src = element.src;
    document.querySelectorAll('.thumbnail-img').forEach(img => {
        img.classList.remove('active');
    });
    element.classList.add('active');
}

// Show product modal
function showProductModal(productId) {
    @guest
        window.location.href = "{{url('signin')}}";
        return;
    @endguest
    
    $('#main_script').remove();
    var url = "{{ url('products/get-product-details') }}";
    $.ajax({
        url: url,
        method: 'GET',
        data: { id: productId },
        success: function(data) {
            if (data.status == 'success'){
                $('#productModal').html(data.html);
                $('#productModal').modal('show');
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: data.message,
                    confirmButtonText: "OK",
                });
            }
        },
        error: function(xhr, status, error) {
            Swal.fire({
                title: 'Error!',
                text: 'Something went wrong.',
                confirmButtonText: "OK",
            });
        }
    });
}

// Buy Now
function buyNow(productId) {
    @guest
        window.location.href = "{{url('signin')}}";
        return;
    @endguest
    
    showProductModal(productId);
}
</script>

@endsection

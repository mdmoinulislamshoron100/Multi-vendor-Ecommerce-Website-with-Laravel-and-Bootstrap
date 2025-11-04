@extends('layout.app')

@section('title')
    AuroShop- home
@endsection

@section('content')

    <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">


            @forelse ($carousels as $carousel)
                <div class="carousel-item active">
                    <img src="{{asset($carousel->banner_image)}}" class="d-block w-100 carousel-img" alt="{{$carousel->alt_text}}">
                </div>
            @empty
                <div class="carousel-item active">
                    <img src="{{asset('banner_images/default.png')}}" class="d-block w-100 carousel-img" alt="banner">
                </div>
            @endforelse


        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>


    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center h-100 mb-2">
            <h4 class="mb-0 text-secondary">Latest Products</h4>
            <a href="{{ route('latest.products') }}" class="btn btn-sm btn-viewAll rounded-pill">View All</a>
        </div>

        <div class="row g-3">

            @foreach ($latestProducts as $latestProduct)
                
            <div class="col-lg-3 col-md-4 col-sm-6 col-12" data-aos="fade-up" data-aos-offset="20" data-aos-delay="50">
                <div class="card h-100 shadow-sm">


                    <div class="flip-single position-relative" style="width: 100%; display:inline-block;">
                        <a href="{{ route('product.details', ['category'=>$latestProduct->category->slug, 'subcategory'=>$latestProduct->subcategory->slug, 'productSlug'=>$latestProduct->slug]) }}">
                            <img src="{{ $latestProduct->product_image ? asset('storage/'.$latestProduct->product_image) : asset('product/default_product_image.png') }}" class="card-img-top" alt="{{ $latestProduct->title }}">

                            @if($latestProduct->discount)
                                <span style="position:absolute;top:10px;right:10px;background:red;color:white;padding:5px 10px;font-size:14px;font-weight:bold;border-radius:5px;">
                                    -{{$latestProduct->discount}}%
                                </span>
                            @endif
                        </a>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <a class="card-text text-center text-decoration-none text-secondary" href="{{ route('subcategory.show', ['categorySlug'=>$latestProduct->category->slug, 'subcategorySlug'=>$latestProduct->subcategory->slug]) }}">
                            {{$latestProduct->subcategory->name}} {{ $latestProduct->category->name }}
                        </a>
                        <a href="{{ route('product.details', ['category'=>$latestProduct->category->slug, 'subcategory'=>$latestProduct->subcategory->slug, 'productSlug'=>$latestProduct->slug]) }}" class="text-body fs-6 fw-semibold text-decoration-none link-primary">
                            {{ $latestProduct->title }}
                        </a>

                        <div class="card-text d-flex flex-wrap align-items-center gap-1">
                            <strong>Price:</strong>
                            <span class="text-success">${{ $latestProduct->price }}</span>
                            @if ($latestProduct->old_price)
                                <del class="text-muted">${{ $latestProduct->old_price }}</del>
                            @endif
                        </div>

                        @if($latestProduct->warranty)
                            <div class="card-text d-flex align-items-center gap-1 mt-0">
                                <strong>Warranty:</strong>
                                <span class="text-success">{{ $latestProduct->warranty }}</span>
                            </div>
                        @endif

                        <div class="card-text mt-2">
                            @if($latestProduct->quantity > 0)
                                <span class="badge bg-success">In Stock</span>
                            @else
                                <span class="badge bg-danger">Out of Stock</span>
                            @endif
                        </div>
                        
                        <div class="mt-3">
                        <button class="btn btn-custom mt-auto rounded-pill w-100 add-to-cart"
                                data-id="{{ $latestProduct->id }}">
                            Add to Cart
                        </button>
                        </div>


                    </div>
                </div>
            </div>

            @endforeach

        </div>
    </div>

@endsection


@push('style')
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css" rel="stylesheet">    
@endpush


@push('script')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>
    <script src="{{ asset('assets/sweetalert.js') }}"></script>
    <script>
        AOS.init({
            duration: 500,
            easing: 'ease-in-out',
            once: true,
            offset: 40,
        });
        $(document).ready(function(){
            
            $('.add-to-cart').click(function() {
                let productId = $(this).data('id');
                let quantity = $(this).siblings('.quantity-group').find('#quantityInput').val()|| 1;

                $.ajax({
                    url: '{{ route("cart.add") }}',
                    type: 'POST',
                    data: {
                        product_id: productId,
                        quantity: quantity
                    },
                    success: function(response) {
                        if(response.status == 'success'){
                            showSuccess(response.message);
                            $('.cart-badge').text(response.cart_count);
                        }else{
                            showError(response.message)
                        }
                    },
                    error: function(xhr) {
                        showError(xhr.responseJSON?.message || "Something went wrong!");
                        console.log(xhr.responseText);
                    }
                });
            });

        });
    </script>
@endpush
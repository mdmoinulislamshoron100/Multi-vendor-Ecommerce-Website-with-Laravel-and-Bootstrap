@extends('layout.app')

@section('title')
    AuroShop- {{$category->name}}
@endsection

@section('content')


<div class="container mt-5">
    <div class="mb-5 text-center">
        <h2 class="mb-0 text-secondary"><i class="fa-solid fa-layer-group"></i> {{$category->name}}</h2>
    </div>

    <div class="row g-3">

        @forelse ($products as $product)

        <div class="col-lg-3 col-md-4 col-sm-6 col-12" data-aos="fade-up" data-aos-offset="20" data-aos-delay="50">
            <div class="card h-100 shadow-sm">

                <div class="flip-single position-relative" style="width: 100%; display:inline-block;">
                    <a href="{{ route('product.details', ['category'=>$category->slug, 'subcategory'=>$product->subcategory->slug, 'productSlug'=>$product->slug]) }}">
                        <img src="{{ $product->product_image ? asset('storage/'.$product->product_image) : asset('product/default_product_image.png') }}" class="card-img-top" alt="{{ $product->title }}">

                        @if($product->discount)
                            <span style="position:absolute;top:10px;right:10px;background:red;color:white;padding:5px 10px;font-size:14px;font-weight:bold;border-radius:5px;">
                                -{{$product->discount}}%
                            </span>
                        @endif
                    </a>
                </div>

                <div class="card-body d-flex flex-column">
                    <a class="card-text text-center text-decoration-none text-secondary" href="{{ route('subcategory.show', ['categorySlug'=>$category->slug, 'subcategorySlug'=>$product->subcategory->slug]) }}">
                        {{$product->subcategory->name}} {{ $category->name }}
                    </a>
                    <a href="{{ route('product.details', ['category'=>$category->slug, 'subcategory'=>$product->subcategory->slug, 'productSlug'=>$product->slug]) }}" class="text-body fs-6 fw-semibold text-decoration-none link-primary">
                        {{ $product->title }}
                    </a>

                    <div class="card-text d-flex flex-wrap align-items-center gap-1">
                        <strong>Price:</strong>
                        <span class="text-success">${{ $product->price }}</span>
                        @if ($product->old_price)
                            <del class="text-muted">${{ $product->old_price }}</del>
                        @endif
                    </div>

                    @if($product->warranty)
                        <div class="card-text d-flex align-items-center gap-1 mt-0">
                            <strong>Warranty:</strong>
                            <span class="text-success">{{ $product->warranty }}</span>
                        </div>
                    @endif

                    <div class="card-text mt-2">
                        @if($product->quantity > 0)
                            <span class="badge bg-success">In Stock</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </div>
                    
                    <div class="mt-3">
                        <button class="btn btn-custom mt-auto rounded-pill w-100 add-to-cart"
                                data-id="{{ $product->id }}">
                            Add to Cart
                        </button>
                    </div>


                </div>
            </div>
        </div> 

        @empty

        <h3 class="text-center">No product founds in this <span class="text-danger">{{ $category->name }}</span> category</h3>
            
        @endforelse
                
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
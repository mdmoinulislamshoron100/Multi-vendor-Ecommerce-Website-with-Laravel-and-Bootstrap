@extends('layout.app')

@section('title')
    AuroShop- {{$product->title}}
@endsection

@section('content')


<div class="container mt-5">
    <div class="mb-5 text-center">
        <h2 class="mb-0 text-secondary"><i class="fa-solid fa-box-open me-2"></i>{{ $subcategory->name }} {{ $category->name }} Product Details</h2>
    </div>

    <div class="row align-items-center g-4">
        <div class="col-lg-6 col-md-12">
            <div class="product-card">
            <div class="product-image">
                <img src="{{ $product->product_image ? asset('storage/'.$product->product_image) : asset('product/default_product_image.png') }}" id="mainImage" class="card-img-top" alt="{{ $product->title }}">
            </div>
            </div>
        </div>

        <div class="col-lg-6 col-md-12">
            <div class="product-info">
            <h3> {{ $product->title }} </h3>
            <div class="rating mb-2">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-half"></i>
                <i class="bi bi-star"></i>
                <span class="text-muted">(4.3/5 from 2,356 reviews)</span>
            </div>

            <p>
                <span class="price">${{$product->price}}</span>
                @if ($product->old_price)
                    <span class="old-price">${{$product->old_price}}</span>
                @endif
            </p>

            @if($product->quantity > 0)
                <p class="badge bg-success">In Stock</p>
            @else
                <p class="badge bg-danger">Out of Stock</p>
            @endif

            <div class="d-flex align-items-center my-3">

                <div class="input-group quantity-group me-3" style="width: 140px;">
                    <button class="btn btn-sm btn-minus" type="button">−</button>
                    <input type="number" id="quantityInput" class="form-control text-center border-0 fw-semibold" value="1" min="1" disabled>
                    <button class="btn btn-sm btn-plus" type="button">+</button>
                </div>

                <button class="btn btn-cart add-to-cart me-2 d-flex align-items-center" data-id="{{ $product->id }}">
                    <i class="bi bi-cart-fill me-2"></i> Add to Cart
                </button>

            </div>

            <div class="product-description">
                <h5>Description</h5>
                <p> {{ $product->description }} </p>
            </div>

            <ul class="list-unstyled">
                @if ($product->brand->name)
                    <li><strong>Brand:</strong> {{ $product->brand->name }} </li>
                @endif
                @if ($product->model)
                    <li><strong>Model:</strong> {{ $product->model }} </li>
                @endif
                @if ($product->warranty)
                    <li><strong>Warranty:</strong> {{ $product->warranty }} </li>
                @endif
            </ul>

            </div>
        </div>

        @if ($product->additional_description)
            <div class="col-12">
                <h3>Product Description : </h3>
                <p>{{ $product->additional_description }}</p>

            </div>  
        @endif

        <div class="d-flex justify-content-between align-items-center h-100 mb-1">
            <h4 class="mb-0 text-secondary">Related Products</h4>
            <a href="{{ route('subcategory.show', ['categorySlug'=>$category->slug, 'subcategorySlug'=>$subcategory->slug]) }}" class="btn btn-sm btn-viewAll rounded-pill">View All</a>
        </div>


        <div class="row g-3 mb-5">

        @forelse ($relProducts as $relProduct)

        <div class="col-lg-3 col-md-4 col-sm-6 col-12" data-aos="fade-up" data-aos-offset="20" data-aos-delay="50">
            <div class="card h-100 shadow-sm">

                <div class="flip-single position-relative" style="width: 100%; display:inline-block;">
                    <a href="{{ route('product.details', ['category'=>$category->slug, 'subcategory'=>$subcategory->slug, 'productSlug'=>$relProduct->slug]) }}">
                        <img src="{{ $relProduct->product_image ? asset('storage/'.$relProduct->product_image) : asset('product/default_product_image.png') }}" class="card-img-top" alt="{{ $relProduct->title }}">

                        @if($relProduct->discount)
                            <span style="position:absolute;top:10px;right:10px;background:red;color:white;padding:5px 10px;font-size:14px;font-weight:bold;border-radius:5px;">
                                -{{$relProduct->discount}}%
                            </span>
                        @endif
                    </a>
                </div>

                <div class="card-body d-flex flex-column">
                    <a class="card-text text-center text-decoration-none text-secondary" href="{{ route('category.show', ['categorySlug'=>$category->slug]) }}">
                        More {{ $category->name }}
                    </a>
                    <a href="{{ route('product.details', ['category'=>$category->slug, 'subcategory'=>$subcategory->slug, 'productSlug'=>$relProduct->slug]) }}" class="text-body fs-6 fw-semibold text-decoration-none link-primary">
                        {{ $relProduct->title }}
                    </a>

                    <div class="card-text d-flex flex-wrap align-items-center gap-1">
                        <strong>Price:</strong>
                        <span class="text-success">${{ $relProduct->price }}</span>
                        @if ($relProduct->old_price)
                            <del class="text-muted">${{ $relProduct->old_price }}</del>
                        @endif
                    </div>

                    @if($relProduct->warranty)
                        <div class="card-text d-flex align-items-center gap-1 mt-0">
                            <strong>Warranty:</strong>
                            <span class="text-success">{{ $relProduct->warranty }}</span>
                        </div>
                    @endif

                    <div class="card-text mt-2">
                        @if($relProduct->quantity > 0)
                            <span class="badge bg-success">In Stock</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </div>
                    
                    <div class="mt-3">
                        <button class="btn btn-custom mt-auto rounded-pill w-100 add-to-cart"
                                data-id="{{ $relProduct->id }}">
                            Add to Cart
                        </button>
                    </div>

                </div>
            </div>
        </div> 

        @empty

        <h3 class="text-center">No Related products founds in this <span class="text-danger">{{ $subcategory->name }}</span> subcategory</h3>
            
        @endforelse

        </div>


        <hr class="mt-5"/>
        <div class="container my-5">
        <p class="fs-4 fw-bold text-dark mb-4">02 Reviews</p>

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body">
            <div class="d-flex align-items-center mb-2">
                <img src="https://i.pravatar.cc/50?img=1" class="rounded-circle me-3" alt="User" width="50" height="50">
                <div>
                <h6 class="mb-0 fw-semibold">John Doe</h6>
                <small class="text-muted">Reviewed on Oct 5, 2025</small>
                </div>
            </div>

            <div class="rating mb-2">
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star text-warning"></i>
            </div>

            <p class="text-secondary">
                Great sound quality and very comfortable to wear. Battery life is impressive too.
                I’ve been using it for a week and it performs as expected.
            </p>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mb-5">
            <div class="card-body">
            <div class="d-flex align-items-center mb-2">
                <img src="https://i.pravatar.cc/50?img=2" class="rounded-circle me-3" alt="User" width="50" height="50">
                <div>
                <h6 class="mb-0 fw-semibold">Sarah Ali</h6>
                <small class="text-muted">Reviewed on Oct 3, 2025</small>
                </div>
            </div>

            <div class="rating mb-2">
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-half text-warning"></i>
                <i class="bi bi-star text-warning"></i>
            </div>

            <p class="text-secondary">
                Sound quality is good but the noise cancellation could be better. 
                Still, worth the price and delivered quickly.
            </p>
            </div>
        </div>

        <div class="card border-0 shadow-lg rounded-4">
            <div class="card-body">
            <h5 class="fw-bold mb-3 text-secondary">Write a Review</h5>

            <form>
                <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Your Name</label>
                    <input type="text" class="form-control rounded-3" placeholder="Enter your name">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Your Email</label>
                    <input type="email" class="form-control rounded-3" placeholder="Enter your email">
                </div>
                </div>

                <div class="mb-3">
                <label class="form-label fw-semibold">Rating</label>
                <div>
                    <i class="bi bi-star text-warning fs-5"></i>
                    <i class="bi bi-star text-warning fs-5"></i>
                    <i class="bi bi-star text-warning fs-5"></i>
                    <i class="bi bi-star text-warning fs-5"></i>
                    <i class="bi bi-star text-warning fs-5"></i>
                </div>
                </div>

                <div class="mb-3">
                <label class="form-label fw-semibold">Your Review</label>
                <textarea class="form-control rounded-3" rows="4" placeholder="Write your experience..."></textarea>
                </div>

                <button type="submit" class="btn btn-success text-light px-4 rounded-pill">
                <i class="bi bi-send-fill me-1"></i>Submit Review
                </button>
            </form>
            </div>
        </div>
        </div>

    </div>


</div>

@endsection


@push('style')
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        .product-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: all 0.3s ease-in-out;
        }

        .product-card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .product-image {
        position: relative;
        overflow: hidden;
        border-radius: 20px 20px 0 0;
        }

        .product-image img {
        width: 100%;
        transition: transform 0.5s ease;
        }

        .product-image:hover img {
        transform: scale(1.3);
        }

        .product-info {
        padding: 25px;
        }

        .product-info h3 {
        font-weight: 600;
        font-size: 1.7rem;
        }

        .price {
        font-size: 1.5rem;
        color: #ff6b6b;
        font-weight: 700;
        }

        .old-price {
        text-decoration: line-through;
        color: gray;
        font-size: 1rem;
        margin-left: 10px;
        }

        .rating i {
        color: gold;
        }

        .btn-cart {
        background: linear-gradient(45deg, #ff6b6b, #ff8e53);
        border: none;
        color: #fff;
        border-radius: 50px;
        transition: all 0.3s ease-in-out;
        }

        .btn-cart:hover {
        background: linear-gradient(45deg, #ff8e53, #ff6b6b);
        transform: scale(1.05);
        }

        .product-description {
        margin-top: 25px;
        line-height: 1.6;
        }   
        
        .quantity-group .btn {
        border-radius: 8px;
        background: linear-gradient(45deg, #ff8e53, #ff6b6b);
        transition: all 0.2s ease;
        font-size: 1.3rem;
        }

        .quantity-group .btn:hover {
        color: #fff;
        }

        .quantity-group input {
        background-color: #f8f9fa;
        font-size: 1rem;
        border-radius: 8px;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
        }

        input[type=number] {
        -moz-appearance: textfield;
        }
        

    </style>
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

            $('.btn-plus').click(function() {
                let $input = $(this).siblings('#quantityInput');
                let currentVal = parseInt($input.val());
                $input.val(currentVal + 1);
            });
            $('.btn-minus').click(function() {
                let $input = $(this).siblings('#quantityInput');
                let currentVal = parseInt($input.val());
                if(currentVal > 1) {
                    $input.val(currentVal - 1);
                }else{
                    showError("You can't take less than 1 quantity");
                }
            });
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
                            updateCartTotals();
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
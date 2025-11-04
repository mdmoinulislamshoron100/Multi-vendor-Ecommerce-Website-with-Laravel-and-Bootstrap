@extends('layout.app')

@section('title')
    AuroShop- product-cart
@endsection

@section('content')
    <div class="container mt-5">
        <h2 class="text-center fw-bold text-secondary mb-5">🛒 Your Shopping Cart</h2>

    @if(empty($cart))
        <div class="text-center py-5">
            <h4 class="text-muted">Your cart is empty 🛒</h4>
            <p class="mb-4">Looks like you haven't added anything yet.</p>
            <a href="{{ url('/') }}" class="btn btn-warning rounded-pill px-4">
                <i class="bi bi-arrow-left-circle-fill"></i> Continue Shopping
            </a>
        </div>
    @else
        <div class="row g-4">

            <div class="col-lg-8">
                @foreach($cart as $item)
                    <div class="cart-item d-flex align-items-center justify-content-between flex-wrap">
                        <div class="d-flex align-items-center flex-wrap">
                            <img src="{{ asset('storage/' . $item['image']) }}" class="product-img me-3" alt="{{ $item['title'] }}">
                            <div>
                                <h6 class="mb-1 fw-semibold">{{ $item['title'] }}</h6>
                                <p class="text-muted mb-1 price">Price: ${{ number_format($item['price'], 2) }}</p>

                                @if(!empty($item['model']))
                                    <div><strong>Model:</strong> {{ $item['model'] }}</div>
                                @endif
                                @if(!empty($item['size']))
                                    <div><strong>Size:</strong> {{ $item['size'] }}</div>
                                @endif
                                @if(!empty($item['brand']))
                                    <div><strong>Brand:</strong> {{ $item['brand'] }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex align-items-center mt-3 mt-md-0">
                            <div class="quantity-control me-3">
                                <button class="decrease" data-id="{{ $item['id'] }}">-</button>
                                <input type="text" value="{{ $item['quantity'] }}" class="quantity" readonly>
                                <button class="increase" data-id="{{ $item['id'] }}">+</button>
                            </div>

                            <p class="text-muted mb-1 updatePrice" data-price="{{ $item['price'] }}">
                                ${{ number_format($item['price'] * $item['quantity'], 2) }}
                            </p>

                            <button class="btn btn-light text-danger remove-item" data-id="{{ $item['id'] }}">
                                <i class="bi bi-x-circle"></i>
                            </button>
                        </div>

                    </div>
                @endforeach
            </div>

        <div class="col-lg-4">
            <div class="order-summary">
                <h5>Order Summary</h5>
                <div class="summary-item"><span>Subtotal</span><span id="subtotal">$0</span></div>
                <div class="summary-item"><span>Shipping</span><span id="shipping">$15</span></div>
                <hr class="border-light">
                <div class="summary-item fw-bold"><span>Total</span><span id="total">$0</span></div>
                <a href="{{route('checkout.show')}}" class="checkout-btn btn mt-3 rounded-pill">Proceed to Checkout</a>
            </div>
        </div>

        </div>
    @endif


    </div>
@endsection


@push('style')
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css" rel="stylesheet">
  <style>
    .cart-item {
      background: #fff;
      border-radius: 12px;
      padding: 15px;
      margin-bottom: 15px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      transition: 0.3s;
    }
    .cart-item:hover {
      transform: translateY(-3px);
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }
    .product-img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 10px;
    }
    .quantity-control {
      display: flex;
      align-items: center;
    }
    .quantity-control button {
      border: none;
      background: #fd7e14;
      color: #fff;
      width: 35px;
      height: 35px;
      border-radius: 50%;
      font-size: 18px;
      transition: 0.2s;
    }
    .quantity-control button:hover {
      background: #fd7e14;
    }
    .quantity-control input {
      width: 50px;
      text-align: center;
      border: 1px solid #ccc;
      border-radius: 5px;
      margin: 0 8px;
      height: 35px;
    }

    .order-summary {
      background: linear-gradient(135deg, #0091b5, #0088add8);
      color: white;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 5px 15px rgba(111, 66, 193, 0.3);
    }
    .order-summary h5 {
      border-bottom: 1px solid rgba(255,255,255,0.3);
      padding-bottom: 10px;
      margin-bottom: 15px;
    }
    .order-summary .summary-item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
      font-size: 15px;
    }

    .checkout-btn {
      background: linear-gradient(135deg, #007494, #0084a5);
      color: #efefef;
      border: none;
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      font-weight: 600;
      transition: 0.3s;
    }
    .checkout-btn:hover {
      background: linear-gradient(135deg, #ffaa00, #ff8839);
      transform: scale(1.02);
    }

    @media (max-width: 568px) {
      .cart-item {
        flex-direction: column;
        text-align: center;
      }
      .product-img {
        width: 80px;
        height: 80px;
        margin-bottom: 10px;
      }
    }
  </style>
@endpush


@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>
<script src="{{ asset('assets/sweetalert.js') }}"></script>

<script>
// Define globally BEFORE document.ready
function updateCartTotals() {
    $.ajax({
        url: '{{ route("cart.calculateTotals") }}',
        method: 'GET',
        success: function(response){
            $('#subtotal').text('$' + response.subtotal);
            $('#shipping').text('$' + response.shipping);
            $('#total').text('$' + response.total);
        }
    });
}

function updateTotals(subtotal, shipping, total){
    $('#subtotal').text('$' + subtotal);
    $('#shipping').text('$' + shipping);
    $('#total').text('$' + total);
}

function updateCart(productId, quantity, inputField) {
    $.ajax({
        url: "{{ route('cart.update') }}",
        method: "POST",
        data: { product_id: productId, quantity: quantity },
        success: function (response) {
            if(response.status === 'success'){
                inputField.val(quantity);
                let rawPrice = parseFloat(inputField.closest('.cart-item').find('.updatePrice').data('price'));
                let newPrice = rawPrice * quantity;
                inputField.closest('.cart-item').find('.updatePrice').text('$' + newPrice.toLocaleString(undefined, { minimumFractionDigits: 2 }));
                updateTotals(response.subtotal, response.shipping, response.total);
            } else {
                showError(response.message);
            }
        },
        error: function(xhr) {
            showError(xhr.responseJSON?.message || 'Something went wrong');
            console.log(xhr.responseText);
        }
    });
}

$(document).ready(function () {
    $('.increase').click(function () {
        let productId = $(this).data('id');
        let input = $(this).siblings('.quantity');
        let newQty = parseInt(input.val()) + 1;
        updateCart(productId, newQty, input);
    });

    $('.decrease').click(function () {
        let productId = $(this).data('id');
        let input = $(this).siblings('.quantity');
        let newQty = parseInt(input.val()) - 1;
        if(newQty < 1) {
            showError("You can't take less than 1 quantity");
            return;
        }
        updateCart(productId, newQty, input);
    });

    $('.remove-item').click(function () {
        let productId = $(this).data('id');
        $.ajax({
            url: "{{ route('cart.remove') }}",
            method: "POST",
            data: { product_id: productId },
            success: function (response) {
                if(response.status === 'success'){
                    showSuccess(response.message);
                    $('button[data-id="'+productId+'"]').closest('.cart-item').remove();
                    $('.cart-badge').text(response.cart_count);
                    if(response.cart_count < 1){
                        location.reload();
                    }
                    updateTotals(response.subtotal, response.shipping, response.total);
                } else {
                    showError(response.message);
                }
            }
        });
    });

    // Initial load
    updateCartTotals();
});
</script>


@endpush
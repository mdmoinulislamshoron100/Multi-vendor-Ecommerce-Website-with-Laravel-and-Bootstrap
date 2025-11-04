@extends('layout.app')

@section('title')
    AuroShop- product-checkout
@endsection

@section('content')
    <div class="container mt-5">
        <h2 class="text-center fw-bold text-secondary mb-5"><i class="bi bi-cart-check-fill me-2"></i>Checkout Product</h2>

        <div class="d-flex checkout-columns gap-2">
        <div class="checkout-form flex-grow-1">
            <div class="mb-5">
                <a href="{{ route('cart.index') }}" class="btn btn-warning px-4 py-2 mb-4 d-inline-flex align-items-center gap-2 shadow-sm" style="border-radius: 30px; font-weight: 600;">
                    <i class="bi bi-arrow-bar-left"></i> Go to Cart
                </a>

                <form id="phoneCheckout">
                    <h5 class="section-title mb-3">Enter Valid Phone</h5>
                    <div class="row g-4 align-items-center">

                        <div id="phone-col" class="col-md-6 col-8">
                            <input type="text" id="phone" class="form-control" placeholder="Phone Number" max="11">
                            <small id="error_msg" class="text-danger d-none">Please enter a valid BD phone number</small>
                        </div>

                        <div class="col-md-2 col-4" id="submitDiv">
                            <button type="submit" class="btn btn-success w-100 rounded-pill py-2">Submit</button>
                        </div>

                    </div>
                </form>

                <div class="modal fade" id="otpModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Verify OTP</h5>
                        <button type="reset" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="otpForm">
                            <label class="form-label">Enter OTP sent to your phone</label>
                            <input type="text" id="otp" class="form-control mb-3" placeholder="Enter OTP">
                            <button type="submit" class="btn btn-warning w-100">Verify OTP</button>
                        </form>
                    </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
        </div>

        <div id="billing-sec" class="d-flex checkout-columns gap-4 d-none">
            <div class="checkout-form flex-grow-1">
                
                <form id="checkoutForm" method="POST">
                    @csrf

                    <div class="mb-5">
                        <h5 class="section-title">Billing Details</h5>

                        <div class="row g-3">

                            <div class="col-md-12">
                                <input 
                                    type="text" 
                                    name="name" 
                                    id="name" 
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}"
                                    placeholder="Enter Full Name">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                            <div class="col-md-12">
                                <input 
                                    type="email" 
                                    name="email" 
                                    id="email" 
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    placeholder="Enter valid Email">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                            <div class="col-12">
                                <input 
                                    type="text" 
                                    name="address" 
                                    id="address" 
                                    class="form-control @error('address') is-invalid @enderror"
                                    value="{{ old('address') }}"
                                    placeholder="Enter Full Address">
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                            <div class="col-md-6">
                                <select 
                                    name="city" 
                                    id="city" 
                                    class="form-select @error('city') is-invalid @enderror">
                                    <option value="" disabled {{ old('city') ? '' : 'selected' }}>Select your city</option>
                                    <option value="bogura" {{ old('city') == 'bogura' ? 'selected' : '' }}>Bogura</option>
                                    <option value="rajshahi" {{ old('city') == 'rajshahi' ? 'selected' : '' }}>Rajshahi</option>
                                    <option value="natore" {{ old('city') == 'natore' ? 'selected' : '' }}>Natore</option>
                                    <option value="rangpur" {{ old('city') == 'rangpur' ? 'selected' : '' }}>Rangpur</option>
                                </select>
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <input 
                                    type="text" 
                                    name="country" 
                                    id="country" 
                                    class="form-control @error('country') is-invalid @enderror"
                                    value="{{ old('country', 'Bangladesh') }}">
                                @error('country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <h5 class="section-title">Payment Method</h5>
                        <div class="payment-method">
                            <div class="form-check mb-2">
                                <input 
                                    class="form-check-input @error('paymentMethod') is-invalid @enderror" 
                                    type="radio" 
                                    name="paymentMethod" 
                                    value="credit_card" 
                                    id="creditCard"
                                    {{ old('paymentMethod') == 'credit_card' ? 'checked' : '' }}>
                                <label class="form-check-label" for="creditCard">
                                    <i class="bi bi-credit-card-2-front text-primary"></i> Credit / Debit Card
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input 
                                    class="form-check-input @error('paymentMethod') is-invalid @enderror" 
                                    type="radio" 
                                    name="paymentMethod" 
                                    value="cod" 
                                    id="cod"
                                    {{ old('paymentMethod') == 'cod' ? 'checked' : '' }}>
                                <label class="form-check-label" for="cod">
                                    <i class="bi bi-cash-coin text-success"></i> Cash on Delivery
                                </label>
                            </div>

                            <div class="form-check mb-3">
                                <input 
                                    class="form-check-input @error('paymentMethod') is-invalid @enderror" 
                                    type="radio" 
                                    name="paymentMethod" 
                                    value="mobile_payment" 
                                    id="mobilePay"
                                    {{ old('paymentMethod') == 'mobile_payment' ? 'checked' : '' }}>
                                <label class="form-check-label" for="mobilePay">
                                    <i class="bi bi-phone text-danger"></i> Mobile Payment (bKash / Nagad / Rocket)
                                </label>

                                @error('paymentMethod')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <button type="submit" id="placeOrderBtn" class="btn-checkout text-light mt-3 rounded-pill">
                        <i class="bi bi-lock-fill me-2"></i> Place Order
                    </button>
                </form>

                <div class="my-3">
                    <a href="{{ url('/') }}" class="continue-link text-dark text-decoration-none px-2 py-1 rounded hover-shadow">
                        <i class="bi bi-arrow-left"></i> Continue Shopping
                    </a>
                </div>

            </div>
        </div>

    </div>
@endsection


@push('style')
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
    .section-title {
        font-weight: 600;
        font-size: 18px;
        color: #343a40;
        margin-bottom: 15px;
        border-left: 4px solid #6610f2;
        padding-left: 8px;
    }

    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid #ccc;
        box-shadow: none;
        padding: 10px 14px;
    }

    .btn-checkout {
        background: linear-gradient(135deg, #007494, #0084a5);
        color: #000000;
        font-weight: 600;
        border: none;
        border-radius: 10px;
        padding: 14px;
        transition: 0.3s ease;
    }

    .btn-checkout:hover {
        background: linear-gradient(135deg, #ffaa00, #ff8839);
        color: white;
        transform: translateY(-2px);
    }

    .payment-method label {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    </style>
@endpush


@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>
<script src="{{ asset('assets/sweetalert.js') }}"></script>

<script>
$(document).ready(function() {

    $("#phoneCheckout").on("submit", function(e) {
        e.preventDefault();
        let phone = $("#phone").val().trim();
        let phoneRegex = /^(01)[3-9]\d{8}$/;

        if (!phoneRegex.test(phone)) {
            $("#error_msg").removeClass("d-none");
            return;
        } else {
            $("#error_msg").addClass("d-none");
        }

        $.ajax({
            url: '{{ route("otp.checkout") }}',
            method: "POST",
            data: {
                phone: phone
            },
            success: function(response) {
                if(response.status === 'success'){
                    var otpModal = new bootstrap.Modal(document.getElementById('otpModal'));
                    otpModal.show();
                    console.log(response.otp);

                } else if(response.status === 'exists'){

                    $('#name').val(response.billing_user.name);
                    $('#email').val(response.billing_user.email);
                    $('#address').val(response.billing_user.address);
                    $('#city').val(response.billing_user.city);
                    $('#country').val(response.country);

                    $('#phone').prop('disabled', true);
                    $('#country').prop('disabled', true);

                    $('#submitDiv').addClass('d-none');

                    $('#billing-sec').removeClass('d-none').show();
                    $('#phone-col').removeClass('col-8 col-md-6').addClass('col-12');


                } else {
                    showError(response.message);
                }


            },
            error: function(xhr){
                let msg = xhr.responseJSON?.message || 'OTP verification failed.';
                showError(msg);
            }
        });
    });



    $('#otpModal').on('hidden.bs.modal', function () {
        $('#otpForm')[0].reset();
    });



    $("#otpForm").on("submit", function(e){
        e.preventDefault();

        let phone = $("#phone").val().trim();
        let otp = $("#otp").val().trim();

        if(otp.length !== 6){
            showError("Please enter a 6-digit OTP");
            return;
        }

        $.ajax({
            url: "{{ route('otp.verify') }}",
            method: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                phone: phone,
                otp: otp
            },
            success: function(response){
                if(response.status === 'success'){
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': response.csrf_token
                        }
                    });
                    showSuccess(response.message);
                    var otpModal = bootstrap.Modal.getInstance(document.getElementById('otpModal'));
                    otpModal.hide();
                    $('#otpForm')[0].reset();
                    $('#phone').prop('disabled', true);
                    $('#country').prop('disabled', true);
                    $('#submitDiv').addClass('d-none');
                    $('#billing-sec').removeClass('d-none').show();
                    $('#phone-col').removeClass('col-8 col-md-6').addClass('col-12');


                    $('#name').val(response.billing_user.name);
                    $('#email').val(response.billing_user.email);
                    $('#address').val(response.billing_user.address);
                    $('#city').val(response.billing_user.city);
                    $('#country').val(response.country);

                } else{
                    showError(response.message);
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let message = xhr.responseJSON?.message || 'Validation error.';
                    showError(message);
                } else {
                    let msg = xhr.responseJSON?.message || 'OTP verification failed.';
                    showError(msg);
                }
            },
        });
    });



    $('#checkoutForm').on('submit', function (e) {
        e.preventDefault();

        let phone = $('#phone').val().trim();

        let bdPhoneRegex = /^(01)[3-9]\d{8}$/;
        if (!bdPhoneRegex.test(phone)) {
            $('#error_msg').removeClass('d-none').text('Please enter a valid BD phone number');
            return;
        } else {
            $('#error_msg').addClass('d-none');
        }

        let formData = {
            name: $('#name').val(),
            email: $('#email').val(),
            phone: phone,
            address: $('#address').val(),
            city: $('#city').val(),
            country : $('#country').val(),
            paymentMethod: $('input[name="paymentMethod"]:checked').val()
        };


        $.ajax({
            url: "{{ route('checkout.placeOrder') }}",
            method: "POST",
            data: formData,
            beforeSend: function () {
                $('#placeOrderBtn').prop('disabled', true).html('<i class="bi bi-lock-fill me-2"></i> Processing...');
            },
            success: function (response) {
                if (response.status === 'success') {
                    showSuccess(response.message);
                    $('#checkoutForm')[0].reset();
                    $('#phone').val('');
                    window.location.href = response.redirect_url;
                } else {
                    showError(response.message);
                }
            },
            error: function(xhr){
                if(xhr.status === 422) {
                    let msg = xhr.responseJSON.errors || xhr.responseJSON.message;
                    showError(msg);
                }else{
                    let msg = xhr.responseJSON?.message || 'Billing details failed.';
                    showError(msg);
                }
            },
            complete: function () {
                $('#placeOrderBtn').prop('disabled', false).html('<i class="bi bi-lock-fill me-2"></i> Place Order');
            }
        });
    });


});
</script>


@endpush
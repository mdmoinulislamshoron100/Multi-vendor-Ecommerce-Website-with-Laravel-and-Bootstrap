<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="icon" type="image/x-icon" href="{{ asset('icon/brandicon1.png') }}">
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      min-height: 100vh;
    }
    .login-container {
      max-width: 1000px;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }
    .login-image {
      background: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 2rem;
    }
    .login-image img {
      max-height: 350px;
    }
    .login-form {
      padding: 3rem 2rem;
    }
    .login-title {
      font-weight: 700;
      color: #495057;
    }
    .btn-warning {
      background-color: #ffc107;
      border: none;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    .btn-warning:hover {
      background-color: #e0a800;
      color: #fff;
    }
  </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="row login-container w-100">
    
    <div class="col-lg-6 col-md-6 col-sm-12 login-image">
      <img src="{{ asset('icon/brandicon1.png') }}" class="img-fluid" alt="Login Image">
    </div>

    <div class="col-lg-6 col-md-6 col-sm-12 d-flex align-items-center">
      <div class="login-form w-100">

        <div class="text-center mb-4">
          <i class="bi bi-person-check-fill text-warning" style="font-size: 70px;"></i>
          <h3 class="login-title mt-2">User Login</h3>
        </div>

        <form id="userLoginForm" method="POST">
          @csrf

          <div class="mb-3">
            <label for="phone" class="form-label fw-semibold">Phone Number</label>
            <input 
              type="text" 
              id="phone" 
              name="phone" 
              class="form-control @error('phone') is-invalid @enderror"
              value="{{ old('phone') }}" 
              placeholder="Enter your phone number" 
              autocomplete="tel" 
              maxlength="11">
            <small id="error_msg" class="text-danger d-none">Please enter a valid BD phone number</small>
          </div>

            <div class="mb-3 otpshow d-none">
            <label for="otp" class="form-label fw-semibold">OTP Code</label>
            <input 
                type="text" 
                id="otp" 
                name="otp" 
                class="form-control"
                placeholder="Enter OTP" 
                maxlength="6">
            <small id="otp_error" class="text-danger d-none">Please enter a valid OTP</small>
            </div>

          <div class="d-grid mb-3">
            <button type="submit" class="btn btn-warning py-2">Login</button>
          </div>

          <div class="text-center">
            <a href="{{ url('/') }}" class="text-decoration-none text-secondary">
              <i class="bi bi-arrow-left"></i> Back to Home
            </a>
          </div>
        </form>

      </div>
    </div>

  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>
<script src="{{ asset('assets/sweetalert.js') }}"></script>

<script>
$(document).ready(function() {

    $('#userLoginForm').on('submit', function(e) {
        e.preventDefault();

    let isOtpVisible = $('.otpshow').is(':visible');

    if (!isOtpVisible) {


        let phone = $('#phone').val().trim();

        let bdPhoneRegex = /^(01)[3-9]\d{8}$/;

        if (!bdPhoneRegex.test(phone)) {
            $('#error_msg').removeClass('d-none').text('Please enter a valid BD phone number');
            return;
        } else {
            $('#error_msg').addClass('d-none');
        }

        let formData = {
            _token: '{{ csrf_token() }}',
            phone: phone,
        };

        $.ajax({
            url: "{{ route('login.check.user') }}",
            method: "POST",
            data: formData,
            beforeSend: function () {
                $('.btn-warning').prop('disabled', true).text('Logging in...');
            },
            success: function (response) {
                if (response.status === 'success') {

                    $('.otpshow').removeClass('d-none').hide().fadeIn(300);
                    $('#phone').prop('disabled', true);
                    $('.btn-warning').text('Verify OTP');
                    showSuccess(response.message);
                    console.log(response.otp);

                } else {
                    showError(response.message);
                }
            },

            error: function(xhr){
                if(xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    showError(errors);
                }else{
                    let msg = xhr.responseJSON?.message || 'Something went wrong.';
                    showError(msg);
                }
            },
            complete: function() {
                $('.btn-warning').prop('disabled', false).text('Login');
            }
        });

    }else {

        let otp = $('#otp').val().trim();

        if (otp.length !== 6) {
            $('#otp_error').removeClass('d-none').text('Please enter a valid 6-digit OTP');
            return;
        } else {
            $('#otp_error').addClass('d-none');
        }

        $.ajax({
            url: "{{ route('login.verify.otp') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                phone: $('#phone').val(),
                otp: otp
            },
            beforeSend: function () {
                $('.btn-warning').prop('disabled', true).text('Verifying OTP...');
            },
            success: function (response) {

                if (response.status === 'success') {
                    window.location.href = response.redirect_url;
                } else {
                    showError(response.message);
                }

            },
            error: function(xhr) {

                if(xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    showError(errors);
                }else{
                    let msg = xhr.responseJSON?.message || 'OTP verification failed.';
                    showError(msg);
                }
            },
            complete: function() {
                $('.btn-warning').prop('disabled', false).text('Verify OTP');
            }
        });
    }
    });
});
</script>

</body>
</html>

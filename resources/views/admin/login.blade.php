<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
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
      <img src="{{ asset('icon/brandicon1.png') }}" class="img-fluid" alt="Admin Login Image">
    </div>

    <div class="col-lg-6 col-md-6 col-sm-12 d-flex align-items-center">
      <div class="login-form w-100">

        <div class="text-center mb-4">
          <i class="bi bi-shield-lock-fill text-warning" style="font-size: 70px;"></i>
          <h3 class="login-title mt-2">Admin Login</h3>
        </div>

        <form id="adminLoginForm" method="POST">
          @csrf

          <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email Address</label>
            <input 
              type="email" 
              id="email" 
              name="email" 
              class="form-control @error('email') is-invalid @enderror"
              value="{{ old('email') }}" 
              placeholder="Enter your admin email" 
              autocomplete="email">
            <small id="email_error" class="text-danger d-none">Please enter a valid email</small>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input 
              type="password" 
              id="password" 
              name="password" 
              class="form-control @error('password') is-invalid @enderror"
              placeholder="Enter your password">
            <small id="password_error" class="text-danger d-none">Password is required</small>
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
  $('#adminLoginForm').on('submit', function(e) {
    e.preventDefault();

    let email = $('#email').val().trim();
    let password = $('#password').val().trim();

    if (email === '' || !email.includes('@')) {
      $('#email_error').removeClass('d-none').text('Please enter a valid email address');
      return;
    } else {
      $('#email_error').addClass('d-none');
    }

    if (password === '') {
      $('#password_error').removeClass('d-none').text('Password is required');
      return;
    } else {
      $('#password_error').addClass('d-none');
    }

    $.ajax({
      url: "",
      method: "POST",
      data: {
        _token: '{{ csrf_token() }}',
        email: email,
        password: password
      },
      beforeSend: function() {
        $('.btn-warning').prop('disabled', true).text('Logging in...');
      },
      success: function(response) {
        if (response.status === 'success') {
          showSuccess(response.message);
          window.location.href = response.redirect_url;
        } else {
          showError(response.message);
        }
      },
      error: function(xhr) {
        let msg = xhr.responseJSON?.message || 'Login failed. Please try again.';
        showError(msg);
      },
      complete: function() {
        $('.btn-warning').prop('disabled', false).text('Login');
      }
    });
  });
});
</script>

</body>
</html>

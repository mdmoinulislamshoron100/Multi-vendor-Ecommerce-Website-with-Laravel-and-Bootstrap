@extends('vendor.auth.app')

@section('title')
    vendor-forget-password
@endsection

@section('main-content')
    
    <!-- Left Image Section -->
    <div class="col-lg-5 col-md-6 col-sm-12 d-flex justify-content-center align-items-center">
      <img src="{{asset('icon/brandicon1.png')}}" class="img-fluid rounded h-75" alt="Forgot Password Image">
    </div>

    <!-- Right Forgotten Password Form -->
    <div class="col-lg-5 col-md-6 col-sm-12">
      <div class="card-body">

            <div class="d-flex justify-content-center align-items-center mb-4">
                <i class="bi bi-person-fill-gear text-warning" style="font-size: 70px;"></i>
                <strong class="ms-2 fs-3 text-secondary">Vendor Forgot password</strong>
            </div>

        <form>
          <!-- Phone -->
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" class="form-control" placeholder="Enter phone number" autocomplete="tel" autocomplete="tel" required>
          </div>

          <!-- Password -->
          <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" class="form-control" placeholder="Enter new password" autocomplete="new-password" required>
          </div>

          <!-- Confirm Password -->
          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" class="form-control" placeholder="Confirm new password" autocomplete="new-password" required>
          </div>

          <!-- Reset Button -->
          <div class="d-grid mb-3">
            <button type="submit" class="btn btn-warning">Reset Password</button>
          </div>

          <!-- Links -->
          <div class="text-center">
            <small>Remembered your password? <a href="{{ route('vendor.login') }}">Login</a></small>
          </div>

        </form>
      </div>
    </div>

@endsection
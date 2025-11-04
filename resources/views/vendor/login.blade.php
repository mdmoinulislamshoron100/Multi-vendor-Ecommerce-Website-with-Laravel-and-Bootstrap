@extends('vendor.auth.app')

@section('title')
    vendor-login
@endsection

@section('main-content')
   

    <div class="col-lg-6 col-md-6 col-sm-12 d-flex justify-content-center align-items-center">
      <img src="{{asset('icon/brandicon1.png')}}" class="img-fluid rounded h-75" alt="Login Image">
    </div>

    
    <div class="col-lg-6 col-md-6 col-sm-12">
        <div class="card-body">


            <div class="d-flex justify-content-center align-items-center mb-4">
                <i class="bi bi-person-check-fill text-warning" style="font-size: 70px;"></i>
                <strong class="ms-2 fs-3 text-secondary">Vendor Login</strong>
            </div>

            @if (session('success'))
                <x-alert type="success" message="{{ session('success') }}" />
            @endif
            @if (session('error'))
                <x-alert type="warning" message="{{ session('error') }}" />
            @endif
            @if (session('danger'))
                <x-alert type="danger" message="{{ session('danger') }}" />
            @endif


            
            <form action="{{ route('vendor.loginSave') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone') }}" placeholder="Enter phone number" autocomplete="tel">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                        placeholder="Enter password" autocomplete="new-password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="my-4 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-warning">Login</button>
                </div>

                <div class="text-center">
                <small>
                    Don't have an account?
                    <a href="{{ route('vendor.register') }}">Register</a>
                    &nbsp;|&nbsp;
                    <a href="{{ route('vendor.forget.password') }}">Forgot Password?</a>
                </small>
                </div>

            </form>


        </div>
    </div>

@endsection

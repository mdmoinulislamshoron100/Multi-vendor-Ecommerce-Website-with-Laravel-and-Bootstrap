@extends('vendor.auth.app')

@section('title')
    vendor-register
@endsection

@section('main-content')
   

<div class="col-lg-5 col-md-6 col-sm-12 d-flex justify-content-center align-items-center">
      <img src="{{asset('icon/brandicon1.png')}}" class="img-fluid rounded h-75" alt="Register Image">
    </div>


    <div class="col-lg-5 col-md-6 col-sm-12 mt-0">
        <div class="card-body">

            <div class="d-flex justify-content-center align-items-center mb-4">
                <i class="bi bi-person-fill text-warning" style="font-size: 70px;"></i>
                <strong class="fs-3 text-secondary">Vendor Register</strong>

            </div>

            <form action="{{ route('vendor.registerSave') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" placeholder="Enter your full name">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" placeholder="Enter email">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone') }}" placeholder="Enter phone number" autocomplete="tel">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                        placeholder="Enter password" autocomplete="new-password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                            rows="3" placeholder="Enter your address">{{ old('address') }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-warning">Register</button>
                </div>

                <div class="text-center">
                    <small>Have an account? <a href="{{ route('vendor.login') }}">Login</a></small>
                </div>
            </form>


        </div>
    </div>

@endsection

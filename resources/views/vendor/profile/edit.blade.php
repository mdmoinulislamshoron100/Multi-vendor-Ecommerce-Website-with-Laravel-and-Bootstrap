@extends('vendor.layout.app')

@section('title')
AuroShop-vendor-profile
@endsection


@section('main-content')

<main>
    <div class="container-fluid px-4">

        <h2 class="my-4">Profile</h2>

        <form action="{{ route('update.profile.vendor', $vendor->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')


            <div class="card shadow-sm mb-5">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Basic Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">

                        <div class="col-lg-8 order-1">
                            <div class="row g-3">

                                <div class="col-md-12">
                                    <label class="form-label">National Id</label>
                                    <input type="text" name="national_id"
                                        value="{{ old('national_id', $vendor->national_id) }}"
                                        class="form-control @error('national_id') is-invalid @enderror"
                                        placeholder="Enter national id no.">
                                    @error('national_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Business Name</label>
                                    <input type="text" name="business_name"
                                        value="{{ old('business_name', $vendor->business_name) }}"
                                        class="form-control @error('business_name') is-invalid @enderror"
                                        placeholder="Enter business name">
                                    @error('business_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name"
                                        value="{{ old('name', $vendor->name) }}"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Enter name">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email"
                                        value="{{ old('email', $vendor->email) }}"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="Enter email">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone"
                                        value="{{ old('phone', $vendor->phone) }}"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        placeholder="Enter phone number">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>


                        <div class="col-lg-4 text-center border-start order-2 mt-4 mt-lg-0">
                            <img id="preview-image" src="{{ $vendor->profile_image ? asset('storage/'.$vendor->profile_image) : asset('icon/user-icon.png') }}"
                                class="rounded-circle mb-3" width="150" height="150" alt="Profile">
                            <div>
                                <input type="file" name="profile_image" id="product_image" class="form-control @error('profile_image') is-invalid @enderror">
                                @error('profile_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>


                    </div>
                </div>
            </div>


            <div class="card shadow-sm mb-5">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Business Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-md-12">
                            <label for="businessType" class="form-label">Business Type</label>
                            <select id="businessType" name="business_type" class="form-select @error('business_type') is-invalid @enderror">
                                <option selected disabled>Select business type</option>
                                <option value="clothing" {{ old('business_type', $vendor->business_type) == 'clothing' ? 'selected' : '' }}>Clothing</option>
                                <option value="electronics" {{ old('business_type', $vendor->business_type) == 'electronics' ? 'selected' : '' }}>Electronics</option>
                                <option value="beauty" {{ old('business_type', $vendor->business_type) == 'beauty' ? 'selected' : '' }}>Beauty Products</option>
                                <option value="grocery" {{ old('business_type', $vendor->business_type) == 'grocery' ? 'selected' : '' }}>Grocery</option>
                            </select>
                            @error('business_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Business Category</label>
                            <input type="text" name="business_category"
                                value="{{ old('business_category', $vendor->business_category) }}"
                                class="form-control @error('business_category') is-invalid @enderror"
                                placeholder="Enter business category">
                            @error('business_category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>


            <div class="card shadow-sm mb-5">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Payment Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Bank Account No.</label>
                            <input type="text" name="bank_account"
                                value="{{ old('bank_account', $vendor->bank_account) }}"
                                class="form-control @error('bank_account') is-invalid @enderror"
                                placeholder="Enter bank account no.">
                            @error('bank_account')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Preferred Payment Method</label>
                            <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror">
                                <option selected disabled>Select payment method</option>
                                <option value="bkash" {{ old('payment_method', $vendor->payment_method) == 'bkash' ? 'selected' : '' }}>Bkash</option>
                                <option value="nagad" {{ old('payment_method', $vendor->payment_method) == 'nagad' ? 'selected' : '' }}>Nagad</option>
                                <option value="bank" {{ old('payment_method', $vendor->payment_method) == 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Shipping Charge</label>
                            <input type="number" value="{{ old('bank_account', $vendor->shipping_charge) }}" name="shipping_charge" class="form-control @error('shipping_charge') is-invalid @enderror"
                                step="0.01" min="0" placeholder="Enter shipping charge">
                            @error('shipping_charge')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mt-4 d-flex justify-content-lg-end">
                            <button type="submit" class="btn btn-primary btn-sm px-4">Save Changes</button>
                        </div>

                    </div>
                </div>
            </div>

        </form>

    </div>
</main>

@endsection


@push('script')
    <script>
        $('#product_image').change(function() {
            let reader = new FileReader();
            reader.onload = (e) => {
                $('#preview-image').attr('src', e.target.result);
            }
            reader.readAsDataURL(this.files[0]);
        });
    </script>
@endpush
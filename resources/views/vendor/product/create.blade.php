@extends('vendor.layout.app')

@section('title')
    AuroShop-vendor-addproduct
@endsection


@section('main-content')

<main>
    <div class="container-fluid px-4">

        <h2 class="my-4">Product</h2>

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Add new product</h5>
                <a href="{{route('product.index')}}" class="btn btn-sm btn-danger">Back</a>
            </div>

            <div class="card-body">


            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">

                    <div class="col-lg-8 order-1">
                        <div class="row g-3">

                            <div class="col-md-12">
                                <label for="title" class="form-label">Product Title</label>
                                <input type="text" id="title" name="title"
                                    class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title') }}" placeholder="Enter product title">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="category" class="form-label">Category</label>
                                <select id="category" name="category_id" 
                                    class="form-select @error('category_id') is-invalid @enderror">
                                    <option selected disabled>Choose Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected':'' }}>
                                            {{ $category->name }} - commission : {{ $category->commission }}%
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="subcategory" class="form-label">Subcategory</label>
                                <select id="subcategory" name="subcategory_id" 
                                    class="form-select @error('subcategory_id') is-invalid @enderror">
                                    <option selected disabled>Choose Subcategory</option>
                                </select>
                                @error('subcategory_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="brand" class="form-label">Brand</label>
                                <select id="brand" class="js-example-basic-single"
                                    name="brand_id"
                                    class="form-select select2 @error('brand_id') is-invalid @enderror">
                                    <option value="" disabled selected>Choose Brand</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('brand_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number" id="quantity" name="quantity" min="1"
                                    class="form-control @error('quantity') is-invalid @enderror"
                                    value="{{ old('quantity') }}" placeholder="Enter quantity">
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="price" class="form-label">Price ($)</label>
                                <input type="number" id="price" name="price" min="0" step="0.01"
                                    class="form-control @error('price') is-invalid @enderror"
                                    value="{{ old('price') }}" placeholder="Enter price">
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="old_price" class="form-label">Old Price ($)</label>
                                <input type="number" id="old_price" name="old_price" min="0" step="0.01"
                                    class="form-control @error('old_price') is-invalid @enderror"
                                    value="{{ old('old_price') }}" placeholder="Enter old price">
                                @error('old_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="description" class="form-label">Product Description</label>
                                <textarea id="description" name="description"
                                    class="form-control @error('description') is-invalid @enderror"
                                    rows="4" placeholder="Enter product description">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr/>

                            <div class="col-md-12">
                                <label for="model" class="form-label">Product Model</label>
                                <input type="text" id="model" name="model"
                                    class="form-control @error('model') is-invalid @enderror"
                                    value="{{ old('model') }}" placeholder="Enter product model">
                                @error('model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="size" class="form-label">Product Size</label>
                                <input type="text" id="size" name="size"
                                    class="form-control @error('size') is-invalid @enderror"
                                    value="{{ old('size') }}" placeholder="Enter product size">
                                @error('size')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="warranty" class="form-label">Product Warranty</label>
                                <input type="text" id="warranty" name="warranty"
                                    class="form-control @error('warranty') is-invalid @enderror"
                                    value="{{ old('warranty') }}" placeholder="Enter product warranty">
                                @error('warranty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="additional_description" class="form-label">Product Additional Description</label>
                                <textarea id="additional_description" name="additional_description"
                                    class="form-control @error('additional_description') is-invalid @enderror"
                                    rows="4" placeholder="Enter product additional description">{{ old('additional_description') }}</textarea>
                                @error('additional_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Product Status</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                        </div>
                    </div>

                    <div class="col-lg-4 text-center border-start order-2 mt-4 mt-lg-0">
                        <img id="preview-image" src="{{ asset('product/default_product_image.png') }}" class="img-thumbnail mb-3 h-25 w-75" alt="Product Image">

                        <div>
                            <label class="form-label">Upload Product Image</label>
                            <input type="file" id="product_image" name="product_image"
                                class="form-control @error('product_image') is-invalid @enderror" accept="image/*">
                            @error('product_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>


                    <div class="col-12 order-3 mt-4 d-flex justify-content-lg-end">
                        <button class="btn btn-success btn-sm px-4">Publish Product</button>
                    </div>

                </div>
            </form>



            </div>
        </div>

    </div>
</main>

@endsection


@push('script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function () {
    $('#category').on('change', function () {
        var category_id = $(this).val();
        $('#subcategory').html('<option>Loading...</option>');

        $.ajax({
            url: "/vendor/product/get-subcategories/" + category_id,
            type: "GET",
            success: function (data) {
                $('#subcategory').html('<option selected disabled>Choose Subcategory</option>');
                $.each(data, function (key, value) {
                    $('#subcategory').append('<option value="' + value.id + '">' + value.name + '</option>');
                });

                let oldSubcat = "{{ old('subcategory_id') }}";
                if (oldSubcat) {
                    $('#subcategory').val(oldSubcat);
                }
            }
        });
    });

    let oldCategory = "{{ old('category_id') }}";
    if (oldCategory) {
        $('#category').trigger('change');
    }


    $('.js-example-basic-single').select2();


    $('#product_image').change(function() {
        let reader = new FileReader();
        reader.onload = (e) => {
            $('#preview-image').attr('src', e.target.result);
        }
        reader.readAsDataURL(this.files[0]);
    });


});
</script>

<script>
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('input', function () {
            if (this.value < 0) this.value = '';
        });
    });
</script>


@endpush


@push('style')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        .select2-container {
            width: 100% !important;
        }

        /* Match Bootstrap height */
        .select2-container--default .select2-selection--single {
            height: 38px !important;
            padding: 6px 8px;
            border: 1px solid #ced4da !important;
            border-radius: 0.375rem !important;
        }

        /* Fix text alignment */
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 24px !important;
            color: #212529 !important;
            padding-left: 4px !important;
        }

        /* Remove ugly blue outline */
        .select2-container--default .select2-selection--single:focus {
            box-shadow: none !important;
            outline: 0 !important;
        }

        /* Dropdown arrow alignment */
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
            right: 8px !important;
        }    
    </style>

@endpush


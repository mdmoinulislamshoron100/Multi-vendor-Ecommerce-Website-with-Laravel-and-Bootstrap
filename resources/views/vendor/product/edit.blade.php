@extends('vendor.layout.app')

@section('title')
    AuroShop-vendor-editproduct
@endsection


@section('main-content')

<main>
    <div class="container-fluid px-4">

        <h2 class="my-4">Product</h2>

        <div class="card">
            
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Product</h5>
                <a href="{{ route('product.index') }}" class="btn btn-sm btn-danger">Back</a>
            </div>

            <div class="card-body">

                <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-lg-8 order-1">
                            <div class="row g-3">

                                <div class="col-md-12">
                                    <label for="title" class="form-label">Product Title</label>
                                    <input type="text" id="title" name="title"
                                        class="form-control @error('title') is-invalid @enderror"
                                        value="{{ old('title', $product->title) }}" placeholder="Enter product title">
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="category" class="form-label">Category</label>
                                    <select id="category" name="category_id"
                                            class="form-select @error('category_id') is-invalid @enderror">
                                        <option disabled>Choose Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }} - Commission : {{ $category->commission }}%
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="subcategory" class="form-label">Subcategory</label>
                                    <select id="subcategory" name="subcategory_id" class="form-select">
                                        <option disabled selected>Choose Subcategory</option>

                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="brand" class="form-label">Brand</label>
                                    <select id="brand" name="brand_id"
                                            class="form-select @error('brand_id') is-invalid @enderror">
                                        <option disabled>Choose Brand</option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}"
                                                {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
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
                                    <input type="number" id="quantity" name="quantity" min="0"
                                        class="form-control @error('quantity') is-invalid @enderror"
                                        value="{{ old('quantity', $product->quantity) }}">
                                    @error('quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="price" class="form-label">Price ($)</label>
                                    <input type="number" id="price" name="price"
                                        class="form-control @error('price') is-invalid @enderror"
                                        value="{{ old('price', $product->price) }}">
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="old_price" class="form-label">Old Price ($)</label>
                                    <input type="number" id="old_price" name="old_price"
                                        class="form-control @error('old_price') is-invalid @enderror"
                                        value="{{ old('old_price', $product->old_price) }}">
                                    @error('old_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label">Product Description</label>
                                    <textarea id="description" name="description"
                                            class="form-control @error('description') is-invalid @enderror"
                                            rows="4">{{ old('description', $product->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <hr>

                                <div class="col-md-12">
                                    <label for="model" class="form-label">Product Model</label>
                                    <input type="text" id="model" name="model"
                                        class="form-control @error('model') is-invalid @enderror"
                                        value="{{ old('model', $product->model) }}">
                                    @error('model')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label for="size" class="form-label">Product Size</label>
                                    <input type="text" id="size" name="size"
                                        class="form-control @error('size') is-invalid @enderror"
                                        value="{{ old('size', $product->size) }}">
                                    @error('size')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label for="warranty" class="form-label">Product Warranty</label>
                                    <input type="text" id="warranty" name="warranty"
                                        class="form-control @error('warranty') is-invalid @enderror"
                                        value="{{ old('warranty', $product->warranty) }}">
                                    @error('warranty')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="additional_description" class="form-label">Additional Description</label>
                                    <textarea id="additional_description" name="additional_description"
                                            class="form-control @error('additional_description') is-invalid @enderror"
                                            rows="4">{{ old('additional_description', $product->additional_description) }}</textarea>
                                    @error('additional_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Product Status</label>
                                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                                        <option value="1" {{ old('status', $product->status) == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $product->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-4 text-center border-start order-2 mt-4 mt-lg-0">
                            
                            <img id="preview-image" src="{{ $product->product_image && file_exists(public_path('storage/'.$product->product_image)) 
                                    ? asset('storage/'.$product->product_image) 
                                    : asset('product/default_product_image.png') }}" 
                                class="img-thumbnail mb-3 h-25 w-75" 
                                alt="Product Image">

                            <div>
                                <label class="form-label">Change Product Image</label>
                                <input type="file" name="product_image" id="product_image" class="form-control @error('product_image') is-invalid @enderror">
                                @error('product_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12 order-3 mt-4 d-flex justify-content-lg-end">
                            <button class="btn btn-primary btn-sm px-4">Update Product</button>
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

    let selectedCategoryId = "{{ old('category_id', $product->category_id) }}";
    let selectedSubcategoryId = "{{ old('subcategory_id', $product->subcategory_id) }}";

    if (selectedCategoryId) {
        loadSubcategories(selectedCategoryId, selectedSubcategoryId);
    }

    $('#category').on('change', function () {
        let category_id = $(this).val();
        loadSubcategories(category_id, null);
    });

    function loadSubcategories(category_id, selectedSubcategoryId = null) {
        $('#subcategory').html('<option value="">Loading...</option>');

        $.ajax({
            url: "/vendor/product/get-subcategories/" + category_id,
            type: "GET",
            success: function (data) {
                $('#subcategory').empty().append('<option value="">Choose Subcategory</option>');

                $.each(data, function (key, subcat) {
                    let isSelected = (selectedSubcategoryId == subcat.id) ? 'selected' : '';
                    $('#subcategory').append(
                        `<option value="${subcat.id}" ${isSelected}>${subcat.name}</option>`
                    );
                });
            }
        });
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


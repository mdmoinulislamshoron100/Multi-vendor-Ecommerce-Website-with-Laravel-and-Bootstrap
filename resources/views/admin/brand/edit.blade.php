@extends('admin.layout.app')

@section('title')
    AuroShop-admin-brand-edit
@endsection


@section('main-content') 

<main>
    <div class="container-fluid px-4">

        <h2 class="my-4">Brand</h2>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Brand</h5>
                <a href="{{route('brand.index')}}" class="btn btn-sm btn-danger">Back</a>
            </div>
            <div class="card-body">

                <form action="{{ route('brand.update', $brand->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Edit Brand</label>
                        <input type="text" name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Enter a new brand here"
                            value="{{ old('name', $brand->name) }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="1" {{ old('status', $brand->status) == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', $brand->status) == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex">
                        <button type="submit" class="btn btn-primary text-light px-4">Update</button>
                    </div>
                </form>

            </div>

        </div>

    </div>
</main>

@endsection
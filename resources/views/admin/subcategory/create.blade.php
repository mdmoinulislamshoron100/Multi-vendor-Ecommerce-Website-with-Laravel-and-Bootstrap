@extends('admin.layout.app')

@section('title')
    AuroShop-admin-subcategory-add
@endsection


@section('main-content') 

<main>
    <div class="container-fluid px-4">

        <h2 class="my-4">Subcategory</h2>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Add new Subcategory</h5>
                <a href="{{route('subcategory.index')}}" class="btn btn-sm btn-danger">Back</a>
            </div>
            <div class="card-body">

                <form action="{{ route('subcategory.store') }}" method="POST">
                    @csrf


                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <select name="category" class="form-select @error('category') is-invalid @enderror">
                            <option value="" selected disabled>Select first category</option>
                            @foreach ($categories as $category)
                                
                            <option value="{{ $category->id }}">{{$category->name}}</option>

                            @endforeach
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Add Subcategory</label>
                        <input type="text" name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Enter a new subcategory here"
                            value="{{ old('name') }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex">
                        <button type="submit" class="btn btn-success bg-gradient text-light px-4">Save</button>
                    </div>
                </form>

            </div>

        </div>

    </div>
</main>

@endsection
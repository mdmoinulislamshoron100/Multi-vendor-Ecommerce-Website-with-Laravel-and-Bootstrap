@extends('admin.layout.app')

@section('title')
    AuroShop-admin-banner
@endsection


@section('main-content') 

<main>
    <div class="container-fluid px-4">

        <h2 class="my-4">Banner</h2>

        <div class="card">
            
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Add New Banner</h5>
                <a href="{{route('banner.index')}}" class="btn btn-sm btn-danger">Back</a>
            </div>

            <div class="card-body">

                <form action="{{ route('banner.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Choose Banner Image</label>
                        <input type="file" name="banner_image"
                            class="form-control @error('banner_image') is-invalid @enderror">
                        @error('banner_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alt Text</label>
                        <input type="text" name="alt_text"
                            class="form-control @error('alt_text') is-invalid @enderror"
                            placeholder="Enter Alt Text" value="{{ old('alt_text') }}">
                        @error('alt_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex">
                        <button type="submit" class="btn btn-success bg-gradient text-light px-4">Upload Banner</button>
                    </div>
                </form>

            </div>

        </div>

    </div>
</main>

@endsection
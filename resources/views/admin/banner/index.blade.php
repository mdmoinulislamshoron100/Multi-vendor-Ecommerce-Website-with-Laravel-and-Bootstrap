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
                <h5 class="mb-0">View Banners</h5>
                <a href="{{route('banner.create')}}" class="btn btn-sm btn-primary">Add Banner</a>
            </div>

            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>Banner</th>
                            <th>Alt Text</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Banner</th>
                            <th>Alt Text</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        @foreach($banners as $banner)
                            <tr>
                                <td>
                                    <img src="{{ asset($banner->banner_image) }}" 
                                        alt="{{ $banner->alt_text }}" width="120">
                                </td>

                                <td>{{ $banner->alt_text ?? 'N/A' }}</td>

                                <td>
                                    <form action="{{ route('banner.update', $banner->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="status"
                                                onchange="this.form.submit()" {{ $banner->status == 1 ? 'checked' : '' }}>
                                        </div>
                                    </form>
                                </td>

                                <td>{{ $banner->created_at->format('d M, Y') }}</td>

                                <td class="text-center">
                                    <form action="{{ route('banner.destroy', $banner->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure want to delete this banner?')">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>

    </div>
</main>

@endsection
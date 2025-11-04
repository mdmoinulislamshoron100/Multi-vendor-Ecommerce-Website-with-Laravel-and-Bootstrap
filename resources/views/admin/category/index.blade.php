@extends('admin.layout.app')

@section('title')
    AuroShop-admin-category
@endsection


@section('main-content') 

<main>
    <div class="container-fluid px-4">

        <h2 class="my-4">Category</h2>

        <div class="card">
            
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">View Categories</h5>
                <a href="{{route('category.create')}}" class="btn btn-sm btn-primary">Add Category</a>
            </div>

            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>Category Name</th>
                            <th>Commission</th>
                            <th>Status</th>
                            <th>Show Home</th>
                            <th>Created Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Category Name</th>
                            <th>Commission</th>
                            <th>Status</th>
                            <th>Show Home</th>
                            <th>Created Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->commission }}%</td>
                            <td>
                                @if ($category->status == 1)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input toggle-status" type="checkbox"
                                        data-id="{{ $category->id }}"
                                        {{ $category->show_home == 1 ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td>{{ $category->created_at->format('d M Y') }}</td>
                            <td class="text-center">
                                <a href="{{ route('category.edit', $category->id) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i></a>

                                <form action="{{ route('category.destroy', $category->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this category?');">
                                        <i class="bi bi-trash-fill"></i>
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

@push('script')

    <script>
    $(document).ready(function () {
        $('.toggle-status').on('change', function () {
            let categoryId = $(this).data('id');
            let status = $(this).is(':checked') ? 1 : 0;

            $.ajax({
                url: "{{ route('category.update.home') }}",
                type: "PUT",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: categoryId,
                    show_home: status
                },
                success: function (response) {
                    if(response.status == 1){
                        toastr.success(response.message);
                    }else if(response.status == 0){
                        toastr.warning(response.message);
                    }
                },
                error: function () {
                    toastr.error("Error! Something went wrong.");
                }
            });
        });
    });
    </script>
        
@endpush
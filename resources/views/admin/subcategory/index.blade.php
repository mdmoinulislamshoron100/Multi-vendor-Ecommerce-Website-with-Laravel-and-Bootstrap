@extends('admin.layout.app')

@section('title')
    AuroShop-admin-subcategory
@endsection


@section('main-content') 

<main>
    <div class="container-fluid px-4">

        <h2 class="my-4">Subcategory</h2>

        <div class="card">
            
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">View Subcategories</h5>
                <a href="{{route('subcategory.create')}}" class="btn btn-sm btn-primary">Add Subcategory</a>
            </div>

            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>Subcategory Name</th>
                            <th>Category Name</th>
                            <th>Commission</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Subcategory Name</th>
                            <th>Category Name</th>
                            <th>Commission</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </tfoot>
                    
                    <tbody>
                        @foreach ($subcategories as $subcategory)
                        <tr>
                            <td>{{ $subcategory->name }}</td>

                            <td>{{ $subcategory->category->name ?? 'No Category' }}</td>

                            <td>{{ $subcategory->category->commission ?? '0' }}%</td>

                            <td>
                                @if ($subcategory->status == 1)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>{{ $subcategory->created_at->format('d M Y') }}</td>

                            <td class="text-center">
                                <a href="{{ route('subcategory.edit', $subcategory->id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('subcategory.destroy', $subcategory->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this subcategory?');">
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
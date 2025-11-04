@extends('vendor.layout.app')

@section('title')
    AuroShop-vendor-viewproduct
@endsection


@section('main-content') 

<main>
    <div class="container-fluid px-4">
        
        <h2 class="my-4">Product</h2>

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">View products</h5>
                <a href="{{route('product.create')}}" class="btn btn-sm btn-primary">Add Product</a>
            </div>
            
            <div class="card-body">
                {{-- <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Sub Category</th>
                            <th>Stock</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Product</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Sub Category</th>
                            <th>Stock</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        <tr>
                            <td>
                                <img src="{{ asset('product/p1.jpg') }}" style="width:80px;" alt="product image">
                            </td>
                            <td>High quality shoe</td>
                            <td>Fashion</td>
                            <td>Shoe</td>
                            <td>23</td>
                            <td>Lorem ipsum dolor sit amet consectetur.</td>
                            <td class="text-center">
                                <a href="{{ route('product.edit',1) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
                                <a href="#" class="btn btn-sm btn-danger"><i class="bi bi-trash3-fill"></i></a>
                            </td>
                        </tr>
                    </tbody>
                </table> --}}

                <table id="datatablesSimple" class="table table-striped">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Sub Category</th>
                            <th>Stock</th>
                            <th>Price ($)</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Product</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Sub Category</th>
                            <th>Stock</th>
                            <th>Price ($)</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    @if($product->product_image)
                                        <img src="{{ asset('storage/' . $product->product_image) }}" style="width:80px; height:80px;" alt="product image">
                                    @else
                                        <img src="{{ asset('product/default_product_image.png') }}" style="width:80px; height:80px;" alt="default image">
                                    @endif
                                </td>
                                <td>{{ Str::limit($product->title, 15) }}</td>
                                <td>{{ $product->category ? Str::limit($product->category->name, 13) : '-' }}</td>
                                <td>{{ $product->subcategory ? Str::limit($product->subcategory->name, 13) : '-' }}</td>
                                <td>{{ $product->quantity }}</td>
                                <td>${{ number_format($product->price, 2) }}</td>
                                <td>
                                    @if($product->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $product->created_at->format('d M, Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('product.edit', $product->id) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('product.destroy', $product->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" id="delete">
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


@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
$(document).on('click', '#delete', function(e) {
    e.preventDefault();
    var form = $(this).closest('form');

    Swal.fire({
        title: 'Are you sure?',
        text: "Delete This Product?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
</script>


@endpush
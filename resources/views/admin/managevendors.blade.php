@extends('admin.layout.app')

@section('title')
    AuroShop-admin-managevendors
@endsection



@section('main-content') 

<main>
    <div class="container-fluid px-4">
        
        <h2 class="my-4">View Vendors</h2>

        <div class="card">
            
            <div class="card-body">
                <table id="datatablesSimple">

                    <thead>
                        <tr>
                            <th>Sr No.</th>
                            <th>Vendor Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Is Verified</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                        
                    <tfoot>
                        <tr>
                            <th>Sr No.</th>
                            <th>Vendor Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Is Verified</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </tfoot>

                    <tbody>
                        @foreach ($vendors as $index => $vendor)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $vendor->name }}</td>
                            <td>{{ $vendor->email }}</td>
                            <td>{{ $vendor->phone }}</td>
                            <td>{{ $vendor->address }}</td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input toggle-status" type="checkbox"
                                        data-id="{{ $vendor->id }}"
                                        {{ $vendor->status == 1 ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td class="text-center">
                                <a class="btn btn-sm toggle-blocked {{ $vendor->is_blocked == 1 ? 'btn-success' : 'btn-danger' }}" 
                                data-id="{{ $vendor->id }}" title="{{ $vendor->is_blocked == 1 ? 'Unblocked' : 'Blocked' }}">
                                    <span class="icon-area">
                                        @if($vendor->is_blocked == 1)
                                            <i class="bi bi-unlock-fill"></i>
                                        @else
                                            <i class="bi bi-ban"></i>
                                        @endif
                                    </span>
                                </a>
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
            let vendorId = $(this).data('id');
            let status = $(this).is(':checked') ? 1 : 0;

            $.ajax({
                url: "{{ route('verify.vendor') }}",
                type: "PUT",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: vendorId,
                    status: status
                },
                success: function (response) {
                    if (response.status == 1) {
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function () {
                    toastr.error("Error! Something went wrong.");
                }
            });
        });

        $(document).on('click', '.toggle-blocked', function(e){
            e.preventDefault();

            let button = $(this);
            let icon = button.find('.icon-area');
            let vendorId = button.data('id');

            if(!confirm('Are you sure you want to block/unblock this vendor?')) return;

            icon.html('<i class="bi bi-arrow-repeat spin"></i>');

            $.ajax({
                url: "{{ route('blockstatus.vendor') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    _method: "PUT",
                    id: vendorId
                },
                success: function(response) {
                    if(response.is_blocked == 1){
                        button.removeClass('btn-danger').addClass('btn-success');
                        button.attr('title', 'Unblocked');
                        icon.html('<i class="bi bi-unlock-fill"></i>');
                        toastr.success(response.message);
                    } else {
                        button.removeClass('btn-success').addClass('btn-danger');
                        button.attr('title', 'Blocked');
                        icon.html('<i class="bi bi-ban"></i>');
                        toastr.error(response.message);
                    }
                },
                error: function() {
                    toastr.error("Something went wrong! Try again.");
                }
            });
        });

    });
</script>
@endpush

@push('style')
<style>
    .spin {
        animation: spin 0.7s linear infinite;
    }
    @keyframes spin {
        100% { transform: rotate(360deg); }
    }
</style>    
@endpush
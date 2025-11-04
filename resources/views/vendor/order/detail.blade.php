@extends('vendor.layout.app')

@section('title')
    AuroShop-vendor-ordersdetail
@endsection


@section('main-content')
<main>
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center my-4 flex-wrap gap-2">
            <h2 class="mb-0">Order Details</h2>
            <a href="{{ route('orders.vendor') }}" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-arrow-left"></i> Back to Orders
            </a>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body d-flex justify-content-between flex-wrap align-items-start gap-3">
                <div>
                    <h6 class="mb-1 fw-bold">Order No: <span class="text-primary">#{{ $order->order_no }}</span></h6>
                    <small class="text-muted">Placed on: {{ $order->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</small>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light fw-bold">
                        <i class="bi bi-bag me-2"></i> Items in this Order
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orderItems as $item)
                                        <tr>
                                            <td style="min-width: 220px;">
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ asset('storage/' . $item->product->product_image) }}"
                                                        alt="{{ $item->product->title }}"
                                                        class="rounded me-3"
                                                        style="width:70px; height:50px; object-fit:cover;">
                                                    <span class="text-wrap">{{ $item->product->title ?? 'Deleted Product' }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>${{ number_format($item->price, 2) }}</td>
                                            <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                            <td>
                                                <span class="badge
                                                    @switch($item->status)
                                                        @case('pending') bg-warning text-dark @break
                                                        @case('processing') bg-primary @break
                                                        @case('completed') bg-success @break
                                                        @case('cancelled') bg-danger @break
                                                        @default bg-secondary
                                                    @endswitch
                                                ">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </td>

                                            <td class="text-center">
                                                @if ($item->status === 'pending')
                                                    <a href="javascript:void(0)" 
                                                    class="btn btn-sm btn-primary start-processing" 
                                                    data-id="{{ $item->id }}" 
                                                    title="Start Processing">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                    </a>

                                                    <a href="{{ route('order.updateCancelled', $item->id) }}" 
                                                    class="btn btn-sm btn-danger" 
                                                    title="Cancel Order"
                                                    onclick="return confirm('Are you sure you want to cancel this order?')">
                                                    <i class="bi bi-x-circle-fill"></i>
                                                    </a>

                                                @endif

                                                @if ($item->status === 'processing')
                                                    <a href="#" 
                                                    class="btn btn-sm btn-success markCompletedBtn" 
                                                    data-id="{{ $item->id }}" 
                                                    title="Mark Completed">
                                                    <i class="bi bi-check-circle-fill"></i>
                                                    </a>

                                                    <a href="{{ route('order.updateCancelled', $item->id) }}" 
                                                    class="btn btn-sm btn-danger" 
                                                    title="Cancel Order"
                                                    onclick="return confirm('Are you sure you want to cancel this order?')">
                                                    <i class="bi bi-x-circle-fill"></i>
                                                    </a>
                                                @endif

                                                @if ($item->status === 'completed')
                                                    <span class="badge bg-success">Completed</span>
                                                @endif

                                                @if ($item->status === 'cancelled')
                                                    <span class="badge bg-danger">Cancelled</span>
                                                @endif
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">No items found for this vendor.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-light fw-bold">
                        <i class="bi bi-receipt me-2"></i> Order Summary
                    </div>
                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span>{{ $vendorShipping > 0 ? '$' . number_format($vendorShipping, 2) : 'Free' }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total</span>
                            <span class="text-success">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-header bg-light fw-bold">
                        <i class="bi bi-geo-alt me-2"></i> Shipping Details
                    </div>

                    <div class="card-body">
                        <p class="mb-1"><strong>Name:</strong> {{$order->billing->name}}</p>
                        <p class="mb-1"><strong>Address:</strong> {{$order->billing->address}}</p>
                        <p class="mb-1"><strong>Email:</strong> {{$order->billing->email}}</p>
                        <p class="mb-0"><strong>Phone:</strong> {{$order->billing->phone}}</p>
                        <p class="mb-0"><strong>City:</strong> {{$order->billing->city}}</p>
                        <p class="mb-0"><strong>Country:</strong> {{$order->billing->country}}</p>
                    </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light fw-bold">
                        <i class="bi bi-credit-card me-2"></i> Payment Info
                    </div>
                <div class="card-body">
                @php
                    $paymentMethod = match($order->payment_mode) {
                        'cod'            => 'Cash On Delivery',
                        'mobile_payment' => 'Mobile Payment',
                        'credit_card'    => 'Credit Or Debit Card',
                        default          => '-N/A-'
                    };
                @endphp
                    <p class="mb-1"><strong>Method: </strong>{{ $paymentMethod }}</p>
                    <p class="mb-0 fw-bold">Payment: {{$order->payment_status}}</p>
                </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('script')
<script>
$(document).ready(function() {

    $(document).on('click', '.start-processing', function(e) {
        e.preventDefault();
        let orderItemId = $(this).data('id');

        $.ajax({
            url: "{{ route('order.updatePending') }}",
            type: "POST",
            data: {
                id: orderItemId,
                status: "processing"
            },
            success: function(response) {
                if (response.status === 'success') {
                    showSuccess(response.message);
                    location.reload();
                } else {
                    showError(response.message || 'Something went wrong! Status not updated');
                }
            },
            error: function(xhr) {
                showError(xhr.responseJSON?.message || "Something went wrong, Status not updated!");
                console.log(xhr.responseText);
            }
        });
    });

    $('.markCompletedBtn').on('click', function(e) {
        e.preventDefault();

        let orderId = $(this).data('id');

        $.ajax({
            url: "{{ route('order.updateCompleted') }}",
            type: "POST",
            data: {
                id: orderId,
                status: 'completed'
            },
            success: function(response) {
                if (response.status === 'success') {
                    showSuccess(response.message);
                    location.reload();
                } else {
                    showError(response.message || 'Something went wrong! Status not updated');
                }
            },
            error: function(xhr) {
                showError(xhr.responseJSON?.message || "Something went wrong, Status not updated!");
                console.log(xhr.responseText);
            }
        });
    });

});
</script>
@endpush
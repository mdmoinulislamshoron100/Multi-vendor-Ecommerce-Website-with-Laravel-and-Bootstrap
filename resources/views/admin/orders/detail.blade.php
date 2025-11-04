@extends('admin.layout.app')

@section('title', 'AuroShop - Admin Order Detail')

@section('main-content')
<main>
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center my-4">
            <h2>Order Detail</h2>
            <a href="{{ route('orders.admin') }}" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-arrow-left"></i> Back to Orders
            </a>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <h6 class="mb-1">Order ID: 
                                    <span class="text-primary">#{{ $order->order_no }}</span>
                                </h6>
                                <small class="text-muted">
                                    {{ $order->created_at->format('d M Y, h:i A') }}
                                </small>
                            </div>
                            <span class="badge 
                                @switch($order->status)
                                    @case('pending') bg-warning text-dark @break
                                    @case('processing') bg-primary @break
                                    @case('completed') bg-success @break
                                    @case('cancelled') bg-danger @break
                                    @default bg-secondary
                                @endswitch">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>

                        <h6 class="fw-bold mb-3">Items in Order</h6>

                        <div class="table-responsive">
                            <table class="table align-middle table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->orderitems as $item)
                                        <tr>
                                            <td style="min-width: 200px;">
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ $item->product && $item->product->product_image 
                                                        ? asset('storage/' . $item->product->product_image)
                                                        : asset('product/default_product_image.png') }}"
                                                        class="rounded me-2"
                                                        style="width:70px; height:50px; object-fit:cover;">
                                                    <span class="text-wrap">
                                                        {{ $item->product->title ?? $item->title }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>${{ number_format($item->price, 2) }}</td>
                                            <td>${{ number_format($item->grand_total, 2) }}</td>
                                            <td>
                                                <span class="badge 
                                                    @switch($item->status)
                                                        @case('pending') bg-warning text-dark @break
                                                        @case('processing') bg-primary @break
                                                        @case('completed') bg-success @break
                                                        @case('cancelled') bg-danger @break
                                                        @default bg-secondary
                                                    @endswitch">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-12 mt-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light fw-bold">Order Summary</div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <span>Subtotal</span>
                            <span>${{ number_format($order->grand_total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Shipping</span>
                            <span>${{ number_format($order->shipping_charge, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold border-top pt-2">
                            <span>Total</span>
                            <span class="text-success">
                                ${{ number_format($order->total, 2) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light fw-bold">Shipping Details</div>
                    <div class="card-body">
                        <p class="mb-1 fw-bold"><strong>Name :</strong>{{ $order->billing->name ?? 'N/A' }}</p>
                        <p class="mb-1"><strong>Phone:</strong> {{ $order->billing->phone ?? 'N/A' }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ $order->billing->email ?? 'N/A' }}</p>
                        <p class="mb-1"><strong>Address:</strong> {{ $order->billing->address ?? 'N/A' }}</p>
                        <p class="mb-1"><strong>City:</strong> {{ $order->billing->city ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>
@endsection

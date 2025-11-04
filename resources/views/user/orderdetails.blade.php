@extends('user.layout.app')

@section('title')
    AuroShop-order-details
@endsection


@section('main-content') 

<main>
    <div class="container-fluid px-4">


        <div class="d-flex justify-content-between align-items-center my-4">
            <h2>Order Details</h2>
            <a href="{{ route('order.history.user') }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-arrow-left"></i> Back to Orders</a>
        </div>


        <div class="row">

            <div class="col-lg-8">
            <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                <div>
                    <h6 class="mb-1">Order ID: <span class="text-primary">#{{ $order->order_no }}</span></h6>
                    <small class="text-muted">Placed on: {{ $order->created_at->timezone('Asia/Dhaka')->format('d M, Y h:i A') }}</small>
                </div>
                    @php
                        $statusClass = match($order->status) {
                            'pending' => 'bg-warning text-dark',
                            'processing' => 'bg-primary',
                            'completed' => 'bg-success',
                            'cancelled' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    @endphp

                    <span class="badge {{ $statusClass }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <h6 class="fw-bold mb-3">Items in Order</h6>
                <table class="table align-middle">
                <thead>
                    <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                    </tr>
                </thead>
                <tbody>

                @foreach($order->orderitems as $item)
                    <tr>
                    <td>
                        <div class="d-flex align-items-center mb-2">
                            @if($item->product?->product_image)
                                <img src="{{ asset('storage/' . $item->product->product_image) }}" 
                                    class="rounded me-2" style="width:15%;">
                            @endif
                            <span>{{ $item->product?->title ?? 'Product not found' }}</span>
                        </div>
                    </td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->price,2) }}</td>
                    <td>${{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach

                </tbody>
                </table>

            </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
            <div class="card-header bg-light fw-bold">Order Summary</div>
            <div class="card-body">
                <div class="d-flex justify-content-between">
                <span>Subtotal</span>
                <span>$ {{ number_format($order->grand_total,2) }} </span>
                </div>
                <div class="d-flex justify-content-between">
                <span>Shipping</span>
                <span>{{number_format($order->shipping_charge,2)}}</span>
                </div>
                <div class="d-flex justify-content-between fw-bold border-top pt-2">
                <span>Total</span>
                <span class="text-success">$ {{ number_format($order->total, 2) }} </span>
                </div>
            </div>
            </div>

            <div class="card shadow-sm mb-4">
            <div class="card-header bg-light fw-bold">Shipping Details</div>
            <div class="card-body">
                <p class="mb-1"><strong>Name:</strong> {{$order->billing->name}}</p>
                <p class="mb-1"><strong>Address:</strong> {{$order->billing->address}}</p>
                <p class="mb-1"><strong>Email:</strong> {{$order->billing->email}}</p>
                <p class="mb-0"><strong>Phone:</strong> {{$order->billing->phone}}</p>
                <p class="mb-0"><strong>City:</strong> {{$order->billing->city}}</p>
                <p class="mb-0"><strong>Country:</strong> {{$order->billing->country}}</p>
            </div>
            </div>

            <div class="card shadow-sm">
            <div class="card-header bg-light fw-bold">Payment Info</div>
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
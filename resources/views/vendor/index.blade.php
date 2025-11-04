@extends('vendor.layout.app')

@section('title')
    AuroShop-vendor-dashboard
@endsection


@section('main-content') 

<main>
    <div class="container-fluid px-4">

        <h2 class="my-4">Dashboard</h2>

        <div class="row g-4 mb-5 text-center">
            <div class="col-xl-4 col-md-6">
                <div class="card bg-primary text-white shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h6>Total Items Order</h6>
                        <h2 class="fw-bold">{{ $totalOrders }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="card bg-success text-white shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h6>Total Sales</h6>
                        <h2 class="fw-bold">${{ number_format($totalSales, 2) }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="card bg-danger text-white shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h6>Pending Items Order</h6>
                        <h2 class="fw-bold">{{ $pendingOrders }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="card bg-info text-white shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h6>Total Products</h6>
                        <h2 class="fw-bold">{{ $totalProducts }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="card bg-secondary text-white shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h6>Completed Items Order</h6>
                        <h2 class="fw-bold">{{ $completedOrders }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="card bg-warning text-dark shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h6>Processing Items Order</h6>
                        <h2 class="fw-bold">{{ $processing }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Orders</h5>
                <a href="{{route('orders.vendor')}}" class="btn btn-sm btn-primary rounded-pill">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Order No.</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $item)
                                @php
                                    $statusClass = match($item->vendor_status) {
                                        'pending' => 'bg-warning text-dark',
                                        'processing' => 'bg-primary',
                                        'completed' => 'bg-success',
                                        'cancelled' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <tr>
                                    <td>{{ $item->order->order_no }}</td>
                                    <td>{{ $item->order->created_at->timezone('Asia/Dhaka')->format('d M, Y h:i A') }}</td>
                                    <td>${{ number_format($item->vendor_total, 2) }}</td>
                                    <td>
                                        <span class="badge {{ $statusClass }}">
                                            {{ ucfirst($item->vendor_status) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{route('detail.orders.vendor', $item->order->order_no)}}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No order found yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    </div>
</main>

@endsection
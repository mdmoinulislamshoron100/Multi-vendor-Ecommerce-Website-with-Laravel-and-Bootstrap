@extends('admin.layout.app')

@section('title')
    AuroShop-admin-dashboard
@endsection


@section('main-content') 

<main>
    <div class="container-fluid px-4">

        <h2 class="my-4">Dashboard</h2>

        <div class="row text-center">

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-primary text-white shadow">
                    <div class="card-body">
                        <h5>Total Orders</h5>
                        <h3 class="card-title mb-2">{{$totalOrders}}</h3>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-success text-white shadow">
                    <div class="card-body">
                        <h5>Total Commission</h5>
                        <h3 class="card-title mb-2">${{number_format($totalCommission, 2)}}</h3>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-warning text-dark shadow">
                    <div class="card-body">
                        <h5>Total Users</h5>
                        <h3 class="card-title mb-2">{{$totalUsers}}</h3>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-danger text-white shadow">
                    <div class="card-body">
                        <h5>Total Vendors</h5>
                        <h3 class="card-title mb-2">{{$totalVendors}}</h3>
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
                                <th>Customer Name</th>
                                <th>Phone</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Commission</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->order_no }}</td>
                                <td>{{ $order->billing->name }}</td>
                                <td>{{ $order->billing->phone }}</td>
                                <td>{{ $order->created_at }}</td>
                                <td>${{ $order->grand_total }}</td>
                                <td>${{ $order->orderitems->sum('commission_amount') }}</td>
                                <td>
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
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('detail.orders.admin', $order->id) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</main>

@endsection
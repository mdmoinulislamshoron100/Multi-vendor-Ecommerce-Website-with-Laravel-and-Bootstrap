@extends('admin.layout.app')

@section('title')
    AuroShop-admin-orders
@endsection



@section('main-content') 

<main>
    <div class="container-fluid px-4">
        
        <h2 class="my-4">View Orders</h2>

        <div class="card">
            
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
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
                    <tfoot>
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
                    </tfoot>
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
</main>

@endsection
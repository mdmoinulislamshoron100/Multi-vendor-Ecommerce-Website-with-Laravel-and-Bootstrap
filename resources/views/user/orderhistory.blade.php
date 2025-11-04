@extends('user.layout.app')

@section('title')
    AuroShop-order-history
@endsection


@section('main-content') 

<main>
    <div class="container-fluid px-4">
        
        <h2 class="my-4">Order History</h2>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Order History</h5>
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </tfoot>
                    <tbody>

                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->order_no }}</td>

                                <td>{{ $order->created_at->timezone('Asia/Dhaka')->format('d M, Y h:i A') }}</td>

                                <td>${{ number_format($order->total, 2) }}</td>

                                <td>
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
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('order.details.user', $order->order_no) }}" class="btn btn-sm btn-info">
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
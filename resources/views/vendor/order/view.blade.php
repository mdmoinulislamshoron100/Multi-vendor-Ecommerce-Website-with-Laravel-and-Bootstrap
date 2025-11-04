@extends('vendor.layout.app')

@section('title')
    AuroShop-vendor-vieworder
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
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Order No.</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        
                        @foreach ($orders as $item)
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
                        @endforeach

                    </tbody>
                </table>
            </div>

        </div>

    </div>
</main>

@endsection
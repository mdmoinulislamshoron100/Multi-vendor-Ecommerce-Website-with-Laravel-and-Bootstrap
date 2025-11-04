@extends('user.layout.app')

@section('title')
    AuroShop-dashboard
@endsection


@section('main-content') 

<main>
    <div class="container-fluid px-4">

        <h2 class="my-4">Dashboard</h2>

        <div class="row">

            <div class="col-xl-6 col-md-6 mb-4 d-flex">
                <div class="card bg-info text-white text-center flex-fill">
                    <div class="card-body d-flex flex-column justify-content-center">
                        <img src="{{asset('icon/user-icon.png')}}" 
                            alt="user-icon" 
                            class="img-fluid rounded-circle mx-auto mb-3"
                            style="width: 180px; height: 180px; object-fit: cover;">
                        <p class="fw-bold fs-4 mb-0">
                            @if(Auth::check())
                                {{ Auth::user()->billing?->name ?? 'Not provided yet' }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-md-6 mb-4 d-flex">
                <div class="card bg-success text-white flex-fill">
                    <div class="card-body d-flex flex-column justify-content-center px-5">
                        <h5 class="mb-2">Billing Address</h5>
                        
                        @if(Auth::check())
                            <p class="mb-2">
                                <strong>Address:</strong>
                                {{ Auth::user()->billing?->address ?? 'Not provided yet' }}
                            </p>
                            <p class="mb-1">
                                <strong>Email:</strong> 
                                {{ Auth::user()->billing?->email ?? 'Not provided yet' }}
                            </p>
                            <p class="mb-1">
                                <strong>Phone:</strong> 
                                {{ Auth::user()->billing?->phone ?? 'Not provided yet' }}
                            </p>
                            <p class="mb-1">
                                <strong>City:</strong> 
                                {{ Auth::user()->billing?->city ?? 'Not provided yet' }}
                            </p>
                            <p class="mb-0">
                                <strong>Country:</strong> 
                                {{ Auth::user()->billing?->country ?? 'Not provided yet' }}
                            </p>
                        @endif

                    </div>
                </div>
            </div>

        </div>


        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Orders</h5>
                <a href="{{route('order.history.user')}}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @forelse ($orders as $order)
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
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">No orders found.</td>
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
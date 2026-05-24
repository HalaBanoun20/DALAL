@extends('layouts.admin')

@section('title', 'Order Details #' . $order->order_number . ' - Dalal23')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <h1 class="page-title mb-0">Order Details #{{ $order->order_number }}</h1>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Orders
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h3><i class="fas fa-info-circle"></i> Order Information</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Order Number:</th>
                        <td><strong>#{{ $order->order_number }}</strong></td>
                    </tr>
                    <tr>
                        <th>Order Date:</th>
                        <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge badge-{{ $order->status }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Payment Method:</th>
                        <td>{{ $order->payment_method ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Payment Status:</th>
                        <td>
                            <span class="badge badge-{{ $order->payment_status ?? 'pending' }}">
                                {{ ucfirst($order->payment_status ?? 'Pending') }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h3><i class="fas fa-user"></i> Customer Details</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Name:</th>
                        <td>{{ $order->customer_name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $order->customer_email }}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{ $order->customer_phone ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td>{{ $order->shipping_address ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h3><i class="fas fa-box"></i> Order Items</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>
                            @if($item->perfume && $item->perfume->image)
                                <img src="{{ asset('storage/' . $item->perfume->image) }}" alt="{{ $item->name ?? $item->perfume->name }}" class="thumbnail">
                            @else
                                <div class="thumbnail thumbnail-placeholder"><i class="fas fa-spray-can"></i></div>
                            @endif
                        </td>
                        <td>{{ $item->name ?? $item->perfume->name }}</td>
                        <td>{{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    @if($order->subtotal)
                    <tr>
                        <th colspan="4" class="text-end">Subtotal:</th>
                        <td>{{ number_format($order->subtotal, 2) }}</td>
                    </tr>
                    @endif
                    @if($order->shipping_cost)
                    <tr>
                        <th colspan="4" class="text-end">Shipping:</th>
                        <td>{{ number_format($order->shipping_cost, 2) }}</td>
                    </tr>
                    @endif
                    @if($order->discount)
                    <tr>
                        <th colspan="4" class="text-end">Discount:</th>
                        <td>-{{ number_format($order->discount, 2) }}</td>
                    </tr>
                    @endif
                    <tr class="table-active">
                        <th colspan="4" class="text-end">Total:</th>
                        <td><strong>{{ number_format($order->total, 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-edit"></i> Update Order Status</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="row g-3">
            @csrf
            @method('PATCH')
            <div class="col-md-4">
                <select name="status" class="form-control" required>
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-sync"></i> Update Status</button>
            </div>
        </form>
    </div>
</div>
@endsection

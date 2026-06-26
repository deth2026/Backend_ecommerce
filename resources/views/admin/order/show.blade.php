@extends('admin.layouts.app')

@section('title', 'Order #' . $order->id)
@section('page-title', 'Order #' . $order->id)

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-light btn-sm mb-2">
                <i class="bi bi-arrow-left me-1"></i> Back to Orders
            </a>
            <h4 class="fw-bold mb-1">Order{{ $order->id }}</h4>
            <p class="text-muted small mb-0">Placed on {{ $order->created_at->format('F j, Y \a\t g:i A') }}</p>
        </div>
        <div>
            @php
                $statusClass = match($order->status) {
                    'pending' => 'bg-warning bg-opacity-10 text-warning',
                    'processing' => 'bg-info bg-opacity-10 text-info',
                    'completed' => 'bg-success bg-opacity-10 text-success',
                    'cancelled' => 'bg-danger bg-opacity-10 text-danger',
                    default => 'bg-secondary bg-opacity-10 text-secondary',
                };
            @endphp
            <span class="badge {{ $statusClass }} px-3 py-2 rounded-pill">{{ ucfirst($order->status) }}</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-semibold mb-0">Order Items</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Product</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th class="text-end pe-4">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->items as $item)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                @if($item->product?->image)
                                                    <img src="{{ asset('storage/products/' . $item->product->image) }}" alt="{{ $item->product?->name ?? 'Deleted Product' }}" class="rounded" width="48" height="48" style="object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                                                        <i class="bi bi-box-seam text-muted"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-medium">{{ $item->product?->name ?? 'Deleted Product' }}</div>
                                                    @if($item->product)
                                                        @if($item->product->stock > 0)
                                                            <span class="badge bg-success bg-opacity-10 text-success mt-1">In stock: {{ $item->product->stock }}</span>
                                                        @else
                                                            <span class="badge bg-danger bg-opacity-10 text-danger mt-1">Out of stock</span>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>${{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td class="text-end pe-4 fw-semibold">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">No items in this order.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="3" class="ps-4 fw-semibold text-end">Total</td>
                                    <td class="pe-4 fw-bold text-success">${{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-semibold mb-0">Customer Info</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:44px;height:44px;font-weight:600;">
                            {{ strtoupper(substr($order->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <p class="fw-semibold mb-0">{{ $order->user->name ?? 'Unknown User' }}</p>
                            <p class="text-muted small mb-0">{{ $order->user->email ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="mb-3">
                        <label class="form-label text-muted small">Update Status</label>
                        <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}">
                            @csrf
                            @method('PUT')
                            <select class="form-select mb-2" name="status" onchange="this.form.submit()">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

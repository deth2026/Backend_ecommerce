@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="welcome-section p-4 mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h4 class="mb-1 fw-bold text-dark">
                    <i class="bi bi-hand-wave me-2 text-primary"></i>
                    Welcome back, Admin!
                </h4>
                <p class="text-muted mb-0">Here's what's happening with your store today.</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary-custom text-white">
                <i class="bi bi-plus-lg me-1"></i> New Product
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card orders h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="stat-icon orders">
                            <i class="bi bi-bag-fill"></i>
                        </div>
                        <span class="badge bg-light text-dark border">Total</span>
                    </div>
                    <p class="stat-label mb-1">Orders</p>
                    <p class="stat-value">{{ $totalOrders }}</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card revenue h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="stat-icon revenue">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                        <span class="badge bg-light text-dark border">All time</span>
                    </div>
                    <p class="stat-label mb-1">Revenue</p>
                    <p class="stat-value">${{ number_format($totalRevenue, 2) }}</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card users h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="stat-icon users">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <span class="badge bg-light text-dark border">Total</span>
                    </div>
                    <p class="stat-label mb-1">Users</p>
                    <p class="stat-value">{{ $totalUsers }}</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card products h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="stat-icon products">
                            <i class="bi bi-box-seam-fill"></i>
                        </div>
                        <span class="badge bg-light text-dark border">In stock</span>
                    </div>
                    <p class="stat-label mb-1">Products</p>
                    <p class="stat-value">{{ $totalProducts }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-semibold mb-0">
                        <i class="bi bi-bag-fill me-2 text-primary"></i>Latest Orders
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Order Id</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestOrders as $order)
                                    <tr>
                                        <td class="ps-4 fw-semibold">#{{ $order->id }}</td>
                                        <td>{{ $order->user->name ?? 'Unknown' }}</td>
                                        <td class="fw-semibold">${{ number_format($order->total_amount, 2) }}</td>
                                        <td>
                                            @php
                                                $statusClass = match($order->status) {
                                                    'pending' => 'bg-warning bg-opacity-10 text-warning',
                                                    'processing' => 'bg-info bg-opacity-10 text-info',
                                                    'completed' => 'bg-success bg-opacity-10 text-success',
                                                    'cancelled' => 'bg-danger bg-opacity-10 text-danger',
                                                    default => 'bg-secondary bg-opacity-10 text-secondary',
                                                };
                                            @endphp
                                            <span class="badge {{ $statusClass }} px-3 py-2 rounded-pill small">{{ ucfirst($order->status) }}</span>
                                        </td>
                                        <td class="small text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">No orders yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-semibold mb-0">
                        <i class="bi bi-folder-fill me-2 text-success"></i>Categories
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted small mb-0">Total Categories</p>
                            <p class="fw-bold mb-0" style="font-size: 1.5rem;">{{ $totalCategories }}</p>
                        </div>
                        <div class="stat-icon" style="background: #f0fdf4; color: #16a34a;">
                            <i class="bi bi-folder-fill"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-light btn-sm w-100">Manage Categories</a>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-semibold mb-0">
                        <i class="bi bi-people-fill me-2 text-warning"></i>Users
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted small mb-0">Registered Users</p>
                            <p class="fw-bold mb-0" style="font-size: 1.5rem;">{{ $totalUsers }}</p>
                        </div>
                        <div class="stat-icon" style="background: #fffbeb; color: #f59e0b;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-light btn-sm w-100">View All Orders</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

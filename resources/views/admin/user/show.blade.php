@extends('admin.layouts.app')

@section('title', 'User: ' . $user->name)
@section('page-title', 'User Details')

@section('content')
<div class="container-fluid py-4">
    <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm mb-3">
        <i class="bi bi-arrow-left me-1"></i> Back to Users
    </a>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width:80px;height:80px;font-size:2rem;font-weight:700;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <p class="text-muted small mb-3">{{ $user->email }}</p>
                    @php
                        $roleClass = match($user->role) {
                            'admin' => 'bg-danger bg-opacity-10 text-danger',
                            default => 'bg-light text-dark border',
                        };
                    @endphp
                    <span class="badge {{ $roleClass }} px-3 py-2 rounded-pill">{{ ucfirst($user->role ?? 'user') }}</span>

                    <hr class="my-4">

                    <div class="text-start">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">User ID</span>
                            <span class="fw-semibold small">#{{ $user->id }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Joined</span>
                            <span class="fw-semibold small">{{ $user->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Last Updated</span>
                            <span class="fw-semibold small">{{ $user->updated_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-semibold mb-0">
                        <i class="bi bi-person-lines-fill me-2 text-primary"></i>Profile Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Full Name</label>
                            <p class="fw-semibold mb-0">{{ $user->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Email Address</label>
                            <p class="fw-semibold mb-0">{{ $user->email }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Role</label>
                            <p class="fw-semibold mb-0">{{ ucfirst($user->role ?? 'user') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Member Since</label>
                            <p class="fw-semibold mb-0">{{ $user->created_at->format('F j, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-semibold mb-0">
                        <i class="bi bi-bag-fill me-2 text-success"></i>Recent Orders
                    </h5>
                </div>
                <div class="card-body p-0">
                    @forelse($user->orders->take(5) as $order)
                        <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                            <div>
                                <p class="fw-semibold mb-0 small">Order #{{ $order->id }}</p>
                                <p class="text-muted small mb-0">{{ $order->created_at->format('M d, Y') }}</p>
                            </div>
                            <div class="text-end">
                                <p class="fw-semibold mb-0 small">${{ number_format($order->total_amount, 2) }}</p>
                                @php
                                    $statusClass = match($order->status) {
                                        'pending' => 'bg-warning bg-opacity-10 text-warning',
                                        'processing' => 'bg-info bg-opacity-10 text-info',
                                        'completed' => 'bg-success bg-opacity-10 text-success',
                                        'cancelled' => 'bg-danger bg-opacity-10 text-danger',
                                        default => 'bg-secondary bg-opacity-10 text-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }} px-2 py-1 rounded-pill" style="font-size:0.7rem;">{{ ucfirst($order->status) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-bag-x fs-3 d-block mb-2"></i>
                            <small>No orders yet</small>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

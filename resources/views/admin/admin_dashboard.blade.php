@extends('layouts.admin_layout')

@section('title', 'Admin Dashboard - Z&B Groups')

@section('content')
<div class="container-fluid px-0">
    <!-- Page Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Dashboard Overview</h4>
            <p class="text-muted small mb-0">Z&amp;B Groups Estate Agency — Property &amp; Inquiry Summary</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.properties.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus me-1"></i> Add Property
            </a>
            <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-envelope-open-text me-1"></i> View Inquiries
            </a>
        </div>
    </div>

    <!-- Stats Cards (Same Grid & Card Structure) -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-bg-primary h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-building me-1"></i> Total Properties</h5>
                    <p class="card-text fs-4 fw-bold mb-0">{{ $totalProperties ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-tag me-1"></i> For Sale</h5>
                    <p class="card-text fs-4 fw-bold mb-0">{{ $forSaleCount ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-secondary h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-key me-1"></i> For Rent</h5>
                    <p class="card-text fs-4 fw-bold mb-0">{{ $forRentCount ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-info h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-envelope me-1"></i> New Inquiries</h5>
                    <p class="card-text fs-4 fw-bold mb-0">{{ $newInquiriesCount ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Inquiries Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-semibold">Recent Inquiries</h5>
            <a href="{{ route('admin.inquiries.index') }}" class="small text-decoration-none">All Inquiries &rarr;</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Client</th>
                            <th>Phone</th>
                            <th>Property</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentInquiries ?? [] as $inquiry)
                            <tr>
                                <td>{{ $inquiry->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $inquiry->name }}</div>
                                    <div class="small text-muted">{{ $inquiry->email }}</div>
                                </td>
                                <td>{{ $inquiry->phone }}</td>
                                <td>{{ $inquiry->property->title ?? 'General Inquiry' }}</td>
                                <td>
                                    @if ($inquiry->status === 'new')
                                        <span class="badge bg-primary">New</span>
                                    @elseif ($inquiry->status === 'contacted')
                                        <span class="badge bg-warning text-dark">Contacted</span>
                                    @else
                                        <span class="badge bg-success">Resolved</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $inquiry->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No inquiries found yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

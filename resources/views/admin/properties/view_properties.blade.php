@extends('layouts.admin_layout')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h2><i class="fas fa-eye me-2"></i> Property Details (#{{ $property->id }})</h2>
            <div>
                <a href="{{ route('admin.properties.edit', $property->id) }}" class="btn btn-primary btn-sm me-2">
                    <i class="fas fa-edit me-1"></i> Edit Property
                </a>
                <a href="{{ route('admin.properties.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Back to List
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Main Details Card -->
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 text-secondary"><i class="fas fa-info-circle me-2"></i> General Information</h5>
                    </div>
                    <div class="card-body">
                        <h3 class="text-dark fw-bold mb-3">{{ $property->title }}</h3>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Category:</strong> <span
                                        class="badge bg-secondary">{{ $property->category->name ?? 'N/A' }}</span></p>

                                <p class="mb-2">
                                    <strong>Listing Type:</strong>
                                    @php
                                        $typeColor = match ($property->type) {
                                            'sale' => 'success',
                                            'rent' => 'info text-dark',
                                            'lease' => 'warning text-dark',
                                            'installment' => 'primary',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $typeColor }} text-uppercase">{{ $property->type }}</span>
                                </p>

                                <p class="mb-2"><strong>Price:</strong> <span class="text-primary fw-bold">Rs.
                                        {{ number_format($property->price) }}</span></p>
                                <p class="mb-2"><strong>Location:</strong> {{ $property->location }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Bedrooms:</strong> {{ $property->bedrooms }}</p>
                                <p class="mb-2"><strong>Bathrooms:</strong> {{ $property->bathrooms }}</p>
                                <p class="mb-2"><strong>Area:</strong> {{ $property->area ?? 'N/A' }}</p>

                                <p class="mb-2">
                                    <strong>Status:</strong>
                                    @php
                                        $statusColor = match ($property->status) {
                                            'available' => 'success',
                                            'sold' => 'danger',
                                            'rented' => 'info text-dark',
                                            'pending' => 'warning text-dark',
                                            'inactive' => 'secondary',
                                            default => 'dark',
                                        };
                                    @endphp
                                    <span
                                        class="badge bg-{{ $statusColor }} text-capitalize">{{ $property->status }}</span>
                                </p>
                            </div>
                        </div>

                        <hr>

                        <h5 class="text-secondary mb-2">Description</h5>
                        <div class="p-3 bg-light rounded text-dark">
                            {!! nl2br(e($property->description)) !!}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Property Images Gallery Card -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 text-secondary"><i class="fas fa-images me-2"></i> Property Images
                            ({{ $property->images->count() }})</h5>
                    </div>
                    <div class="card-body">
                        @if ($property->images->count() > 0)
                            <div class="row g-2">
                                @foreach ($property->images as $img)
                                    <div class="col-6">
                                        <div class="border rounded p-1 shadow-sm position-relative bg-light">
                                            <a href="{{ asset('uploads/properties/' . $img->image) }}" target="_blank">
                                                <img src="{{ asset('uploads/properties/' . $img->image) }}"
                                                    alt="Property Image" class="img-fluid rounded w-100"
                                                    style="height: 100px; object-fit: cover;">
                                            </a>
                                            @if ($img->is_primary)
                                                <span class="position-absolute top-0 start-0 badge bg-primary m-2"
                                                    style="font-size: 9px;">Cover</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <small class="text-muted d-block mt-3 text-center">Click on any image to view full size in new
                                tab.</small>
                        @else
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-image fa-3x mb-3 text-black-50"></i>
                                <p>No images uploaded for this property.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

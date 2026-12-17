@extends('layouts.admin_layout')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h2><i class="fas fa-building me-2"></i> Manage Properties</h2>
            <a href="{{ route('admin.properties.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add New Property
            </a>
        </div>

        <!-- Success Message Alert -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-secondary"><i class="fas fa-list me-2"></i> Property Listings</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">

                    <!-- Bulk Delete Button (Initially Hidden) -->
                    <button id="bulk-delete-btn" data-url="{{ route('admin.properties.bulk-delete') }}"
                        class="btn btn-danger btn-sm mb-3 shadow-sm" style="display: none;">
                        <i class="fas fa-trash-alt me-1"></i> Delete Selected (<span id="selected-count"></span>)
                    </button>

                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="40">
                                    <input type="checkbox" id="select-all-checkbox" class="form-check-input">
                                </th>
                                <th>#</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Type</th>
                                <th>Price</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($properties as $index => $property)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="form-check-input row-checkbox"
                                            value="{{ $property->id }}">
                                    </td>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @php
                                            $firstImg =
                                                $property->images->where('is_primary', true)->first()?->image ??
                                                $property->images->first()?->image;
                                            $imgSrc = $firstImg
                                                ? asset('uploads/properties/' . $firstImg)
                                                : asset('home/assets/img/default-property.webp');
                                        @endphp
                                        <img src="{{ $imgSrc }}" alt="Property Image" class="rounded shadow-sm"
                                            style="width: 50px; height: 40px; object-fit: cover;">
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.properties.show', $property->id) }}"
                                            class="text-dark text-decoration-none fw-bold" title="View Details">
                                            {{ $property->title }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $property->category->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $typeColor = match ($property->type) {
                                                'sale' => 'success',
                                                'rent' => 'info text-dark',
                                                'lease' => 'warning text-dark',
                                                'installment' => 'primary',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $typeColor }} text-uppercase">
                                            {{ $property->type }}
                                        </span>
                                    </td>
                                    <td>Rs. {{ number_format($property->price) }}</td>
                                    <td>{{ Str::limit($property->location, 20) }}</td>
                                    <td>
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
                                        <span class="badge bg-{{ $statusColor }} text-capitalize">
                                            {{ $property->status }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <!-- View Details Button -->
                                            <a href="{{ route('admin.properties.show', $property->id) }}"
                                                class="btn btn-sm btn-outline-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <!-- Edit Button -->
                                            <a href="{{ route('admin.properties.edit', $property->id) }}"
                                                class="btn btn-sm btn-outline-primary ms-1" title="Edit Property">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <!-- Delete Button Trigger Modal -->
                                            <button type="button" class="btn btn-sm btn-outline-danger ms-1"
                                                data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                data-url="{{ route('admin.properties.destroy', $property->id) }}"
                                                title="Delete Property">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">No properties found. Click 'Add
                                        New Property' to create one.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel"><i class="fas fa-exclamation-triangle me-2"></i> Confirm
                        Delete</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="fs-5 mb-1">Are you sure you want to delete this property?</p>
                    <p class="text-muted small">This action cannot be undone and will remove all associated images.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" class="no-ajax" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" id="confirmDeleteBtn" class="btn btn-danger px-4">Yes, Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script to pass action URL to modal -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteModalEl = document.getElementById('deleteModal');
            const deleteForm = document.getElementById('deleteForm');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            let deleteUrl = '';

            deleteModalEl.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                deleteUrl = button.getAttribute('data-url');
                deleteForm.setAttribute('action', deleteUrl);
            });

            deleteForm.addEventListener('submit', function(e) {
                e.preventDefault();
                e.stopImmediatePropagation();

                if (!deleteUrl) return;

                const originalText = confirmBtn.innerHTML;
                confirmBtn.disabled = true;
                confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Processing...';

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                    'content') || '';
                const formData = new FormData(deleteForm);
                formData.set('_method', 'DELETE');

                fetch(deleteUrl, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(async (response) => {
                        const data = await response.json();
                        if (!response.ok || !data.status) {
                            throw new Error(data.message || 'Delete failed');
                        }
                        return data;
                    })
                    .then((data) => {
                        const modalInstance = bootstrap.Modal.getInstance(deleteModalEl);
                        if (modalInstance) modalInstance.hide();

                        // Row ko page reload ke baghair DOM / DataTable se remove karein
                        const rowBtn = document.querySelector(`button[data-url="${deleteUrl}"]`);
                        const row = rowBtn ? rowBtn.closest('tr') : null;
                        if (row) {
                            if ($.fn.DataTable && $.fn.DataTable.isDataTable('.table')) {
                                $('.table').DataTable().row(row).remove().draw(false);
                            } else {
                                row.remove();
                            }
                        }

                        // Browser alert() hata diya gaya hai
                        console.log(data.message || 'Property deleted successfully!');
                    })
                    .catch((error) => {
                        console.error('Delete AJAX Error:', error);
                        alert(error.message ||
                            'Kuch ghalat ho gaya! Barah-e-karam dobara koshish karein.');
                    })
                    .finally(() => {
                        confirmBtn.disabled = false;
                        confirmBtn.innerHTML = originalText;
                    });
            });
        });
    </script>
@endsection

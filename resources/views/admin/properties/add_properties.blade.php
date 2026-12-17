@extends('layouts.admin_layout')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h2><i class="fas fa-plus-circle me-2"></i> Add New Property</h2>
            <a href="{{ route('admin.properties.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back to List
            </a>
        </div>

        <!-- Validation Errors Alert -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data"
                    id="propertyForm">
                    @csrf
                    <div class="row">
                        <!-- Title -->
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-bold">Property Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                                placeholder="e.g., Luxury 1 Kanal Villa in Sector G-13" required>
                        </div>

                        <!-- Category -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Listing Type -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Listing Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="sale" {{ old('type') == 'sale' ? 'selected' : '' }}>Sale</option>
                                <option value="rent" {{ old('type') == 'rent' ? 'selected' : '' }}>Rent</option>
                                <option value="lease" {{ old('type') == 'lease' ? 'selected' : '' }}>Lease</option>
                                <option value="installment" {{ old('type') == 'installment' ? 'selected' : '' }}>
                                    Installment</option>
                            </select>
                        </div>

                        <!-- Price -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Price (PKR) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="price" class="form-control"
                                value="{{ old('price') }}" placeholder="e.g., 45000000" required>
                        </div>

                        <!-- Location -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Location <span class="text-danger">*</span></label>
                            <input type="text" name="location" class="form-control" value="{{ old('location') }}"
                                placeholder="e.g., Sector G-13/4, Islamabad" required>
                        </div>

                        <!-- Bedrooms -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Bedrooms</label>
                            <input type="number" name="bedrooms" class="form-control" value="{{ old('bedrooms', 0) }}"
                                min="0">
                        </div>

                        <!-- Bathrooms -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Bathrooms</label>
                            <input type="number" name="bathrooms" class="form-control" value="{{ old('bathrooms', 0) }}"
                                min="0">
                        </div>

                        <!-- Area -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Area</label>
                            <input type="text" name="area" class="form-control" value="{{ old('area') }}"
                                placeholder="e.g., 10 Marla / 1 Kanal">
                        </div>

                        <!-- Status -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available
                                </option>
                                <option value="sold" {{ old('status') == 'sold' ? 'selected' : '' }}>Sold</option>
                                <option value="rented" {{ old('status') == 'rented' ? 'selected' : '' }}>Rented</option>
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive
                                </option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                            <textarea name="description" rows="4" class="form-control"
                                placeholder="Enter complete property features and details..." required>{{ old('description') }}</textarea>
                        </div>

                        <!-- Multiple Images Upload with Preview & Cross Delete -->
                        <div class="col-md-12 mb-3">
                            <label for="images" class="form-label fw-bold">Property Images (Multiple) <span
                                    class="text-danger">*</span></label>
                            <input type="file" name="images[]" id="images" class="form-control" multiple
                                accept="image/png, image/jpeg, image/jpg, image/webp">
                            <small class="text-muted">Aap aik-aik karke ya ek sath multiple images select kar sakte hain.
                                Pehli image default thumbnail/cover banegi.</small>

                            <!-- Image Preview Container -->
                            <div id="image-preview-container" class="d-flex flex-wrap gap-3 mt-3"></div>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-success px-5 py-2">
                            <i class="fas fa-save me-1"></i> Save Property
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Advanced JavaScript for Cumulative Image Selection & Deletion -->
    <script>
        let dt = new DataTransfer();

        document.getElementById('images').addEventListener('change', function(e) {
            const files = e.target.files;

            // Nayi select ki hui files ko DataTransfer mein add karna
            for (let i = 0; i < files.length; i++) {
                dt.items.add(files[i]);
            }

            // Input file element ko updated DataTransfer files assign karna
            this.files = dt.files;

            // Previews render karna
            renderPreviews();
        });

        function renderPreviews() {
            const previewContainer = document.getElementById('image-preview-container');
            previewContainer.innerHTML = '';

            const files = dt.files;

            if (files.length === 0) {
                return;
            }

            Array.from(files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const wrapper = document.createElement('div');
                    wrapper.classList.add('position-relative', 'border', 'rounded', 'p-1', 'bg-light',
                        'shadow-sm');
                    wrapper.style.width = '100px';
                    wrapper.style.height = '100px';

                    wrapper.innerHTML = `
                        <img src="${e.target.result}" class="w-100 h-100 object-fit-cover rounded" alt="Preview">
                        ${index === 0 ? '<span class="position-absolute top-0 start-0 badge bg-primary m-1" style="font-size: 9px;">Cover</span>' : ''}
                        <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 p-0 d-flex align-items-center justify-content-center rounded-circle remove-img-btn shadow" data-index="${index}" style="width: 22px; height: 22px; transform: translate(35%, -35%); font-size: 11px;" title="Remove Image">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    previewContainer.appendChild(wrapper);
                }
                reader.readAsDataURL(file);
            });
        }

        // Event delegation for deleting specific image using cross button
        document.getElementById('image-preview-container').addEventListener('click', function(e) {
            if (e.target.closest('.remove-img-btn')) {
                const btn = e.target.closest('.remove-img-btn');
                const indexToRemove = parseInt(btn.getAttribute('data-index'));

                // Naya DataTransfer object banana bina removed index ke
                const newDt = new DataTransfer();
                const currentFiles = dt.files;

                for (let i = 0; i < currentFiles.length; i++) {
                    if (i !== indexToRemove) {
                        newDt.items.add(currentFiles[i]);
                    }
                }

                dt = newDt;
                document.getElementById('images').files = dt.files;
                renderPreviews();
            }
        });
    </script>
@endsection

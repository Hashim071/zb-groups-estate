@extends('layouts.admin_layout')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h2><i class="fas fa-edit me-2"></i> Edit Property (#{{ $property->id }})</h2>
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
                <form action="{{ route('admin.properties.update', $property->id) }}" method="POST"
                    enctype="multipart/form-data" id="propertyEditForm">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <!-- Title -->
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-bold">Property Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control"
                                value="{{ old('title', $property->title) }}" required>
                        </div>

                        <!-- Category -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $property->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Listing Type -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Listing Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="sale" {{ old('type', $property->type) == 'sale' ? 'selected' : '' }}>Sale
                                </option>
                                <option value="rent" {{ old('type', $property->rent) == 'rent' ? 'selected' : '' }}>Rent
                                </option>
                                <option value="lease" {{ old('type', $property->type) == 'lease' ? 'selected' : '' }}>
                                    Lease</option>
                                <option value="installment"
                                    {{ old('type', $property->type) == 'installment' ? 'selected' : '' }}>Installment
                                </option>
                            </select>
                        </div>

                        <!-- Price -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Price (PKR) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="price" class="form-control"
                                value="{{ old('price', $property->price) }}" required>
                        </div>

                        <!-- Location -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Location <span class="text-danger">*</span></label>
                            <input type="text" name="location" class="form-control"
                                value="{{ old('location', $property->location) }}" required>
                        </div>

                        <!-- Bedrooms -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Bedrooms</label>
                            <input type="number" name="bedrooms" class="form-control"
                                value="{{ old('bedrooms', $property->bedrooms) }}" min="0">
                        </div>

                        <!-- Bathrooms -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Bathrooms</label>
                            <input type="number" name="bathrooms" class="form-control"
                                value="{{ old('bathrooms', $property->bathrooms) }}" min="0">
                        </div>

                        <!-- Area -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Area</label>
                            <input type="text" name="area" class="form-control"
                                value="{{ old('area', $property->area) }}" placeholder="e.g., 10 Marla">
                        </div>

                        <!-- Status -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="available"
                                    {{ old('status', $property->status) == 'available' ? 'selected' : '' }}>Available
                                </option>
                                <option value="sold" {{ old('status', $property->status) == 'sold' ? 'selected' : '' }}>
                                    Sold</option>
                                <option value="rented"
                                    {{ old('status', $property->status) == 'rented' ? 'selected' : '' }}>Rented</option>
                                <option value="pending"
                                    {{ old('status', $property->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="inactive"
                                    {{ old('status', $property->status) == 'inactive' ? 'selected' : '' }}>Inactive
                                </option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                            <textarea name="description" rows="4" class="form-control" required>{{ old('description', $property->description) }}</textarea>
                        </div>

                        <!-- Existing Images Display & Deletion Checkboxes -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Current Images</label>
                            @if ($property->images->count() > 0)
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach ($property->images as $img)
                                        <div class="position-relative border rounded p-1 bg-light shadow-sm"
                                            style="width: 100px; height: 100px;">
                                            <img src="{{ asset('uploads/properties/' . $img->image) }}"
                                                class="w-100 h-100 object-fit-cover rounded" alt="Property Image">

                                            @if ($img->is_primary)
                                                <span class="position-absolute top-0 start-0 badge bg-primary m-1"
                                                    style="font-size: 8px;">Cover</span>
                                            @endif

                                            <!-- Delete Image Checkbox -->
                                            <div
                                                class="position-absolute bottom-0 start-0 w-100 bg-dark bg-opacity-75 text-center py-1 rounded-bottom">
                                                <div class="form-check form-check-inline m-0 text-white"
                                                    style="font-size: 11px;">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="delete_images[]" value="{{ $img->id }}"
                                                        id="del_img_{{ $img->id }}">
                                                    <label class="form-check-label text-white cursor-pointer"
                                                        for="del_img_{{ $img->id }}">Delete</label>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <small class="text-muted d-block mt-2">Jis image ko delete karna ho, uske neech wale
                                    'Delete' checkbox ko tick kar dein.</small>
                            @else
                                <p class="text-muted small">No images uploaded yet.</p>
                            @endif
                        </div>

                        <!-- Upload New Images with Live Preview & Cumulative Selection -->
                        <div class="col-md-12 mb-3">
                            <label for="images" class="form-label fw-bold">Upload New Images (Optional)</label>
                            <input type="file" name="images[]" id="images" class="form-control" multiple
                                accept="image/png, image/jpeg, image/jpg, image/webp">
                            <small class="text-muted">Aap mazeed naye images aik-aik karke ya ikathi select kar sakte
                                hain.</small>

                            <!-- New Images Preview Container -->
                            <div id="image-preview-container" class="d-flex flex-wrap gap-3 mt-3"></div>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary px-5 py-2">
                            <i class="fas fa-sync-alt me-1"></i> Update Property
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Advanced JavaScript for Cumulative New Image Selection & Deletion -->
    <script>
        let dt = new DataTransfer();

        document.getElementById('images').addEventListener('change', function(e) {
            const files = e.target.files;

            for (let i = 0; i < files.length; i++) {
                dt.items.add(files[i]);
            }

            this.files = dt.files;
            renderPreviews();
        });

        function renderPreviews() {
            const previewContainer = document.getElementById('image-preview-container');
            previewContainer.innerHTML = '';

            const files = dt.files;
            if (files.length === 0) return;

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
                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 p-0 d-flex align-items-center justify-content-center rounded-circle remove-img-btn shadow" data-index="${index}" style="width: 22px; height: 22px; transform: translate(35%, -35%); font-size: 11px;" title="Remove">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                    previewContainer.appendChild(wrapper);
                }
                reader.readAsDataURL(file);
            });
        }

        document.getElementById('image-preview-container').addEventListener('click', function(e) {
            if (e.target.closest('.remove-img-btn')) {
                const btn = e.target.closest('.remove-img-btn');
                const indexToRemove = parseInt(btn.getAttribute('data-index'));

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

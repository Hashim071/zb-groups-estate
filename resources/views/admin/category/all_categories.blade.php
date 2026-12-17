@extends('layouts.admin_layout')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h2><i class="fas fa-tags me-2"></i> Manage Categories</h2>
            <!-- Add Category Modal Trigger Button -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="fas fa-plus me-1"></i> Add New Category
            </button>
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

        <!-- Success & Error Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-secondary"><i class="fas fa-list me-2"></i> Category Listings</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <!-- Bulk Delete Button (Initially Hidden) -->
                    <button id="bulk-delete-btn" data-url="{{ route('admin.categories.bulk-delete') }}"
                        class="btn btn-danger btn-sm mb-3 shadow-sm" style="display: none;">
                        <i class="fas fa-trash-alt me-1"></i> Delete Selected
                    </button>
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="40">
                                    <input type="checkbox" id="select-all-checkbox" class="form-check-input">
                                </th>
                                <th>#</th>
                                <th>Category Name</th>
                                <th>Slug</th>
                                <th>Associated Properties</th>
                                <th>Created At</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $index => $category)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="form-check-input row-checkbox"
                                            value="{{ $category->id }}">
                                    </td>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $category->name }}</strong></td>
                                    <td><code>{{ $category->slug }}</code></td>
                                    <td>
                                        <span class="badge bg-info text-dark">{{ $category->properties_count }}
                                            Properties</span>
                                    </td>
                                    <td>{{ $category->created_at->format('d M, Y') }}</td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <!-- Edit Button Trigger Modal -->
                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal" data-bs-target="#editCategoryModal"
                                                data-name="{{ $category->name }}"
                                                data-url="{{ route('admin.categories.update', $category->id) }}"
                                                title="Edit Category">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            <!-- Delete Button Trigger Modal -->
                                            <button type="button" class="btn btn-sm btn-outline-danger ms-1"
                                                data-bs-toggle="modal" data-bs-target="#deleteCategoryModal"
                                                data-url="{{ route('admin.categories.destroy', $category->id) }}"
                                                title="Delete Category">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No categories found. Click 'Add
                                        New Category' to create one.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- 1. Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addCategoryModalLabel"><i class="fas fa-plus-circle me-2"></i> Add New
                        Category</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="add_category_name" class="form-label fw-bold">Category Name</label>
                            <input type="text" name="name" id="add_category_name" class="form-control"
                                placeholder="e.g., Farmhouse, Penthouse, Plot" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Save
                            Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 2. Edit Category Modal -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-info text-dark">
                    <h5 class="modal-title" id="editCategoryModalLabel"><i class="fas fa-edit me-2"></i> Edit Category
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editCategoryForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_category_name" class="form-label fw-bold">Category Name</label>
                            <input type="text" name="name" id="edit_category_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-sync-alt me-1"></i> Update
                            Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 3. Delete Confirmation Modal -->
    <div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteCategoryModalLabel"><i
                            class="fas fa-exclamation-triangle me-2"></i> Confirm Delete</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="fs-5 mb-1">Are you sure you want to delete this category?</p>
                    <p class="text-muted small">Categories with active properties cannot be deleted.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteCategoryForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger px-4">Yes, Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for Edit & Delete Modals -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Edit Modal Data Populate
            const editModal = document.getElementById('editCategoryModal');
            editModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const categoryName = button.getAttribute('data-name');
                const updateUrl = button.getAttribute('data-url');

                document.getElementById('edit_category_name').value = categoryName;
                document.getElementById('editCategoryForm').setAttribute('action', updateUrl);
            });

            // Delete Modal Action URL Populate
            const deleteModal = document.getElementById('deleteCategoryModal');
            deleteModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const deleteUrl = button.getAttribute('data-url');
                document.getElementById('deleteCategoryForm').setAttribute('action', deleteUrl);
            });
        });
    </script>
@endsection

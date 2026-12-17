@extends('layouts.admin_layout')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h2><i class="fas fa-envelope-open-text me-2"></i> Manage Inquiries</h2>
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
                <h5 class="mb-0 text-secondary"><i class="fas fa-list me-2"></i> Customer Inquiries List</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <!-- Bulk Delete Button (Initially Hidden) -->
                    <button id="bulk-delete-btn" data-url="{{ route('admin.inquiries.bulk-delete') }}"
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
                                <th>Sender Name</th>
                                <th>Contact Info</th>
                                <th>Property</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inquiries as $index => $inquiry)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="form-check-input row-checkbox"
                                            value="{{ $inquiry->id }}">
                                    </td>
                                    <td>{{ $inquiries->firstItem() + $index }}</td>
                                    <td>
                                        <strong>{{ $inquiry->name }}</strong>
                                    </td>
                                    <div>
                                        <small class="text-muted"><i class="fas fa-envelope me-1"></i>
                                            {{ $inquiry->email }}</small><br>
                                        <small class="text-muted"><i class="fas fa-phone me-1"></i>
                                            {{ $inquiry->phone }}</small>
                                    </div>
                                    <td>
                                        @if ($inquiry->property)
                                            <span class="badge bg-info text-dark">ID: {{ $inquiry->property_id }}</span>
                                        @else
                                            <span class="text-muted fst-italic">General Inquiry</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="d-inline-block text-truncate" style="max-width: 200px;"
                                            title="{{ $inquiry->message }}">
                                            {{ $inquiry->message }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($inquiry->status == 'new')
                                            <span class="badge bg-primary">New</span>
                                        @elseif($inquiry->status == 'contacted')
                                            <span class="badge bg-warning text-dark">Contacted</span>
                                        @else
                                            <span class="badge bg-success">Resolved</span>
                                        @endif
                                    </td>
                                    <td>{{ $inquiry->created_at->format('d M Y, h:i A') }}</td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <!-- View / Details Button -->
                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal" data-bs-target="#viewModal{{ $inquiry->id }}"
                                                title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            <!-- Update Status Dropdown -->
                                            <div class="dropdown ms-1">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false"
                                                    title="Change Status">
                                                    <i class="fas fa-sync-alt"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <form
                                                            action="{{ route('admin.inquiries.updateStatus', $inquiry->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="new">
                                                            <button type="submit"
                                                                class="dropdown-item {{ $inquiry->status == 'new' ? 'active' : '' }}">New</button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form
                                                            action="{{ route('admin.inquiries.updateStatus', $inquiry->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="contacted">
                                                            <button type="submit"
                                                                class="dropdown-item {{ $inquiry->status == 'contacted' ? 'active' : '' }}">Contacted</button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form
                                                            action="{{ route('admin.inquiries.updateStatus', $inquiry->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="resolved">
                                                            <button type="submit"
                                                                class="dropdown-item {{ $inquiry->status == 'resolved' ? 'active' : '' }}">Resolved</button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>

                                            <!-- Delete Button -->
                                            <form action="{{ route('admin.inquiries.destroy', $inquiry->id) }}"
                                                method="POST" class="ms-1"
                                                onsubmit="return confirm('Are you sure you want to delete this inquiry?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Delete Inquiry">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal for Viewing Full Inquiry Details -->
                                <div class="modal fade" id="viewModal{{ $inquiry->id }}" tabindex="-1"
                                    aria-labelledby="viewModalLabel{{ $inquiry->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="viewModalLabel{{ $inquiry->id }}">Inquiry
                                                    Details (#{{ $inquiry->id }})</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-content px-4 py-3 border-0">
                                                <p><strong>Name:</strong> {{ $inquiry->name }}</p>
                                                <p><strong>Email:</strong> {{ $inquiry->email }}</p>
                                                <p><strong>Phone:</strong> {{ $inquiry->phone }}</p>
                                                <p><strong>Property Reference:</strong>
                                                    {{ $inquiry->property_id ? 'Property ID: ' . $inquiry->property_id : 'General Inquiry' }}
                                                </p>
                                                <p><strong>Status:</strong> <span
                                                        class="badge bg-{{ $inquiry->status == 'new' ? 'primary' : ($inquiry->status == 'contacted' ? 'warning text-dark' : 'success') }}">{{ ucfirst($inquiry->status) }}</span>
                                                </p>
                                                <p><strong>Received On:</strong>
                                                    {{ $inquiry->created_at->format('d M Y, h:i A') }}</p>
                                                <hr>
                                                <p><strong>Message:</strong></p>
                                                <div class="p-3 bg-light rounded text-dark">
                                                    {{ $inquiry->message }}
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm"
                                                    data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">No inquiries found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Links -->
                <div class="d-flex justify-content-end mt-3">
                    {{ $inquiries->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

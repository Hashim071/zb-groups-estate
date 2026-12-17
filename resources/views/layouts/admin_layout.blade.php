<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('home/assets/img/zb-logo-white.png') }}">

    {{-- ✅ Bootstrap CSS --}}
    <link rel="stylesheet" href="{{ asset('admin/assets/css/bootstrap.min.css') }}">

    {{-- ✅ FontAwesome --}}
    <link rel="stylesheet" href="{{ asset('admin/assets/css/all.min.css') }}">

    {{-- ✅ Custom Styles --}}
    <link rel="stylesheet" href="{{ asset('admin/assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

</head>

<body>
    <!-- Sidebar Open -->
    <div class="sidebar" id="sidebar">
        <!-- Sidebar Close -->
        {{-- <div id="sidebar" class="sidebar collapsed"> --}}
        <h4 class="p-3">
            <i class="fas fa-tachometer-alt"></i>
            <span class="sidebar-text">Dashboard</span>
        </h4>

        <!-- menu items -->
        <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i> <span
                class="sidebar-text">Dashboard</span></a>

        <a href="{{ route('admin.categories.index') }}"><i class="fas fa-tags"></i> <span
                class="sidebar-text">Categories</span></a>

        <a href="{{ route('admin.properties.index') }}"><i class="fas fa-building"></i> <span
                class="sidebar-text">Properties</span></a>

        <a href="{{ route('admin.inquiries.index') }}"><i class="fas fa-envelope-open-text"></i> <span
                class="sidebar-text">Inquiries</span></a>

        <a href="{{ route('admin.settings.edit') }}"><i class="fas fa-cogs"></i> <span
                class="sidebar-text">Settings</span></a>
    </div>


    <!-- Main Content -->
    <div class="content">
        <nav class="navbar navbar-light bg-light mb-4 rounded">
            <div class="container-fluid">
                <!-- ✅ Toggle Button -->
                <button class="btn btn-outline-secondary btn-sm" id="toggleBtn">
                    <i class="fas fa-bars"></i>
                </button>

                @php
                    $adminUser = Auth::guard('admin')->user();
                    $avatarUrl =
                        $adminUser && !empty($adminUser->avatar) ? asset('uploads/admins/' . $adminUser->avatar) : null;
                @endphp

                <span class="navbar-brand ms-2">Welcome, {{ $adminUser->name ?? 'Admin' }}</span>
                <!-- Light/Dark Mode Toggle Button -->
                <button id="theme-toggle">🌙 </button>

                <!-- ✅ Profile Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-light p-1 rounded-circle border-0" type="button" id="profileDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        @if ($avatarUrl)
                            <img src="{{ $avatarUrl }}" alt="{{ $adminUser->name }}"
                                class="rounded-circle object-fit-cover border" style="width: 45px; height: 45px;">
                        @else
                            <i class="fas fa-user-circle fa-3x"></i>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="profileDropdown">
                        <li class="dropdown-header text-center">
                            @if ($avatarUrl)
                                <img src="{{ $avatarUrl }}" alt="{{ $adminUser->name }}"
                                    class="rounded-circle object-fit-cover border mb-2"
                                    style="width: 55px; height: 55px;">
                                <br />
                            @else
                                <i class="fas fa-user-circle fa-2x mb-1"></i>
                                <br />
                            @endif
                            <strong>{{ $adminUser->name ?? 'Admin' }}</strong><br />
                            <small class="text-muted">{{ $adminUser->email ?? '' }}</small>
                        </li>
                        <li>
                            <hr class="dropdown-divider" />
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.settings.edit') }}">
                                <i class="fas fa-cog me-2"></i> Settings
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider" />
                        </li>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger" style="cursor: pointer;">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div id="admin-main-content">
            @yield('content')
        </div>

        <!-- Global Generic Bulk Delete Modal -->
        <div class="modal fade" id="globalBulkDeleteModal" tabindex="-1" aria-labelledby="globalBulkDeleteModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title fw-bold" id="globalBulkDeleteModalLabel">
                            <i class="fas fa-exclamation-triangle me-2"></i> Confirm Bulk Delete
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 text-center">
                        <div class="mb-3">
                            <i class="fas fa-trash-alt fa-3x text-danger opacity-75"></i>
                        </div>
                        <h5 class="text-dark fw-bold mb-2">Are you sure?</h5>
                        <p class="text-muted mb-0">You are about to delete <span id="global-delete-count"
                                class="fw-bold text-danger">0</span> selected records. This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer bg-light px-4 py-3">
                        <button type="button" class="btn btn-secondary px-4 rounded-pill"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="button" id="global-confirm-delete-btn"
                            class="btn btn-danger px-4 rounded-pill shadow-sm">
                            <i class="fas fa-trash me-1"></i> Yes, Delete All
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ Local Bootstrap JS -->
    <script src="{{ asset('admin/assets/js/bootstrap.bundle.min.js') }}"></script>
    <!-- ✅ Local Chart.js -->
    <script src="{{ asset('admin/assets/js/chart.min.js') }}"></script>
    <!-- ✅ Custom Script (Sidebar + Chart) -->

    <script src="{{ asset('tinymce/tinymce.min.js') }}" referrerpolicy="origin"></script>
    <script src="{{ asset('admin/assets/js/tinymceload.js') }}"></script>

    <script src="{{ asset('admin/assets/js/script.js') }}"></script>
    <script src="{{ asset('admin/assets/js/ajax.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('admin/assets/js/bulk-delete.js') }}"></script>
    <!-- jQuery (required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DataTables JS -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js">
    </script>

    <script>
        $(document).ready(function() {
            $('.table').DataTable(); // Automatically initialize DataTables
        });
    </script>

</body>

</html>

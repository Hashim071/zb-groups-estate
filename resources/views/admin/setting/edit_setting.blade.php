@extends('layouts.admin_layout')

@section('title', 'Admin Settings')

@section('content')
<div class="container-fluid px-4">
    <h<h4 class="mt-4 fw-bold text-dark">Admin Settings & Profile</h4>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Settings</li>
    </ol>

    <div class="row">
        <!-- Profile Update Form -->
        <div class="col-xl-6 mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 fw-bold text-primary">
                    <i class="fas fa-user-cog me-2"></i> Update Profile Information
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3 text-center">
                            <img src="{{ $admin->avatar ? asset('uploads/admins/' . $admin->avatar) : asset('admin/assets/img/default-user.png') }}"
                                 class="rounded-circle shadow-sm mb-2" width="90" height="90" style="object-fit: cover;">
                            <div>
                                <input type="file" name="avatar" class="form-control form-control-sm mt-2">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="name" value="{{ $admin->name }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" name="username" value="{{ $admin->username }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" value="{{ $admin->email }}" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="fas fa-save me-1"></i> Update Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Password Change Form -->
        <div class="col-xl-6 mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 fw-bold text-danger">
                    <i class="fas fa-lock me-2"></i> Change Password
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.settings.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">New Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-danger px-4 shadow-sm">
                            <i class="fas key me-1"></i> Change Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'User Form - Laravel App')
@section('page_title', request()->routeIs('users.create') ? 'Create New User' : 'Edit User')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('users.index') }}" class="text-decoration-none">Users</a></li>
            <li class="breadcrumb-item active">{{ request()->routeIs('users.create') ? 'Create' : 'Edit' }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Left Column - Profile Summary -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center p-4">
                    <div class="position-relative d-inline-block mb-3">
                        <img src="https://ui-avatars.com/api/?name=New+User&background=4e73df&color=fff&size=120" id="avatarPreview" class="rounded-circle border border-4 border-white shadow-sm" style="width: 120px; height: 120px; object-fit: cover;" alt="Avatar">
                        <label for="avatarInput" class="btn btn-primary btn-sm rounded-circle position-absolute bottom-0 end-0 p-2 shadow">
                            <i class="fas fa-camera"></i>
                            <input type="file" id="avatarInput" class="d-none" accept="image/*">
                        </label>
                    </div>
                    <h5 class="mb-1 fw-bold" id="display-name">New User</h5>
                    <p class="text-muted small mb-4" id="display-email">user@example.com</p>
                    
                    <div class="bg-light rounded p-3 text-start mb-4">
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Status</span>
                            <span class="badge bg-success">Active</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Member Since</span>
                            <span>{{ date('M d, Y') }}</span>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="button" class="btn btn-outline-danger btn-sm rounded-pill" onclick="resetForm()">
                            <i class="fas fa-undo me-2"></i>Reset Form
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Form -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="m-0 font-weight-bold text-primary">User Information</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ request()->routeIs('users.create') ? route('users.store') : route('users.update', 1) }}" method="POST" id="userForm" class="needs-validation" novalidate>
                        @csrf
                        @if(!request()->routeIs('users.create'))
                            @method('PUT')
                        @endif

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name</label>
                                <input type="text" name="name" id="nameInput" class="form-control" placeholder="Enter full name" required>
                                <div class="invalid-feedback">Please enter a name.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" name="email" id="emailInput" class="form-control" placeholder="name@example.com" required>
                                <div class="invalid-feedback">Please enter a valid email.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" placeholder="+62 ...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Role</label>
                                <select name="role" class="form-select" required>
                                    <option value="" selected disabled>Select role</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Editor">Editor</option>
                                    <option value="User">User</option>
                                </select>
                                <div class="invalid-feedback">Please select a role.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Address</label>
                                <textarea name="address" class="form-control" rows="3" placeholder="Enter full address"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Minimum 8 characters" {{ request()->routeIs('users.create') ? 'required' : '' }}>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword"><i class="fas fa-eye"></i></button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Confirm Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Repeat password">
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('users.index') }}" class="btn btn-light px-4 rounded-pill">Cancel</a>
                            <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm">
                                <i class="fas fa-save me-2"></i>{{ request()->routeIs('users.create') ? 'Create User' : 'Update User' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('userForm');
        const nameInput = document.getElementById('nameInput');
        const emailInput = document.getElementById('emailInput');
        const displayName = document.getElementById('display-name');
        const displayEmail = document.getElementById('display-email');
        const avatarInput = document.getElementById('avatarInput');
        const avatarPreview = document.getElementById('avatarPreview');
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        // Sync display name/email
        nameInput.addEventListener('input', (e) => displayName.textContent = e.target.value || 'New User');
        emailInput.addEventListener('input', (e) => displayEmail.textContent = e.target.value || 'user@example.com');

        // Avatar Preview
        avatarInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarPreview.src = e.target.result;
                    avatarPreview.classList.add('animate__animated', 'animate__pulse');
                }
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Toggle Password
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });

        // Bootstrap Validation
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    function resetForm() {
        if(confirm('Are you sure you want to reset the form?')) {
            document.getElementById('userForm').reset();
            document.getElementById('display-name').textContent = 'New User';
            document.getElementById('display-email').textContent = 'user@example.com';
            document.getElementById('avatarPreview').src = 'https://ui-avatars.com/api/?name=New+User&background=4e73df&color=fff&size=120';
            document.getElementById('userForm').classList.remove('was-validated');
        }
    }
</script>
@endpush

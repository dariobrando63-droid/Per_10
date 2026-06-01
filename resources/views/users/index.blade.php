@extends('layouts.app')

@section('title', 'Data Tables - Laravel App')
@section('page_title', 'Users Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Users List</h4>
            <p class="text-muted mb-0">Manage all registered users and their permissions</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary shadow-sm rounded-pill px-4">
            <i class="fas fa-plus me-2"></i>Add New User
        </a>
    </div>

    <!-- Filters & Search -->
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body p-3">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" id="userSearch" class="form-control bg-light border-0" placeholder="Search by name or email...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select id="roleFilter" class="form-select bg-light border-0">
                        <option value="">All Roles</option>
                        <option value="Admin">Admin</option>
                        <option value="Editor">Editor</option>
                        <option value="User">User</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select id="statusFilter" class="form-select bg-light border-0">
                        <option value="">All Status</option>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                        <option value="Pending">Pending</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-outline-secondary border-0 bg-light" id="resetFilters">Reset</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="usersTable">
                    <thead class="bg-light">
                        <tr class="text-muted small text-uppercase fw-bold">
                            <th class="px-4 py-3">User</th>
                            <th class="py-3">Role</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Joined Date</th>
                            <th class="px-4 py-3 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="px-4">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=Alex+Johnson&background=4e73df&color=fff" class="avatar-sm me-3" alt="Alex Johnson">
                                    <div>
                                        <div class="fw-bold name">Alex Johnson</div>
                                        <div class="small text-muted email">alex.j@example.com</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-primary-subtle text-primary role">Admin</span></td>
                            <td><span class="badge bg-success-subtle text-success status">Active</span></td>
                            <td class="text-muted small">Oct 12, 2023</td>
                            <td class="px-4 text-end">
                                <div class="btn-group">
                                    <a href="{{ route('users.edit', 1) }}" class="btn btn-sm btn-light rounded-circle me-1" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit text-primary"></i></a>
                                    <button class="btn btn-sm btn-light rounded-circle" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash text-danger"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=Sarah+Williams&background=1cc88a&color=fff" class="avatar-sm me-3" alt="Sarah Williams">
                                    <div>
                                        <div class="fw-bold name">Sarah Williams</div>
                                        <div class="small text-muted email">sarah.w@example.com</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-info-subtle text-info role">Editor</span></td>
                            <td><span class="badge bg-success-subtle text-success status">Active</span></td>
                            <td class="text-muted small">Nov 05, 2023</td>
                            <td class="px-4 text-end">
                                <div class="btn-group">
                                    <a href="{{ route('users.edit', 2) }}" class="btn btn-sm btn-light rounded-circle me-1" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit text-primary"></i></a>
                                    <button class="btn btn-sm btn-light rounded-circle" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash text-danger"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=Michael+Chen&background=36b9cc&color=fff" class="avatar-sm me-3" alt="Michael Chen">
                                    <div>
                                        <div class="fw-bold name">Michael Chen</div>
                                        <div class="small text-muted email">m.chen@example.com</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark role">User</span></td>
                            <td><span class="badge bg-warning-subtle text-warning status">Pending</span></td>
                            <td class="text-muted small">Dec 18, 2023</td>
                            <td class="px-4 text-end">
                                <div class="btn-group">
                                    <a href="{{ route('users.edit', 3) }}" class="btn btn-sm btn-light rounded-circle me-1" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit text-primary"></i></a>
                                    <button class="btn btn-sm btn-light rounded-circle" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash text-danger"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=Emma+Davis&background=f6c23e&color=fff" class="avatar-sm me-3" alt="Emma Davis">
                                    <div>
                                        <div class="fw-bold name">Emma Davis</div>
                                        <div class="small text-muted email">emma.d@example.com</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark role">User</span></td>
                            <td><span class="badge bg-danger-subtle text-danger status">Inactive</span></td>
                            <td class="text-muted small">Jan 22, 2024</td>
                            <td class="px-4 text-end">
                                <div class="btn-group">
                                    <a href="{{ route('users.edit', 4) }}" class="btn btn-sm btn-light rounded-circle me-1" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit text-primary"></i></a>
                                    <button class="btn btn-sm btn-light rounded-circle" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash text-danger"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Pagination -->
        <div class="card-footer bg-white border-0 p-3">
            <nav class="d-flex justify-content-between align-items-center">
                <div class="small text-muted">Showing 1 to 4 of 24 users</div>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled"><a class="page-link border-0 bg-light" href="#">Previous</a></li>
                    <li class="page-item active"><a class="page-link border-0" href="#">1</a></li>
                    <li class="page-item"><a class="page-link border-0" href="#">2</a></li>
                    <li class="page-item"><a class="page-link border-0" href="#">3</a></li>
                    <li class="page-item"><a class="page-link border-0" href="#">Next</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('userSearch');
        const roleFilter = document.getElementById('roleFilter');
        const statusFilter = document.getElementById('statusFilter');
        const tableRows = document.querySelectorAll('#usersTable tbody tr');
        const resetBtn = document.getElementById('resetFilters');

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const roleTerm = roleFilter.value;
            const statusTerm = statusFilter.value;

            tableRows.forEach(row => {
                const name = row.querySelector('.name').textContent.toLowerCase();
                const email = row.querySelector('.email').textContent.toLowerCase();
                const role = row.querySelector('.role').textContent;
                const status = row.querySelector('.status').textContent;

                const matchesSearch = name.includes(searchTerm) || email.includes(searchTerm);
                const matchesRole = roleTerm === "" || role === roleTerm;
                const matchesStatus = statusTerm === "" || status === statusTerm;

                if (matchesSearch && matchesRole && matchesStatus) {
                    row.style.display = '';
                    row.classList.add('animate__animated', 'animate__fadeIn');
                } else {
                    row.style.display = 'none';
                    row.classList.remove('animate__animated', 'animate__fadeIn');
                }
            });
        }

        searchInput.addEventListener('input', filterTable);
        roleFilter.addEventListener('change', filterTable);
        statusFilter.addEventListener('change', filterTable);

        resetBtn.addEventListener('click', () => {
            searchInput.value = '';
            roleFilter.value = '';
            statusFilter.value = '';
            filterTable();
        });
    });
</script>
@endpush

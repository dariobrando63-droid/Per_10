@extends('layouts.app')

@section('title', 'Profile - Laravel App')
@section('page_title', 'My Profile')

@section('content')
<div class="container-fluid">
    <div class="row g-4">
        <!-- Profile Header Card -->
        <div class="col-12">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="card-header p-0" style="height: 150px; background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);"></div>
                <div class="card-body pt-0 px-4 pb-4">
                    <div class="d-flex flex-column flex-md-row align-items-center align-items-md-end mb-4" style="margin-top: -60px;">
                        <div class="position-relative">
                            <img src="https://ui-avatars.com/api/?name=endriendsa&background=fff&color=4e73df&size=120" class="rounded-circle border border-4 border-white shadow" style="width: 120px; height: 120px; object-fit: cover;" alt="Profile">
                            <button class="btn btn-sm btn-primary rounded-circle position-absolute bottom-0 end-0 mb-1 me-1 shadow-sm"><i class="fas fa-camera"></i></button>
                        </div>
                        <div class="ms-md-4 mt-3 mt-md-0 flex-grow-1 text-center text-md-start">
                            <h3 class="mb-1 fw-bold text-dark">endriendsa</h3>
                            <p class="text-muted mb-0"><i class="fas fa-briefcase me-2"></i>System Administrator</p>
                        </div>
                        <div class="mt-3 mt-md-0 d-flex gap-2">
                            <button class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="fas fa-edit me-2"></i>Edit Profile</button>
                            <button class="btn btn-outline-secondary rounded-pill px-4">View Public</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details Column -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="m-0 font-weight-bold text-primary">About Me</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted">Hello! I'm the system administrator for this Laravel application. I specialize in backend development, database optimization, and ensuring everything runs smoothly and interactively.</p>
                    
                    <div class="row g-3 mt-2">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-light p-2 rounded-circle me-3"><i class="fas fa-envelope text-primary"></i></div>
                                <div>
                                    <small class="text-muted d-block">Email</small>
                                    <span class="fw-semibold">endriendsa@example.com</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-light p-2 rounded-circle me-3"><i class="fas fa-phone text-primary"></i></div>
                                <div>
                                    <small class="text-muted d-block">Phone</small>
                                    <span class="fw-semibold">+62 812 3456 7890</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-light p-2 rounded-circle me-3"><i class="fas fa-map-marker-alt text-primary"></i></div>
                                <div>
                                    <small class="text-muted d-block">Location</small>
                                    <span class="fw-semibold">Jakarta, Indonesia</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-light p-2 rounded-circle me-3"><i class="fas fa-calendar-alt text-primary"></i></div>
                                <div>
                                    <small class="text-muted d-block">Joined</small>
                                    <span class="fw-semibold">Jan 20, 2023</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Skills -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="m-0 font-weight-bold text-primary">Skills & Expertise</h6>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold small">Laravel Framework</span>
                            <span class="text-muted small">90%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary rounded" style="width: 90%"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold small">UI/UX Design</span>
                            <span class="text-muted small">75%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success rounded" style="width: 75%"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold small">Database Management</span>
                            <span class="text-muted small">85%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-info rounded" style="width: 85%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Column -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Activities</h6>
                </div>
                <div class="card-body">
                    <div class="timeline-container">
                        <div class="d-flex mb-4">
                            <div class="me-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-check fa-sm"></i>
                                </div>
                            </div>
                            <div>
                                <p class="mb-0 fw-bold small text-dark">Completed system update</p>
                                <small class="text-muted">2 hours ago</small>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="me-3">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-plus fa-sm"></i>
                                </div>
                            </div>
                            <div>
                                <p class="mb-0 fw-bold small text-dark">Added 5 new users</p>
                                <small class="text-muted">Yesterday at 4:30 PM</small>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="me-3">
                                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-image fa-sm"></i>
                                </div>
                            </div>
                            <div>
                                <p class="mb-0 fw-bold small text-dark">Changed profile picture</p>
                                <small class="text-muted">3 days ago</small>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="me-3">
                                <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-key fa-sm"></i>
                                </div>
                            </div>
                            <div>
                                <p class="mb-0 fw-bold small text-dark">Reset admin password</p>
                                <small class="text-muted">Last week</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 text-center py-3">
                    <a href="#" class="text-decoration-none small fw-bold">View More Activities</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

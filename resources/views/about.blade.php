@extends('layouts.app')

@section('title', 'About - Laravel App')
@section('page_title', 'About Application')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Hero Section -->
            <div class="card shadow-sm border-0 mb-4 overflow-hidden animate__animated animate__fadeIn">
                <div class="row g-0">
                    <div class="col-md-6 bg-primary d-flex align-items-center justify-content-center p-5 text-white">
                        <div class="text-center">
                            <i class="fas fa-cube fa-5x mb-4 opacity-75"></i>
                            <h2 class="fw-bold">LARAVEL APP v1.0</h2>
                            <p class="lead opacity-75">Modern, Interactive, and Smooth</p>
                        </div>
                    </div>
                    <div class="col-md-6 p-5 bg-white">
                        <h4 class="fw-bold text-dark mb-3">Our Vision</h4>
                        <p class="text-muted">This application is built with the latest technologies to provide a seamless user experience. We focus on performance, interactivity, and a clean UI to help you manage your data efficiently.</p>
                        <hr class="my-4 opacity-25">
                        <div class="d-flex gap-3">
                            <div class="text-center">
                                <h4 class="fw-bold text-primary mb-0">100%</h4>
                                <small class="text-muted">Responsive</small>
                            </div>
                            <div class="vr mx-3"></div>
                            <div class="text-center">
                                <h4 class="fw-bold text-success mb-0">Fast</h4>
                                <small class="text-muted">Optimized</small>
                            </div>
                            <div class="vr mx-3"></div>
                            <div class="text-center">
                                <h4 class="fw-bold text-info mb-0">Secure</h4>
                                <small class="text-muted">Encrypted</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 h-100 text-center p-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                        <div class="bg-primary-subtle text-primary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-rocket fa-lg"></i>
                        </div>
                        <h5 class="fw-bold">High Performance</h5>
                        <p class="text-muted small mb-0">Built on top of Laravel 11 and Vite for lightning-fast asset loading and server response.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 h-100 text-center p-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                        <div class="bg-success-subtle text-success rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-magic fa-lg"></i>
                        </div>
                        <h5 class="fw-bold">Interactive UI</h5>
                        <p class="text-muted small mb-0">Using Chart.js, Animate.css, and custom JavaScript to make every interaction feel smooth and alive.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 h-100 text-center p-4 animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
                        <div class="bg-info-subtle text-info rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-shield-alt fa-lg"></i>
                        </div>
                        <h5 class="fw-bold">Enterprise Ready</h5>
                        <p class="text-muted small mb-0">Follows best practices for security and scalability, ready for any business needs.</p>
                    </div>
                </div>
            </div>

            <!-- Tech Stack -->
            <div class="card shadow-sm border-0 animate__animated animate__fadeInUp" style="animation-delay: 0.4s">
                <div class="card-body p-4 text-center">
                    <h5 class="fw-bold text-dark mb-4">Technology Stack</h5>
                    <div class="d-flex flex-wrap justify-content-center gap-4">
                        <div class="text-center">
                            <i class="fab fa-laravel fa-3x text-danger mb-2"></i>
                            <div class="small fw-bold">Laravel 11</div>
                        </div>
                        <div class="text-center">
                            <i class="fab fa-bootstrap fa-3x text-purple mb-2" style="color: #7952b3"></i>
                            <div class="small fw-bold">Bootstrap 5</div>
                        </div>
                        <div class="text-center">
                            <i class="fab fa-js fa-3x text-warning mb-2"></i>
                            <div class="small fw-bold">JavaScript ES6</div>
                        </div>
                        <div class="text-center">
                            <i class="fas fa-chart-pie fa-3x text-info mb-2"></i>
                            <div class="small fw-bold">Chart.js</div>
                        </div>
                        <div class="text-center">
                            <i class="fab fa-font-awesome fa-3x text-primary mb-2"></i>
                            <div class="small fw-bold">FontAwesome 6</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .bg-primary-subtle { background-color: rgba(78, 115, 223, 0.1); }
    .bg-success-subtle { background-color: rgba(28, 200, 138, 0.1); }
    .bg-info-subtle { background-color: rgba(54, 185, 204, 0.1); }
</style>
@endpush

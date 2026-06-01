<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Laravel App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        body {
            min-height: 100vh; background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif;
            overflow: hidden;
        }
        .login-card {
            background: white; border-radius: 24px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden; width: 100%; max-width: 900px;
            animation: zoomIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .login-left {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white; padding: 60px 40px; display: flex; flex-direction: column; justify-content: center;
            position: relative; overflow: hidden;
        }
        .login-left::before {
            content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%);
            animation: rotate 20s linear infinite;
        }
        @keyframes rotate { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .login-right { padding: 60px 50px; background: white; }
        .form-control-lg { border-radius: 12px; padding: 14px 18px; font-size: 1rem; border: 1px solid #e3e6f0; background: #f8f9fc; }
        .form-control:focus { background: white; border-color: #4e73df; box-shadow: 0 0 0 0.25rem rgba(78,115,223,0.1); }
        .btn-login {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border: none; border-radius: 12px; padding: 14px; font-weight: 600;
            transition: all 0.3s;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(78,115,223,0.3); }
        .social-btn {
            width: 48px; height: 48px; border-radius: 12px; border: 1px solid #e3e6f0;
            display: inline-flex; align-items: center; justify-content: center;
            color: #4e73df; transition: all 0.3s; text-decoration: none; background: white;
        }
        .social-btn:hover { background: #f8f9fc; transform: translateY(-3px); border-color: #4e73df; }
        
        .floating-shapes .shape {
            position: absolute; border-radius: 50%; background: rgba(255,255,255,0.05);
            animation: float 8s ease-in-out infinite; pointer-events: none;
        }
        @keyframes float { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-40px) rotate(180deg); } }
        
        @media (max-width: 768px) {
            .login-left { display: none !important; }
            .login-card { margin: 20px; border-radius: 20px; }
            .login-right { padding: 40px 30px; }
        }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <div class="shape" style="width:150px;height:150px;top:10%;left:10%;animation-delay:0s"></div>
        <div class="shape" style="width:200px;height:200px;top:70%;left:80%;animation-delay:1s"></div>
        <div class="shape" style="width:100px;height:100px;top:40%;left:90%;animation-delay:2s"></div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 d-flex justify-content-center">
                <div class="login-card d-flex shadow-lg">
                    <!-- Left Side -->
                    <div class="col-md-5 login-left d-none d-md-flex text-center text-md-start">
                        <div class="position-relative z-1">
                            <h2 class="fw-bold mb-4 animate__animated animate__fadeInLeft"><i class="fas fa-cube me-2"></i>LARAVEL APP</h2>
                            <p class="lead mb-4 animate__animated animate__fadeInLeft" style="animation-delay: 0.2s">Experience the next generation of data management.</p>
                            <div class="mt-5 animate__animated animate__fadeInUp" style="animation-delay: 0.4s">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-white bg-opacity-25 rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width:45px;height:45px">
                                        <i class="fas fa-bolt"></i>
                                    </div>
                                    <div><div class="fw-bold">Fast Performance</div><small class="opacity-75">Optimized for speed</small></div>
                                </div>
                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-white bg-opacity-25 rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width:45px;height:45px">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <div><div class="fw-bold">Secure Access</div><small class="opacity-75">Enterprise-grade security</small></div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <div class="bg-white bg-opacity-25 rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width:45px;height:45px">
                                        <i class="fas fa-magic"></i>
                                    </div>
                                    <div><div class="fw-bold">Interactive UI</div><small class="opacity-75">Smooth and intuitive</small></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side -->
                    <div class="col-md-7 login-right">
                        <div class="mb-5">
                            <h3 class="fw-bold text-dark mb-2">Welcome Back!</h3>
                            <p class="text-muted">Please sign in to your account to continue</p>
                        </div>

                        <form action="{{ route('dashboard') }}" id="loginForm" class="animate__animated animate__fadeIn" style="animation-delay: 0.3s">
                            <div class="mb-4">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" class="form-control form-control-lg bg-light border-0" placeholder="endriendsa@example.com" value="endriendsa@example.com" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <label class="form-label fw-semibold small text-muted text-uppercase">Password</label>
                                    <a href="#" class="text-decoration-none small fw-bold">Forgot?</a>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" id="password" class="form-control form-control-lg bg-light border-0" placeholder="••••••••" value="password" required>
                                    <button class="btn btn-light border-0" type="button" id="togglePassword"><i class="fas fa-eye text-muted"></i></button>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" checked>
                                    <label class="form-check-label text-muted small" for="remember">Keep me logged in for 30 days</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-login btn-primary w-100 text-white mb-4 shadow-sm">
                                Sign In <i class="fas fa-arrow-right ms-2"></i>
                            </button>

                            <div class="text-center mb-4 position-relative">
                                <hr class="opacity-10">
                                <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 small text-muted">or continue with</span>
                            </div>

                            <div class="d-flex justify-content-center gap-3 mb-4">
                                <a href="#" class="social-btn"><i class="fab fa-google"></i></a>
                                <a href="#" class="social-btn"><i class="fab fa-github"></i></a>
                                <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                            </div>

                            <div class="text-center">
                                <span class="text-muted small">Don't have an account? </span>
                                <a href="#" class="text-decoration-none fw-bold small text-primary">Create Account</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });

        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = this.querySelector('button[type="submit"]');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Signing In...';
            btn.disabled = true;
        });
    </script>
</body>
</html>

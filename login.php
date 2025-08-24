<?php
require_once 'includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $stmt = $conn->prepare('SELECT * FROM users WHERE username = ? OR email = ?');
    $stmt->bind_param('ss', $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['is_admin'] = $user['is_admin'];
        redirect('index.php');
    } else {
        $error = 'Invalid credentials.';
    }
}
require_once 'includes/header.php';
?>

<!-- Enhanced Login Container -->
<div class="login-container">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <!-- Login Header -->
                <div class="login-header text-center mb-5">
                    <div class="header-decoration mb-3" style="width:80px;height:4px;background:linear-gradient(90deg, #e75480, #ff6b9d);margin:0 auto;border-radius:2px;"></div>
                    <h1 style="font-family:'Dancing Script',cursive;color:#e75480;font-size:3rem;font-weight:700;margin-bottom:0.5rem;">
                        Welcome Back
                    </h1>
                    <p style="color:#666;font-size:1.1rem;font-style:italic;">Sign in to continue your shopping experience</p>
                </div>

                <!-- Main Login Card -->
                <div class="login-card">
                    <div class="card shadow-xl border-0" style="border-radius: 25px; overflow: hidden; background: linear-gradient(135deg, #fff, #fafbfc); box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                        <!-- Decorative Elements -->
                        <div class="card-decoration-top" style="position:absolute;top:0;right:0;width:120px;height:120px;background:linear-gradient(135deg, rgba(231,84,128,0.03), rgba(255,107,157,0.03));border-radius:0 25px 0 120px;z-index:1;"></div>
                        <div class="card-decoration-bottom" style="position:absolute;bottom:0;left:0;width:100px;height:100px;background:linear-gradient(135deg, rgba(255,193,7,0.03), rgba(255,140,0,0.03));border-radius:0 100px 0 25px;z-index:1;"></div>
                        
                        <div class="card-body p-5" style="position:relative;z-index:2;">
                            <!-- Welcome Icon -->
                            <div class="welcome-icon text-center mb-4">
                                <div class="icon-container" style="width:100px;height:100px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;box-shadow:0 10px 30px rgba(231,84,128,0.3);">
                                    <i class="fas fa-user-circle" style="color:#fff;font-size:3rem;"></i>
                                    <span style="color:#fff;font-size:4rem;line-height:1;">📜</span>
                                </div>
                            </div>

                            <!-- Error Message -->
                            <?php if ($error): ?>
                                <div class="error-message mb-4">
                                    <div class="alert alert-danger" style="border-radius:15px;border:none;background:linear-gradient(135deg, #f8d7da, #f5c6cb);color:#721c24;font-weight:500;padding:1rem;display:flex;align-items:center;gap:0.5rem;">
                                        <i class="fas fa-exclamation-circle" style="font-size:1.2rem;"></i>
                                
                                        <?php echo $error; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Login Form -->
                            <form method="post" class="login-form">
                                <div class="form-section mb-4">
                                    <div class="section-header mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="section-icon me-3" style="width:55px;height:55px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                                <i class="fas fa-user" style="color:#fff;font-size:1.1rem;"></i>
                                                <span style="color:#fff;font-size:2rem;line-height:1;">🪶</span>
                                            </div>
                                            <h4 style="color:#333;font-weight:600;margin:0;">Account Details</h4>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group mb-4">
                                        <label for="username" class="form-label" style="font-weight:600;color:#555;margin-bottom:0.8rem;">
                                            <i class="fas fa-user me-2" style="color:#e75480;"></i>Username or Email
                                        </label>
                                        <div class="input-container">
                                            <input type="text" name="username" id="username" class="form-control enhanced-input" 
                                                   placeholder="Enter your username or email" required
                                                   style="border-radius:12px;border:2px solid #e9ecef;padding:1rem 1rem 1rem 3rem;font-size:1rem;transition:all 0.3s ease;">
                                            <div class="input-icon" style="position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:#e75480;font-size:1.1rem;">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group mb-4">
                                        <label for="password" class="form-label" style="font-weight:600;color:#555;margin-bottom:0.8rem;">
                                            <i class="fas fa-lock me-2" style="color:#e75480;"></i>Password
                                        </label>
                                        <div class="input-container">
                                            <input type="password" name="password" id="password" class="form-control enhanced-input" 
                                                   placeholder="Enter your password" required
                                                   style="border-radius:12px;border:2px solid #e9ecef;padding:1rem 1rem 1rem 3rem;font-size:1rem;transition:all 0.3s ease;">
                                            <div class="input-icon" style="position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:#e75480;font-size:1.1rem;">
                                                <i class="fas fa-lock"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Additional Options -->
                                <div class="additional-options mb-4">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <div class="remember-me">
                                                <label class="checkbox-container" style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                                                    <input type="checkbox" id="remember" name="remember" style="width:18px;height:18px;accent-color:#e75480;">
                                                    <span style="color:#666;font-size:0.9rem;font-weight:500;">Remember me</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 text-md-end">
                                            <a href="#" class="forgot-password" style="color:#e75480;text-decoration:none;font-size:0.9rem;font-weight:500;transition:all 0.3s ease;">
                                                <i class="fas fa-question-circle me-1"></i>Forgot Password?
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Form Actions -->
                                <div class="form-actions text-center">
                                    <button type="submit" class="btn login-submit-btn" 
                                            style="background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;font-weight:700;padding:1.2rem 3rem;border-radius:15px;border:none;font-size:1.2rem;transition:all 0.3s ease;box-shadow:0 8px 25px rgba(231,84,128,0.3);display:inline-flex;align-items:center;gap:0.8rem;margin-bottom:1.5rem;width:100%;justify-content:center;">
                                        <i class="fas fa-sign-in-alt"></i>
                                        Sign In
                                    </button>
                                    
                                    <div class="divider mb-4" style="position:relative;text-align:center;">
                                        <span style="background:#fff;padding:0 1rem;color:#999;font-size:0.9rem;">or</span>
                                        <hr style="position:absolute;top:50%;left:0;right:0;z-index:-1;border-color:#e9ecef;">
                                    </div>
                                    
                                    <div class="register-link">
                                        <p style="color:#666;font-size:1rem;margin-bottom:0.5rem;">Don't have an account yet?</p>
                                        <a href="register.php" class="btn register-btn" 
                                           style="background:transparent;color:#e75480;border:2px solid rgba(231,84,128,0.3);border-radius:12px;padding:0.8rem 2rem;font-weight:600;text-decoration:none;transition:all 0.3s ease;display:inline-flex;align-items:center;gap:0.5rem;">
                                            <i class="fas fa-user-plus"></i>
                                            Create Account
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Features Section -->
                <div class="features-section mt-5">
                    <div class="row text-center">
                        <div class="col-md-4 mb-3">
                            <div class="feature-item" style="padding:1.5rem;background:linear-gradient(135deg, rgba(231,84,128,0.05), rgba(255,107,157,0.05));border-radius:15px;border:1px solid rgba(231,84,128,0.1);transition:all 0.3s ease;">
                                <div class="feature-icon mb-2" style="width:50px;height:50px;background:linear-gradient(135deg,rgb(8, 63, 244), #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                    <i class="fas fa-shopping-cart" style="color:#fff;font-size:1.2rem;"></i>
                                    <span style="color:#fff;font-size:2rem;line-height:1;">🛡️</span>
                                </div>
                                <h6 style="color:#333;font-weight:600;margin-bottom:0.5rem;">Shop Securely</h6>
                                <p style="color:#666;font-size:0.85rem;margin:0;">Safe and encrypted transactions</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="feature-item" style="padding:1.5rem;background:linear-gradient(135deg, rgba(255,193,7,0.05), rgba(255,140,0,0.05));border-radius:15px;border:1px solid rgba(255,193,7,0.1);transition:all 0.3s ease;">
                                <div class="feature-icon mb-2" style="width:50px;height:50px;background:linear-gradient(135deg, #ffc107, #ff8c00);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                    <i class="fas fa-star" style="color:#fff;font-size:1.2rem;"></i>
                                    <span style="color:#fff;font-size:2rem;line-height:1;">📦</span>
                                </div>
                                <h6 style="color:#333;font-weight:600;margin-bottom:0.5rem;">Track Orders</h6>
                                <p style="color:#666;font-size:0.85rem;margin:0;">Monitor your purchases easily</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="feature-item" style="padding:1.5rem;background:linear-gradient(135deg, rgba(40,167,69,0.05), rgba(32,201,151,0.05));border-radius:15px;border:1px solid rgba(40,167,69,0.1);transition:all 0.3s ease;">
                                <div class="feature-icon mb-2" style="width:50px;height:50px;background:linear-gradient(135deg,rgb(253, 254, 154),rgb(223, 227, 0));border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                    <i class="fas fa-tag" style="color:#fff;font-size:1.2rem;"></i>
                                    <span style="color:#fff;font-size:2rem;line-height:1;">✨</span>
                                </div>
                                <h6 style="color:#333;font-weight:600;margin-bottom:0.5rem;">Exclusive Deals</h6>
                                <p style="color:#666;font-size:0.85rem;margin:0;">Access member-only discounts</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Enhanced Login Styles */
.login-container {
    position: relative;
    overflow: hidden;
    min-height: 100vh;
}

.login-header {
    opacity: 0;
    animation: fadeInUp 1s ease forwards;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Login Card Enhancements */
.login-card {
    opacity: 0;
    animation: fadeInUp 1s ease forwards 0.3s;
}

.login-card .card {
    transition: all 0.4s ease;
}

.login-card .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.15) !important;
}

/* Welcome Icon Enhancements */
.welcome-icon {
    transition: all 0.3s ease;
}

.login-card .card:hover .welcome-icon .icon-container {
    transform: scale(1.05);
    box-shadow: 0 15px 35px rgba(231,84,128,0.4) !important;
}

.icon-container {
    transition: all 0.3s ease;
}

/* Form Section Enhancements */
.form-section {
    transition: all 0.3s ease;
}

.form-section:hover {
    transform: translateY(-2px);
}

.section-icon {
    transition: all 0.3s ease;
}

.form-section:hover .section-icon {
    transform: scale(1.1);
    box-shadow: 0 4px 15px rgba(231,84,128,0.3);
}

/* Input Container Styles */
.input-container {
    position: relative;
}

.input-icon {
    transition: all 0.3s ease;
}

.input-container:hover .input-icon {
    transform: scale(1.1);
    color: #ff6b9d !important;
}

/* Enhanced Input Styles */
.enhanced-input {
    transition: all 0.3s ease;
}

.enhanced-input:focus {
    border-color: #e75480 !important;
    box-shadow: 0 0 0 0.2rem rgba(231,84,128,0.25) !important;
    outline: none;
    transform: scale(1.02);
}

.enhanced-input:focus + .input-icon {
    color: #e75480 !important;
    transform: scale(1.1);
}

/* Additional Options Enhancements */
.remember-me input[type="checkbox"] {
    transition: all 0.3s ease;
}

.remember-me input[type="checkbox"]:checked {
    transform: scale(1.1);
}

.forgot-password {
    transition: all 0.3s ease;
}

.forgot-password:hover {
    color: #ff6b9d !important;
    transform: translateY(-1px);
}

/* Button Enhancements */
.login-submit-btn {
    transition: all 0.3s ease;
}

.login-submit-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(231,84,128,0.4) !important;
    background: linear-gradient(135deg, #ff6b9d, #e75480) !important;
}

.register-btn {
    transition: all 0.3s ease;
}

.register-btn:hover {
    background: rgba(231,84,128,0.1) !important;
    border-color: #e75480 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(231,84,128,0.2);
}

/* Divider Enhancements */
.divider hr {
    transition: all 0.3s ease;
}

.divider:hover hr {
    border-color: #e75480 !important;
}

/* Features Section Enhancements */
.feature-item {
    transition: all 0.3s ease;
}

.feature-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.feature-icon {
    transition: all 0.3s ease;
}

.feature-item:hover .feature-icon {
    transform: scale(1.1);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

/* Error Message Enhancements */
.error-message .alert {
    transition: all 0.3s ease;
}

.error-message .alert:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .login-header h1 {
        font-size: 2.5rem !important;
    }
    
    .login-submit-btn {
        padding: 1rem 2rem !important;
        font-size: 1.1rem !important;
    }
    
    .additional-options .row {
        flex-direction: column !important;
        gap: 1rem !important;
        text-align: center !important;
    }
    
    .features-section .row {
        flex-direction: column !important;
        gap: 1rem !important;
    }
}

/* Smooth transitions */
.card, .btn, .form-control, .feature-item {
    transition: all 0.3s ease;
}
</style>

<script>
// Enhanced input focus effects
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.enhanced-input');
    const inputContainers = document.querySelectorAll('.input-container');
    
    inputs.forEach((input, index) => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
            this.parentElement.style.boxShadow = '0 4px 15px rgba(231,84,128,0.1)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
            this.parentElement.style.boxShadow = 'none';
        });
    });
    
    // Feature items hover effect
    const featureItems = document.querySelectorAll('.feature-item');
    featureItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?> 
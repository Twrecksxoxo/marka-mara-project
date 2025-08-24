<?php
$error = '';
require_once 'includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $conn;
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    if (!$username || !$email || !$password || !$confirm) {
        $error = 'All fields are required.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'Username or email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = isset($_POST['role']) && $_POST['role'] === 'admin' ? 1 : 0;
            $stmt2 = $conn->prepare('INSERT INTO users (username, email, password, is_admin) VALUES (?, ?, ?, ?)');
            $stmt2->bind_param('sssi', $username, $email, $hash, $role);
            $stmt2->execute();
            redirect('login.php');
        }
    }
}
require_once 'includes/header.php';
?>

<!-- Enhanced Registration Container -->
<div class="registration-container">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Registration Header -->
                <div class="registration-header text-center mb-5">
                    <div class="header-decoration mb-3" style="width:80px;height:4px;background:linear-gradient(90deg, #e75480, #ff6b9d);margin:0 auto;border-radius:2px;"></div>
                    <h1 style="font-family:'Dancing Script',cursive;color:#e75480;font-size:3rem;font-weight:700;margin-bottom:0.5rem;">
                        Join Our Community
                    </h1>
                    <p style="color:#666;font-size:1.1rem;font-style:italic;">Create your account and start your shopping journey</p>
                </div>

                <!-- Main Registration Card -->
                <div class="registration-card">
                    <div class="card shadow-xl border-0" style="border-radius: 25px; overflow: hidden; background: linear-gradient(135deg, #fff, #fafbfc); box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                        <!-- Decorative Elements -->
                        <div class="card-decoration-top" style="position:absolute;top:0;right:0;width:120px;height:120px;background:linear-gradient(135deg, rgba(231,84,128,0.03), rgba(255,107,157,0.03));border-radius:0 25px 0 120px;z-index:1;"></div>
                        <div class="card-decoration-bottom" style="position:absolute;bottom:0;left:0;width:100px;height:100px;background:linear-gradient(135deg, rgba(255,193,7,0.03), rgba(255,140,0,0.03));border-radius:0 100px 0 25px;z-index:1;"></div>
                        
                        <div class="card-body p-5" style="position:relative;z-index:2;">
                            <!-- Error Message -->
                            <?php if ($error): ?>
                                <div class="error-message mb-4">
                                    <div class="alert alert-danger" style="border-radius:15px;border:none;background:linear-gradient(135deg, #f8d7da, #f5c6cb);color:#721c24;font-weight:500;padding:1rem;display:flex;align-items:center;gap:0.5rem;">
                                        <i class="fas fa-exclamation-circle" style="font-size:1.2rem;"></i>
                                        <?php echo $error; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Registration Form -->
                            <form method="post" class="registration-form">
                                <div class="row">
                                    <!-- Left Column -->
                                    <div class="col-md-6">
                                        <div class="form-section mb-4">
                                            <div class="section-header mb-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="section-icon me-3" style="width:45px;height:45px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                                        <i class="fas fa-user" style="color:#fff;font-size:1.1rem;"></i>
                                                    </div>
                                                    <h4 style="color:#333;font-weight:600;margin:0;">Personal Information</h4>
                                                </div>
                                            </div>
                                            
                                            <div class="form-group mb-3">
                                                <label for="username" class="form-label" style="font-weight:600;color:#555;margin-bottom:0.8rem;">
                                                    <i class="fas fa-user me-2" style="color:#e75480;"></i>Username
                                                </label>
                                                <input type="text" name="username" id="username" class="form-control enhanced-input" 
                                                       placeholder="Choose a unique username" required
                                                       style="border-radius:12px;border:2px solid #e9ecef;padding:1rem;font-size:1rem;transition:all 0.3s ease;">
                                            </div>
                                            
                                            <div class="form-group mb-3">
                                                <label for="email" class="form-label" style="font-weight:600;color:#555;margin-bottom:0.8rem;">
                                                    <i class="fas fa-envelope me-2" style="color:#e75480;"></i>Email Address
                                                </label>
                                                <input type="email" name="email" id="email" class="form-control enhanced-input" 
                                                       placeholder="Enter your email address" required
                                                       style="border-radius:12px;border:2px solid #e9ecef;padding:1rem;font-size:1rem;transition:all 0.3s ease;">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Right Column -->
                                    <div class="col-md-6">
                                        <div class="form-section mb-4">
                                            <div class="section-header mb-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="section-icon me-3" style="width:45px;height:45px;background:linear-gradient(135deg, #28a745, #20c997);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                                        <i class="fas fa-lock" style="color:#fff;font-size:1.1rem;"></i>
                                                    </div>
                                                    <h4 style="color:#333;font-weight:600;margin:0;">Security & Access</h4>
                                                </div>
                                            </div>
                                            
                                            <div class="form-group mb-3">
                                                <label for="password" class="form-label" style="font-weight:600;color:#555;margin-bottom:0.8rem;">
                                                    <i class="fas fa-key me-2" style="color:#28a745;"></i>Password
                                                </label>
                                                <input type="password" name="password" id="password" class="form-control enhanced-input" 
                                                       placeholder="Create a strong password" required
                                                       style="border-radius:12px;border:2px solid #e9ecef;padding:1rem;font-size:1rem;transition:all 0.3s ease;">
                                            </div>
                                            
                                            <div class="form-group mb-3">
                                                <label for="confirm" class="form-label" style="font-weight:600;color:#555;margin-bottom:0.8rem;">
                                                    <i class="fas fa-check-circle me-2" style="color:#28a745;"></i>Confirm Password
                                                </label>
                                                <input type="password" name="confirm" id="confirm" class="form-control enhanced-input" 
                                                       placeholder="Confirm your password" required
                                                       style="border-radius:12px;border:2px solid #e9ecef;padding:1rem;font-size:1rem;transition:all 0.3s ease;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Role Selection -->
                                <div class="role-selection mb-4">
                                    <div class="section-header mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="section-icon me-3" style="width:45px;height:45px;background:linear-gradient(135deg, #ffc107, #ff8c00);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                                <i class="fas fa-users" style="color:#fff;font-size:1.1rem;"></i>
                                            </div>
                                            <h4 style="color:#333;font-weight:600;margin:0;">Account Type</h4>
                                        </div>
                                    </div>
                                    
                                    <div class="role-options">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="role-option" style="background:linear-gradient(135deg, rgba(231,84,128,0.05), rgba(255,107,157,0.05));border:2px solid rgba(231,84,128,0.2);border-radius:15px;padding:1.5rem;text-align:center;transition:all 0.3s ease;cursor:pointer;">
                                                    <input type="radio" name="role" id="role-user" value="user" class="role-radio" checked style="display:none;">
                                                    <label for="role-user" class="role-label" style="margin:0;cursor:pointer;">
                                                        <div class="role-icon mb-2" style="width:60px;height:60px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                                            <i class="fas fa-user" style="color:#fff;font-size:1.5rem;"></i>
                                                        </div>
                                                        <h5 style="color:#333;font-weight:600;margin-bottom:0.5rem;">Customer Account</h5>
                                                        <p style="color:#666;font-size:0.9rem;margin:0;">Shop, review products, and track orders</p>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="role-option" style="background:linear-gradient(135deg, rgba(255,193,7,0.05), rgba(255,140,0,0.05));border:2px solid rgba(255,193,7,0.2);border-radius:15px;padding:1.5rem;text-align:center;transition:all 0.3s ease;cursor:pointer;">
                                                    <input type="radio" name="role" id="role-admin" value="admin" class="role-radio" style="display:none;">
                                                    <label for="role-admin" class="role-label" style="margin:0;cursor:pointer;">
                                                        <div class="role-icon mb-2" style="width:60px;height:60px;background:linear-gradient(135deg, #ffc107, #ff8c00);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                                            <i class="fas fa-crown" style="color:#fff;font-size:1.5rem;"></i>
                                                        </div>
                                                        <h5 style="color:#333;font-weight:600;margin-bottom:0.5rem;">Admin Account</h5>
                                                        <p style="color:#666;font-size:0.9rem;margin:0;">Manage products, orders, and coupons</p>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Form Actions -->
                                <div class="form-actions text-center">
                                    <button type="submit" class="btn register-btn" 
                                            style="background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;font-weight:700;padding:1.2rem 3rem;border-radius:15px;border:none;font-size:1.2rem;transition:all 0.3s ease;box-shadow:0 8px 25px rgba(231,84,128,0.3);display:inline-flex;align-items:center;gap:0.8rem;margin-bottom:1.5rem;">
                                        <i class="fas fa-user-plus"></i>
                                        Create Account
                                    </button>
                                    
                                    <div class="login-link">
                                        <p style="color:#666;font-size:1rem;margin-bottom:0.5rem;">Already have an account?</p>
                                        <a href="login.php" class="btn login-btn" 
                                           style="background:transparent;color:#e75480;border:2px solid rgba(231,84,128,0.3);border-radius:12px;padding:0.8rem 2rem;font-weight:600;text-decoration:none;transition:all 0.3s ease;display:inline-flex;align-items:center;gap:0.5rem;">
                                            <i class="fas fa-sign-in-alt"></i>
                                            Sign In
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Enhanced Registration Styles */
.registration-container {
    position: relative;
    overflow: hidden;
    min-height: 100vh;
}

.registration-header {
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

/* Registration Card Enhancements */
.registration-card {
    opacity: 0;
    animation: fadeInUp 1s ease forwards 0.3s;
}

.registration-card .card {
    transition: all 0.4s ease;
}

.registration-card .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.15) !important;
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

/* Role Selection Enhancements */
.role-option {
    transition: all 0.3s ease;
}

.role-option:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.role-radio:checked + .role-label .role-option {
    border-color: #e75480 !important;
    background: linear-gradient(135deg, rgba(231,84,128,0.1), rgba(255,107,157,0.1)) !important;
}

.role-option:hover {
    border-color: rgba(231,84,128,0.5) !important;
}

.role-icon {
    transition: all 0.3s ease;
}

.role-option:hover .role-icon {
    transform: scale(1.1);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

/* Button Enhancements */
.register-btn {
    transition: all 0.3s ease;
}

.register-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(231,84,128,0.4) !important;
    background: linear-gradient(135deg, #ff6b9d, #e75480) !important;
}

.login-btn {
    transition: all 0.3s ease;
}

.login-btn:hover {
    background: rgba(231,84,128,0.1) !important;
    border-color: #e75480 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(231,84,128,0.2);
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
    .registration-header h1 {
        font-size: 2.5rem !important;
    }
    
    .role-options .row {
        flex-direction: column !important;
        gap: 1rem !important;
    }
    
    .register-btn {
        padding: 1rem 2rem !important;
        font-size: 1.1rem !important;
    }
    
    .form-actions {
        text-align: center !important;
    }
}

/* Smooth transitions */
.card, .btn, .form-control, .role-option {
    transition: all 0.3s ease;
}
</style>

<script>
// Role selection interaction
document.addEventListener('DOMContentLoaded', function() {
    const roleOptions = document.querySelectorAll('.role-option');
    const roleRadios = document.querySelectorAll('.role-radio');
    
    roleOptions.forEach((option, index) => {
        option.addEventListener('click', function() {
            // Uncheck all radios
            roleRadios.forEach(radio => radio.checked = false);
            // Check the corresponding radio
            roleRadios[index].checked = true;
            
            // Update visual states
            roleOptions.forEach(opt => {
                opt.style.borderColor = 'rgba(231,84,128,0.2)';
                opt.style.background = 'linear-gradient(135deg, rgba(231,84,128,0.05), rgba(255,107,157,0.05))';
            });
            
            // Highlight selected option
            this.style.borderColor = '#e75480';
            this.style.background = 'linear-gradient(135deg, rgba(231,84,128,0.1), rgba(255,107,157,0.1))';
        });
    });
    
    // Enhanced input focus effects
    const inputs = document.querySelectorAll('.enhanced-input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?> 
<?php
require_once '../includes/functions.php';
if (!is_admin()) {
    redirect('../index.php');
}
$products = get_products();
require_once '../includes/header.php';
?>

<!-- Enhanced Admin Dashboard Container -->
<div class="admin-dashboard-container">
    <!-- Hero Header Section -->
    <div class="dashboard-hero" style="background: linear-gradient(135deg, #e75480, #ff6b9d); padding: 3rem 0; margin-bottom: 3rem; border-radius: 0 0 50px 50px; box-shadow: 0 10px 30px rgba(231,84,128,0.3); position: relative; overflow: hidden;">
        <!-- Decorative Top Border -->
        <div class="hero-top-border" style="position: absolute; top: 0; left: 0; right: 0; height: 20px; background: linear-gradient(135deg, rgba(255,255,255,0.15), rgba(255,255,255,0.05)); border-radius: 0 0 50px 50px; box-shadow: inset 0 2px 10px rgba(255,255,255,0.1);"></div>
        
        <!-- Additional Curved Decorative Elements -->
        <div class="hero-curve-decoration" style="position: absolute; top: -2px; left: 0; right: 0; height: 30px; background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.02)); border-radius: 0 0 60px 60px; transform: scaleY(0.8);"></div>
        
        <!-- Subtle Inner Glow -->
        <div class="hero-inner-glow" style="position: absolute; top: 0; left: 0; right: 0; height: 15px; background: radial-gradient(ellipse at center, rgba(255,255,255,0.08) 0%, transparent 70%); border-radius: 0 0 50px 50px;"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content" style="opacity: 0; animation: fadeInLeft 1s ease forwards;">
                        <div class="welcome-badge mb-3" style="display: inline-block; background: rgba(255,255,255,0.2); color: #fff; padding: 0.6rem 1.2rem; border-radius: 20px; font-size: 0.9rem; font-weight: 600; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3);">
                            <i class="fas fa-shield-alt me-2"></i>Admin Panel
                        </div>
                        <h1 class="hero-title" style="font-family:'Dancing Script',cursive; color:#fff; font-size:3.5rem; font-weight:700; margin-bottom:1rem; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                            Welcome Back, Admin
                        </h1>
                        <p class="hero-subtitle" style="color:rgba(255,255,255,0.9); font-size:1.2rem; margin:0; font-weight:400;">
                            Manage your e-commerce platform with style and efficiency
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="hero-icon" style="opacity: 0; animation: fadeInRight 1s ease forwards 0.3s;">
                        <div class="admin-avatar" style="width:120px; height:120px; background: rgba(255,255,255,0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto; backdrop-filter: blur(10px); border: 3px solid rgba(255,255,255,0.3);">
                            <i class="fas fa-user-cog" style="color:#fff; font-size:3rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Quick Stats Cards -->
        <div class="row mb-5">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card" style="background: linear-gradient(135deg, #e75480, #ff6b9d); border-radius:20px; padding:2rem; text-align:center; color:#fff; box-shadow: 0 15px 35px rgba(231,84,128,0.3); transition:all 0.3s ease;">
                    <div class="stat-icon mb-3" style="width:60px; height:60px; background:rgba(255,255,255,0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto; backdrop-filter: blur(10px);">
                        <i class="fas fa-box" style="font-size:1.8rem;"></i>
                    </div>
                    <h3 style="font-size:2.5rem; font-weight:700; margin-bottom:0.5rem;"><?php echo count($products); ?></h3>
                    <p style="margin:0; opacity:0.9; font-weight:500;">Total Products</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card" style="background: linear-gradient(135deg, #28a745, #20c997); border-radius:20px; padding:2rem; text-align:center; color:#fff; box-shadow: 0 15px 35px rgba(40,167,69,0.3); transition:all 0.3s ease;">
                    <div class="stat-icon mb-3" style="width:60px; height:60px; background:rgba(255,255,255,0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto; backdrop-filter: blur(10px);">
                        <i class="fas fa-tag" style="font-size:1.8rem;"></i>
                    </div>
                    <h3 style="font-size:2.5rem; font-weight:700; margin-bottom:0.5rem;">5</h3>
                    <p style="margin:0; opacity:0.9; font-weight:500;">Active Coupons</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card" style="background: linear-gradient(135deg, #17a2b8, #6f42c1); border-radius:20px; padding:2rem; text-align:center; color:#fff; box-shadow: 0 15px 35px rgba(23,162,184,0.3); transition:all 0.3s ease;">
                    <div class="stat-icon mb-3" style="width:60px; height:60px; background:rgba(255,255,255,0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto; backdrop-filter: blur(10px);">
                        <i class="fas fa-shopping-cart" style="font-size:1.8rem;"></i>
                    </div>
                    <h3 style="font-size:2.5rem; font-weight:700; margin-bottom:0.5rem;">12</h3>
                    <p style="margin:0; opacity:0.9; font-weight:500;">Total Orders</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card" style="background: linear-gradient(135deg, #ffc107, #fd7e14); border-radius:20px; padding:2rem; text-align:center; color:#fff; box-shadow: 0 15px 35px rgba(255,193,7,0.3); transition:all 0.3s ease;">
                    <div class="stat-icon mb-3" style="width:60px; height:60px; background:rgba(255,255,255,0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto; backdrop-filter: blur(10px);">
                        <i class="fas fa-users" style="font-size:1.8rem;"></i>
                    </div>
                    <h3 style="font-size:2.5rem; font-weight:700; margin-bottom:0.5rem;">8</h3>
                    <p style="margin:0; opacity:0.9; font-weight:500;">Registered Users</p>
                </div>
            </div>
        </div>

        <!-- Admin Navigation Cards -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="section-header text-center mb-5" style="position: relative; padding: 3rem 0;">
                    <!-- Decorative Background Elements -->
                    <div class="header-bg-decoration" style="position: absolute; top: 0; left: 50%; transform: translateX(-50%); width: 200px; height: 200px; background: radial-gradient(circle, rgba(231,84,128,0.08) 0%, rgba(255,107,157,0.08) 50%, transparent 70%); border-radius: 50%; z-index: 0;"></div>
                    
                    <!-- Main Header Content -->
                    <div class="header-content" style="position: relative; z-index: 1;">
                        <!-- Elegant Badge -->
                        <div class="elegant-badge mb-4" style="display: inline-block; background: linear-gradient(135deg, rgba(231,84,128,0.1), rgba(255,107,157,0.1)); color: #e75480; padding: 0.8rem 1.5rem; border-radius: 25px; font-size: 0.9rem; font-weight: 600; border: 1px solid rgba(231,84,128,0.2); backdrop-filter: blur(10px); box-shadow: 0 5px 15px rgba(231,84,128,0.1);">
                            <i class="fas fa-magic me-2" style="color: #e75480;"></i>Admin Tools
                        </div>
                        
                        <!-- Main Title with Enhanced Styling -->
                        <h2 class="main-title" style="font-family:'Dancing Script',cursive; color:#e75480; font-size:3.2rem; font-weight:700; margin-bottom:1rem; text-shadow: 0 3px 15px rgba(231,84,128,0.2); position: relative;">
                            Quick Actions
                            <!-- Decorative Underline -->
                            <div class="title-underline" style="position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); width: 120px; height: 3px; background: linear-gradient(90deg, transparent, #e75480, transparent); border-radius: 2px;"></div>
                        </h2>
                        
                        <!-- Enhanced Subtitle -->
                        <p class="elegant-subtitle" style="color:#666; font-size:1.2rem; font-weight:400; margin-bottom:2rem; line-height:1.6; max-width: 600px; margin-left: auto; margin-right: auto; position: relative;">
                            <span style="position: relative; padding: 0 1rem;">
                                <i class="fas fa-star" style="color: #e75480; font-size: 0.8rem; margin-right: 0.5rem; opacity: 0.7;"></i>
                                Manage your platform efficiently with our intuitive tools
                                <i class="fas fa-star" style="color: #e75480; font-size: 0.8rem; margin-left: 0.5rem; opacity: 0.7;"></i>
                            </span>
                        </p>
                        
                        <!-- Decorative Icons Row -->
                        <div class="decorative-icons mb-3" style="display: flex; justify-content: center; gap: 2rem; opacity: 0.6;">
                            <div class="deco-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, rgba(231,84,128,0.1), rgba(255,107,157,0.1)); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(231,84,128,0.2);">
                                <i class="fas fa-cog" style="color: #e75480; font-size: 1rem;"></i>
                            </div>
                            <div class="deco-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, rgba(255,193,7,0.1), rgba(255,140,0,0.1)); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255,193,7,0.2);">
                                <i class="fas fa-tools" style="color: #ffc107; font-size: 1rem;"></i>
                            </div>
                            <div class="deco-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, rgba(40,167,69,0.1), rgba(32,201,151,0.1)); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(40,167,69,0.2);">
                                <i class="fas fa-chart-line" style="color: #28a745; font-size: 1rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="add_product.php" class="action-card" style="display:block; text-decoration:none; background:rgba(255,255,255,0.7); backdrop-filter:blur(20px); border-radius:20px; padding:2rem; text-align:center; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition:all 0.3s ease; border: 1px solid rgba(231,84,128,0.15);">
                    <div class="action-icon mb-3" style="width:80px; height:80px; background:linear-gradient(135deg, #e75480, #ff6b9d); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto; transition:all 0.3s ease;">
                        <i class="fas fa-plus" style="color:#fff; font-size:2rem;"></i>
                    </div>
                    <h4 style="color:#333; font-weight:600; margin-bottom:0.5rem;">Add Product</h4>
                    <p style="color:#666; font-size:0.9rem; margin:0;">Create new products for your store</p>
                </a>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="manage_coupons.php" class="action-card" style="display:block; text-decoration:none; background:rgba(255,255,255,0.7); backdrop-filter:blur(20px); border-radius:20px; padding:2rem; text-align:center; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition:all 0.3s ease; border: 1px solid rgba(40,167,69,0.15);">
                    <div class="action-icon mb-3" style="width:80px; height:80px; background:linear-gradient(135deg, #28a745, #20c997); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto; transition:all 0.3s ease;">
                        <i class="fas fa-tag" style="color:#fff; font-size:2rem;"></i>
                    </div>
                    <h4 style="color:#333; font-weight:600; margin-bottom:0.5rem;">Manage Coupons</h4>
                    <p style="color:#666; font-size:0.9rem; margin:0;">Create and manage discount codes</p>
                </a>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="../order_history.php" class="action-card" style="display:block; text-decoration:none; background:rgba(255,255,255,0.7); backdrop-filter:blur(20px); border-radius:20px; padding:2rem; text-align:center; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition:all 0.3s ease; border: 1px solid rgba(23,162,184,0.15);">
                    <div class="action-icon mb-3" style="width:80px; height:80px; background:linear-gradient(135deg, #17a2b8, #6f42c1); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto; transition:all 0.3s ease;">
                        <i class="fas fa-shopping-cart" style="color:#fff; font-size:2rem;"></i>
                    </div>
                    <h4 style="color:#333; font-weight:600; margin-bottom:0.5rem;">View Orders</h4>
                    <p style="color:#666; font-size:0.9rem; margin:0;">Monitor customer orders and status</p>
                </a>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="../index.php" class="action-card" style="display:block; text-decoration:none; background:rgba(255,255,255,0.7); backdrop-filter:blur(20px); border-radius:20px; padding:2rem; text-align:center; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition:all 0.3s ease; border: 1px solid rgba(108,117,125,0.15);">
                    <div class="action-icon mb-3" style="width:80px; height:80px; background:linear-gradient(135deg, #6c757d, #495057); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto; transition:all 0.3s ease;">
                        <i class="fas fa-home" style="color:#fff; font-size:2rem;"></i>
                    </div>
                    <h4 style="color:#333; font-weight:600; margin-bottom:0.5rem;">Back to Site</h4>
                    <p style="color:#666; font-size:0.9rem; margin:0;">Return to the main website</p>
                </a>
            </div>
        </div>
        
        <!-- Products Management Section -->
        <div class="row">
            <div class="col-12">
                <div class="products-section" style="background:rgba(255,255,255,0.6); backdrop-filter:blur(25px); border-radius:25px; padding:2.5rem; box-shadow: 0 15px 35px rgba(0,0,0,0.08); border: 1px solid rgba(231,84,128,0.2);">
                    <div class="section-header text-center mb-4">
                        <div class="header-decoration mb-3" style="width:80px; height:4px; background:linear-gradient(90deg, #e75480, #ff6b9d); margin:0 auto; border-radius:2px;"></div>
                        <h3 style="font-family:'Dancing Script',cursive; color:#e75480; font-size:2.2rem; font-weight:700; margin-bottom:0.5rem;">
                            Product Management
                        </h3>
                        <p style="color:#666; font-size:1rem; font-style:italic;">Manage your product catalog efficiently</p>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover" style="border-radius:15px; overflow:hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                            <thead style="background: linear-gradient(135deg, rgba(248,249,250,0.8), rgba(233,236,239,0.6)); backdrop-filter:blur(15px);">
                                <tr>
                                    <th style="border:none; padding:1.2rem; font-weight:600; color:#333; text-transform:uppercase; letter-spacing:0.5px; font-size:0.9rem;">ID</th>
                                    <th style="border:none; padding:1.2rem; font-weight:600; color:#333; text-transform:uppercase; letter-spacing:0.5px; font-size:0.9rem;">Product Name</th>
                                    <th style="border:none; padding:1.2rem; font-weight:600; color:#333; text-transform:uppercase; letter-spacing:0.5px; font-size:0.9rem;">Price</th>
                                    <th style="border:none; padding:1.2rem; font-weight:600; color:#333; text-transform:uppercase; letter-spacing:0.5px; font-size:0.9rem;">Category</th>
                                    <th style="border:none; padding:1.2rem; font-weight:600; color:#333; text-transform:uppercase; letter-spacing:0.5px; font-size:0.9rem;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                    <tr style="transition:all 0.3s ease;">
                                        <td style="padding:1.2rem; border:none; font-weight:600; color:#666;">#<?php echo $product['id']; ?></td>
                                        <td style="padding:1.2rem; border:none; color:#333; font-weight:500;"><?php echo e($product['name']); ?></td>
                                        <td style="padding:1.2rem; border:none; color:#e75480; font-weight:700; font-size:1.1rem;">$<?php echo number_format($product['price'], 2); ?></td>
                                        <td style="padding:1.2rem; border:none;">
                                            <span class="category-badge" style="background: linear-gradient(135deg, rgba(231,84,128,0.1), rgba(255,107,157,0.1)); color:#e75480; padding:0.5rem 1rem; border-radius:15px; font-size:0.85rem; font-weight:600; border: 1px solid rgba(231,84,128,0.2);">
                                                <?php
                                                global $conn;
                                                $cat = $conn->query('SELECT name FROM categories WHERE id = ' . intval($product['category_id']));
                                                $cat_row = $cat ? $cat->fetch_assoc() : null;
                                                echo $cat_row ? e($cat_row['name']) : 'Uncategorized';
                                                ?>
                                            </span>
                                        </td>
                                        <td style="padding:1.2rem; border:none;">
                                            <div class="action-buttons" style="display:flex; gap:0.5rem;">
                                                <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-edit" style="background: linear-gradient(135deg, #007bff, #0056b3); color:#fff; border:none; padding:0.5rem 1rem; border-radius:10px; font-size:0.85rem; font-weight:500; transition:all 0.3s ease; text-decoration:none;">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <a href="delete_product.php?id=<?php echo $product['id']; ?>" class="btn btn-delete" style="background: linear-gradient(135deg, #dc3545, #c82333); color:#fff; border:none; padding:0.5rem 1rem; border-radius:10px; font-size:0.85rem; font-weight:500; transition:all 0.3s ease; text-decoration:none;" onclick="return confirm('Are you sure you want to delete this product?');">
                                                    <i class="fas fa-trash me-1"></i>Delete
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Enhanced Admin Dashboard Styles */
.admin-dashboard-container {
    background: linear-gradient(135deg, rgba(248,249,250,0.3), rgba(255,255,255,0.1));
    min-height: 100vh;
    padding-bottom: 3rem;
    position: relative;
}

.admin-dashboard-container::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 80%, rgba(231,84,128,0.03) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255,107,157,0.03) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(255,193,7,0.02) 0%, transparent 50%),
        radial-gradient(circle at 60% 60%, rgba(40,167,69,0.02) 0%, transparent 50%);
    z-index: -1;
}

.admin-dashboard-container::after {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="subtle-dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="0.5" fill="rgba(231,84,128,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23subtle-dots)"/></svg>'),
        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="elegant-lines" width="100" height="100" patternUnits="userSpaceOnUse"><line x1="0" y1="0" x2="100" y2="100" stroke="rgba(255,107,157,0.02)" stroke-width="0.5"/><line x1="100" y1="0" x2="0" y2="100" stroke="rgba(231,84,128,0.02)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23elegant-lines)"/></svg>');
    z-index: -1;
    opacity: 0.8;
}

/* Additional Elegant Background Elements */
.admin-dashboard-container .container {
    position: relative;
    z-index: 1;
}

/* Floating Orbs Effect */
.admin-dashboard-container::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 80%, rgba(231,84,128,0.03) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255,107,157,0.03) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(255,193,7,0.02) 0%, transparent 50%),
        radial-gradient(circle at 60% 60%, rgba(40,167,69,0.02) 0%, transparent 50%),
        radial-gradient(circle at 10% 10%, rgba(108,117,125,0.02) 0%, transparent 50%),
        radial-gradient(circle at 90% 90%, rgba(23,162,184,0.02) 0%, transparent 50%);
    z-index: -1;
    animation: floatingOrbs 20s ease-in-out infinite;
}

@keyframes floatingOrbs {
    0%, 100% {
        transform: translateY(0) scale(1);
    }
    33% {
        transform: translateY(-10px) scale(1.05);
    }
    66% {
        transform: translateY(10px) scale(0.95);
    }
}

/* Hero Section Styles */
.dashboard-hero {
    position: relative;
    overflow: hidden;
}

.dashboard-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
}

/* Enhanced Top Border Styles */
.hero-top-border {
    animation: borderGlow 3s ease-in-out infinite alternate;
}

.hero-curve-decoration {
    animation: curveFloat 4s ease-in-out infinite;
}

.hero-inner-glow {
    animation: innerGlow 2.5s ease-in-out infinite alternate;
}

@keyframes borderGlow {
    0% {
        opacity: 0.8;
        transform: scaleY(1);
    }
    100% {
        opacity: 1;
        transform: scaleY(1.05);
    }
}

@keyframes curveFloat {
    0%, 100% {
        transform: scaleY(0.8) translateY(0);
    }
    50% {
        transform: scaleY(0.85) translateY(-2px);
    }
}

@keyframes innerGlow {
    0% {
        opacity: 0.6;
        transform: scaleX(1);
    }
    100% {
        opacity: 1;
        transform: scaleX(1.02);
    }
}

/* Animation Keyframes */
@keyframes fadeInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Stat Cards Enhancements */
.stat-card {
    transition: all 0.3s ease;
    cursor: pointer;
}

.stat-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.2) !important;
}

.stat-card:hover .stat-icon {
    transform: scale(1.1);
}

.stat-icon {
    transition: all 0.3s ease;
}

/* Action Cards Enhancements */
.action-card {
    transition: all 0.3s ease;
    backdrop-filter: blur(20px);
}

.action-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
    text-decoration: none;
    background: rgba(255,255,255,0.85) !important;
    border-color: rgba(231,84,128,0.3) !important;
}

.action-card:hover .action-icon {
    transform: scale(1.1);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.action-icon {
    transition: all 0.3s ease;
}

/* Products Section Enhancements */
.products-section {
    backdrop-filter: blur(25px);
    transition: all 0.3s ease;
}

.products-section:hover {
    background: rgba(255,255,255,0.75) !important;
    box-shadow: 0 20px 40px rgba(0,0,0,0.12) !important;
}

/* Table Enhancements */
.table tbody tr {
    transition: all 0.3s ease;
}

.table tbody tr:hover {
    background: linear-gradient(135deg, rgba(231,84,128,0.05), rgba(255,107,157,0.05)) !important;
    transform: scale(1.01);
}

/* Button Enhancements */
.btn-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,123,255,0.3);
    text-decoration: none;
    color: #fff;
}

.btn-delete:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(220,53,69,0.3);
    text-decoration: none;
    color: #fff;
}

/* Category Badge Enhancements */
.category-badge {
    transition: all 0.3s ease;
}

.category-badge:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(231,84,128,0.2);
}

/* Section Header Enhancements */
.section-header {
    transition: all 0.3s ease;
    overflow: hidden;
}

.section-header:hover .header-bg-decoration {
    transform: translateX(-50%) scale(1.1);
}

.header-bg-decoration {
    transition: all 0.6s ease;
}

.section-header:hover .elegant-badge {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(231,84,128,0.2);
}

.elegant-badge {
    transition: all 0.3s ease;
}

.section-header:hover .main-title {
    transform: scale(1.02);
}

.main-title {
    transition: all 0.3s ease;
}

.section-header:hover .title-underline {
    transform: translateX(-50%) scaleX(1.3);
}

.title-underline {
    transition: all 0.4s ease;
}

.section-header:hover .elegant-subtitle {
    transform: translateY(-2px);
}

.elegant-subtitle {
    transition: all 0.3s ease;
}

.section-header:hover .decorative-icons {
    opacity: 0.8;
}

.decorative-icons {
    transition: all 0.4s ease;
}

.section-header:hover .deco-icon {
    transform: scale(1.1) rotate(5deg);
}

.deco-icon {
    transition: all 0.3s ease;
}

.deco-icon:nth-child(2) {
    transition-delay: 0.1s;
}

.deco-icon:nth-child(3) {
    transition-delay: 0.2s;
}

/* Responsive Adjustments */
@media (max-width: 991px) {
    .hero-title {
        font-size: 2.8rem !important;
    }
    
    .hero-content {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .hero-visual {
        text-align: center;
    }
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2.2rem !important;
    }
    
    .hero-subtitle {
        font-size: 1rem !important;
    }
    
    .stat-card {
        margin-bottom: 1.5rem;
    }
    
    .action-card {
        margin-bottom: 1.5rem;
    }
}

/* Smooth transitions */
.dashboard-hero, .stat-card, .action-card, .table tbody tr {
    transition: all 0.3s ease;
}
</style>

<script>
// Enhanced hover effects and animations
document.addEventListener('DOMContentLoaded', function() {
    // Stat cards hover effect
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Action cards hover effect
    const actionCards = document.querySelectorAll('.action-card');
    actionCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Table rows hover effect
    const tableRows = document.querySelectorAll('.table tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.01)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
});
</script>

<?php require_once '../includes/footer.php'; ?> 
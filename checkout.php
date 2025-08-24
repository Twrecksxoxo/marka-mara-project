<?php
require_once 'includes/functions.php';
if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$items = get_cart_items($user_id);
if (empty($items)) {
    echo '<p>Your cart is empty.</p>';
    require_once 'includes/footer.php';
    exit;
}

$total = 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}

$discount_amount = 0;
$final_total = $total;
$applied_coupon = null;
$coupon_message = '';

// Handle coupon application
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_coupon'])) {
    $coupon_code = trim($_POST['coupon_code']);
    if (!empty($coupon_code)) {
        $validation = validate_coupon($coupon_code, $user_id, $total);
        if ($validation['valid']) {
            $applied_coupon = $validation['coupon'];
            $discount_amount = calculate_discount($applied_coupon, $total);
            $final_total = $total - $discount_amount;
            $coupon_message = "Coupon applied successfully!";
        } else {
            $coupon_message = $validation['message'];
        }
    }
}

// Handle order placement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    global $conn;
    
    // Calculate final total with discount
    $final_total = $total;
    if ($applied_coupon) {
        $discount_amount = calculate_discount($applied_coupon, $total);
        $final_total = $total - $discount_amount;
    }
    
    $stmt = $conn->prepare('INSERT INTO orders (user_id, total, coupon_id) VALUES (?, ?, ?)');
    $coupon_id = $applied_coupon ? $applied_coupon['id'] : null;
    $stmt->bind_param('idi', $user_id, $final_total, $coupon_id);
    $stmt->execute();
    $order_id = $conn->insert_id;
    
    foreach ($items as $item) {
        $stmt2 = $conn->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
        $stmt2->bind_param('iiid', $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $stmt2->execute();
    }
    
    // Apply coupon to order if used
    if ($applied_coupon) {
        apply_coupon_to_order($applied_coupon['id'], $user_id, $order_id);
    }
    
    // Clear cart
    $conn->query('DELETE FROM cart WHERE user_id = ' . intval($user_id));
    
    echo '<div class="order-success-container" style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg, rgba(231,84,128,0.05), rgba(255,107,157,0.05));">
      <div class="success-card" style="background:linear-gradient(135deg, #fff, #fafbfc);border-radius:25px;box-shadow:0 20px 40px rgba(0,0,0,0.1);padding:4rem 3rem;max-width:500px;width:100%;text-align:center;position:relative;overflow:hidden;">
        <!-- Decorative Elements -->
        <div style="position:absolute;top:0;right:0;width:100px;height:100px;background:linear-gradient(135deg, rgba(231,84,128,0.03), rgba(255,107,157,0.03));border-radius:0 25px 0 100px;"></div>
        <div style="position:absolute;bottom:0;left:0;width:80px;height:80px;background:linear-gradient(135deg, rgba(255,193,7,0.03), rgba(255,140,0,0.03));border-radius:0 80px 0 25px;"></div>
        
        <!-- Success Icon -->
        <div class="success-icon" style="width:120px;height:120px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 2rem;box-shadow:0 10px 30px rgba(231,84,128,0.3);position:relative;z-index:2;">
          <i class="fas fa-check" style="color:#fff;font-size:3rem;"></i>
        </div>
        
        <!-- Success Message -->
        <div class="success-content" style="position:relative;z-index:2;">
          <h1 style="font-family:\'Dancing Script\',cursive;font-size:2.5rem;color:#e75480;font-weight:700;margin-bottom:1rem;">Order Confirmed!</h1>
          <p style="font-size:1.2rem;color:#333;margin-bottom:1.5rem;line-height:1.6;">Your order has been successfully placed and is being processed. You will receive a confirmation email shortly.</p>
          
          <!-- Order Details -->
          <div class="order-details" style="background:linear-gradient(135deg, rgba(231,84,128,0.05), rgba(255,107,157,0.05));border-radius:15px;padding:1.5rem;margin-bottom:2rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.5rem;">
              <span style="color:#666;font-weight:500;">Order Total:</span>
              <span style="color:#e75480;font-weight:700;font-size:1.2rem;">$' . number_format($final_total, 2) . '</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
              <span style="color:#666;font-weight:500;">Order ID:</span>
              <span style="color:#333;font-weight:600;">#' . str_pad($order_id, 6, '0', STR_PAD_LEFT) . '</span>
            </div>
          </div>
          
          <!-- Action Buttons -->
          <div class="success-actions" style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
            <a href="order_history.php" class="btn primary-btn" style="background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;font-weight:600;padding:1rem 2rem;border-radius:12px;text-decoration:none;transition:all 0.3s ease;box-shadow:0 4px 15px rgba(231,84,128,0.3);display:flex;align-items:center;gap:0.5rem;">
              <i class="fas fa-list"></i>
              View Orders
            </a>
            <a href="index.php" class="btn secondary-btn" style="background:transparent;color:#e75480;border:2px solid rgba(231,84,128,0.3);font-weight:600;padding:1rem 2rem;border-radius:12px;text-decoration:none;transition:all 0.3s ease;display:flex;align-items:center;gap:0.5rem;">
              <i class="fas fa-home"></i>
              Continue Shopping
            </a>
          </div>
          
          <!-- Additional Info -->
          <div class="additional-info" style="margin-top:2rem;padding-top:2rem;border-top:1px solid rgba(231,84,128,0.1);">
            <div style="display:flex;justify-content:center;gap:2rem;flex-wrap:wrap;">
              <div style="display:flex;align-items:center;gap:0.5rem;color:#666;font-size:0.9rem;">
                <i class="fas fa-envelope" style="color:#e75480;"></i>
                Email confirmation sent
              </div>
              <div style="display:flex;align-items:center;gap:0.5rem;color:#666;font-size:0.9rem;">
                <i class="fas fa-clock" style="color:#e75480;"></i>
                Processing within 24h
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>';
    require_once 'includes/footer.php';
    exit;
}

require_once 'includes/header.php';
?>

<!-- Enhanced Checkout Container -->
<div class="checkout-container">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Checkout Header -->
                <div class="checkout-header text-center mb-5">
                    <div class="header-decoration mb-3" style="width:80px;height:4px;background:linear-gradient(90deg, #e75480, #ff6b9d);margin:0 auto;border-radius:2px;"></div>
                    <h1 style="font-family:'Dancing Script',cursive;color:#e75480;font-size:3rem;font-weight:700;margin-bottom:0.5rem;">
                        Complete Your Order
                    </h1>
                    <p style="color:#666;font-size:1.1rem;font-style:italic;">Secure checkout with premium experience</p>
                </div>

                <!-- Main Checkout Card -->
                <div class="checkout-card">
                    <div class="card shadow-xl border-0" style="border-radius: 25px; overflow: hidden; background: linear-gradient(135deg, #fff, #fafbfc); box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                        <!-- Decorative Elements -->
                        <div class="card-decoration-top" style="position:absolute;top:0;right:0;width:120px;height:120px;background:linear-gradient(135deg, rgba(231,84,128,0.03), rgba(255,107,157,0.03));border-radius:0 25px 0 120px;z-index:1;"></div>
                        <div class="card-decoration-bottom" style="position:absolute;bottom:0;left:0;width:100px;height:100px;background:linear-gradient(135deg, rgba(255,193,7,0.03), rgba(255,140,0,0.03));border-radius:0 100px 0 25px;z-index:1;"></div>
                        
                        <div class="card-body p-5" style="position:relative;z-index:2;">
                            <!-- Order Summary Section -->
                            <div class="order-summary-section mb-5">
                                <div class="section-header mb-4">
                                    <div class="d-flex align-items-center">
                                        <div class="section-icon me-3" style="width:50px;height:50px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                            <i class="fas fa-shopping-bag" style="color:#fff;font-size:1.2rem;"></i>
                                        </div>
                                        <h3 style="color:#333;font-weight:700;margin:0;">Order Summary</h3>
                                    </div>
                                </div>
                                
                                <div class="order-items-container">
                                    <div class="table-responsive">
                                        <table class="table order-table">
                                            <thead>
                                                <tr style="background:linear-gradient(135deg, rgba(231,84,128,0.05), rgba(255,107,157,0.05));">
                                                    <th style="border:none;color:#333;font-weight:600;padding:1rem;font-size:0.95rem;">Product</th>
                                                    <th style="border:none;color:#333;font-weight:600;padding:1rem;font-size:0.95rem;text-align:center;">Price</th>
                                                    <th style="border:none;color:#333;font-weight:600;padding:1rem;font-size:0.95rem;text-align:center;">Quantity</th>
                                                    <th style="border:none;color:#333;font-weight:600;padding:1rem;font-size:0.95rem;text-align:right;">Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($items as $item): ?>
                                                <tr class="order-item-row">
                                                    <td style="border:none;padding:1rem;vertical-align:middle;">
                                                        <div class="product-info">
                                                            <div class="product-name" style="font-weight:600;color:#333;font-size:1rem;"><?php echo e($item['name']); ?></div>
                                                            <div class="product-meta" style="color:#666;font-size:0.9rem;">SKU: <?php echo strtoupper(substr($item['name'], 0, 3)) . rand(1000, 9999); ?></div>
                                                        </div>
                                                    </td>
                                                    <td style="border:none;padding:1rem;text-align:center;vertical-align:middle;">
                                                        <span style="font-weight:600;color:#e75480;font-size:1rem;">$<?php echo number_format($item['price'], 2); ?></span>
                                                    </td>
                                                    <td style="border:none;padding:1rem;text-align:center;vertical-align:middle;">
                                                        <div class="quantity-badge" style="background:linear-gradient(135deg, rgba(231,84,128,0.1), rgba(255,107,157,0.1));color:#e75480;padding:0.4rem 0.8rem;border-radius:8px;font-weight:600;display:inline-block;">
                                                            <?php echo $item['quantity']; ?>
                                                        </div>
                                                    </td>
                                                    <td style="border:none;padding:1rem;text-align:right;vertical-align:middle;">
                                                        <span style="font-weight:700;color:#333;font-size:1.1rem;">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Coupon Section -->
                            <div class="coupon-section mb-5">
                                <div class="coupon-container" style="background:linear-gradient(135deg, rgba(231,84,128,0.02), rgba(255,107,157,0.02));border:2px dashed rgba(231,84,128,0.3);border-radius:20px;padding:2rem;">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="coupon-icon me-3" style="width:45px;height:45px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                            <i class="fas fa-ticket-alt" style="color:#fff;font-size:1.1rem;"></i>
                                        </div>
                                        <h4 style="color:#333;font-weight:600;margin:0;">Have a Coupon Code?</h4>
                                    </div>
                                    
                                    <?php if (!empty($coupon_message)): ?>
                                        <div class="coupon-message mb-3">
                                            <div class="alert <?php echo strpos($coupon_message, 'successfully') !== false ? 'alert-success' : 'alert-danger'; ?>" 
                                                 style="border-radius:15px;border:none;background:<?php echo strpos($coupon_message, 'successfully') !== false ? 'linear-gradient(135deg, #d4edda, #c3e6cb)' : 'linear-gradient(135deg, #f8d7da, #f5c6cb)'; ?>;color:<?php echo strpos($coupon_message, 'successfully') !== false ? '#155724' : '#721c24'; ?>;font-weight:500;padding:1rem;">
                                                <i class="fas <?php echo strpos($coupon_message, 'successfully') !== false ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> me-2"></i>
                                                <?php echo $coupon_message; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($applied_coupon): ?>
                                        <div class="applied-coupon mb-3">
                                            <div class="alert alert-success" style="border-radius:15px;border:none;background:linear-gradient(135deg, #d4edda, #c3e6cb);color:#155724;font-weight:500;padding:1rem;">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-check-circle me-2"></i>
                                                    <div>
                                                        <strong>Applied Coupon:</strong> 
                                                        <span class="coupon-code" style="background:rgba(231,84,128,0.1);color:#e75480;padding:0.2rem 0.5rem;border-radius:6px;font-weight:600;margin:0 0.5rem;">
                                                            <?php echo e($applied_coupon['code']); ?>
                                                        </span>
                                                        <span style="color:#28a745;font-weight:600;">
                                                            (<?php echo $applied_coupon['discount_type'] == 'percentage' ? $applied_coupon['discount_value'] . '%' : '$' . $applied_coupon['discount_value']; ?> off)
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <form method="post" class="coupon-form">
                                        <div class="d-flex gap-3">
                                            <div class="flex-grow-1">
                                                <input type="text" name="coupon_code" class="form-control coupon-input" 
                                                       placeholder="Enter your coupon code here..." 
                                                       value="<?php echo isset($_POST['coupon_code']) ? e($_POST['coupon_code']) : ''; ?>"
                                                       style="border-radius:12px;border:2px solid #e9ecef;padding:1rem;font-size:1rem;transition:all 0.3s ease;">
                                            </div>
                                            <button type="submit" name="apply_coupon" class="btn apply-coupon-btn" 
                                                    style="background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;font-weight:600;padding:1rem 2rem;border-radius:12px;border:none;font-size:1rem;transition:all 0.3s ease;box-shadow:0 4px 15px rgba(231,84,128,0.3);">
                                                <i class="fas fa-magic me-2"></i>Apply
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                            <!-- Total Calculation Section -->
                            <div class="total-calculation-section mb-5">
                                <div class="total-container" style="background:linear-gradient(135deg, rgba(231,84,128,0.05), rgba(255,107,157,0.05));border-radius:20px;padding:2rem;">
                                    <h4 style="color:#333;font-weight:600;margin-bottom:1.5rem;text-align:center;">Order Total</h4>
                                    
                                    <div class="calculation-rows">
                                        <div class="calculation-row d-flex justify-content-between align-items-center mb-3">
                                            <span style="color:#666;font-size:1rem;">Subtotal:</span>
                                            <span style="font-weight:600;color:#333;font-size:1.1rem;">$<?php echo number_format($total, 2); ?></span>
                                        </div>
                                        
                                        <?php if ($discount_amount > 0): ?>
                                        <div class="calculation-row d-flex justify-content-between align-items-center mb-3">
                                            <span style="color:#28a745;font-size:1rem;">
                                                <i class="fas fa-tag me-1"></i>Discount:
                                            </span>
                                            <span style="font-weight:600;color:#28a745;font-size:1.1rem;">-$<?php echo number_format($discount_amount, 2); ?></span>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <div class="total-divider" style="height:1px;background:rgba(231,84,128,0.2);margin:1rem 0;"></div>
                                        
                                        <div class="final-total d-flex justify-content-between align-items-center">
                                            <span style="color:#333;font-weight:700;font-size:1.3rem;">Total:</span>
                                            <span style="font-weight:700;color:#e75480;font-size:1.5rem;text-shadow:0 2px 4px rgba(231,84,128,0.1);">$<?php echo number_format($final_total, 2); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Place Order Section -->
                            <div class="place-order-section">
                                <div class="text-center">
                                    <form method="post" style="display:inline;">
                                        <button type="submit" name="place_order" class="btn place-order-btn" 
                                                style="background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;font-weight:700;padding:1.2rem 3rem;border-radius:15px;border:none;font-size:1.2rem;transition:all 0.3s ease;box-shadow:0 8px 25px rgba(231,84,128,0.3);display:flex;align-items:center;gap:0.5rem;margin:0 auto;">
                                            <i class="fas fa-lock"></i>
                                            Secure Checkout - $<?php echo number_format($final_total, 2); ?>
                                        </button>
                                    </form>
                                    
                                    <div class="security-badges mt-4">
                                        <div class="d-flex justify-content-center gap-4">
                                            <div class="security-badge" style="display:flex;align-items:center;gap:0.5rem;color:#666;font-size:0.9rem;">
                                                <i class="fas fa-shield-alt" style="color:#28a745;"></i>
                                                Secure Payment
                                            </div>
                                            <div class="security-badge" style="display:flex;align-items:center;gap:0.5rem;color:#666;font-size:0.9rem;">
                                                <i class="fas fa-truck" style="color:#007bff;"></i>
                                                Fast Delivery
                                            </div>
                                            <div class="security-badge" style="display:flex;align-items:center;gap:0.5rem;color:#666;font-size:0.9rem;">
                                                <i class="fas fa-undo" style="color:#ffc107;"></i>
                                                Easy Returns
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Enhanced Checkout Styles */
.checkout-container {
    position: relative;
    overflow: hidden;
}

.checkout-header {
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

/* Checkout Card Enhancements */
.checkout-card {
    opacity: 0;
    animation: fadeInUp 1s ease forwards 0.3s;
}

.checkout-card .card {
    transition: all 0.4s ease;
}

.checkout-card .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.15) !important;
}

/* Order Table Enhancements */
.order-table {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.order-item-row {
    transition: all 0.3s ease;
}

.order-item-row:hover {
    background: linear-gradient(135deg, rgba(231,84,128,0.02), rgba(255,107,157,0.02)) !important;
    transform: translateX(5px);
}

.quantity-badge {
    transition: all 0.3s ease;
}

.order-item-row:hover .quantity-badge {
    transform: scale(1.1);
    box-shadow: 0 2px 8px rgba(231,84,128,0.2);
}

/* Coupon Section Enhancements */
.coupon-container {
    transition: all 0.3s ease;
}

.coupon-container:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(231,84,128,0.1);
    border-color: rgba(231,84,128,0.5) !important;
}

.coupon-input {
    transition: all 0.3s ease;
}

.coupon-input:focus {
    border-color: #e75480 !important;
    box-shadow: 0 0 0 0.2rem rgba(231,84,128,0.25) !important;
    outline: none;
    transform: scale(1.02);
}

.apply-coupon-btn {
    transition: all 0.3s ease;
}

.apply-coupon-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(231,84,128,0.4) !important;
    background: linear-gradient(135deg, #ff6b9d, #e75480) !important;
}

.coupon-code {
    transition: all 0.3s ease;
}

.coupon-code:hover {
    transform: scale(1.05);
    box-shadow: 0 2px 8px rgba(231,84,128,0.2);
}

/* Total Calculation Enhancements */
.total-container {
    transition: all 0.3s ease;
}

.total-container:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(231,84,128,0.1);
}

.calculation-row {
    transition: all 0.3s ease;
}

.total-container:hover .calculation-row {
    transform: translateX(5px);
}

.final-total {
    transition: all 0.3s ease;
}

.total-container:hover .final-total {
    transform: scale(1.02);
}

/* Place Order Button Enhancements */
.place-order-btn {
    transition: all 0.3s ease;
}

.place-order-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(231,84,128,0.4) !important;
    background: linear-gradient(135deg, #ff6b9d, #e75480) !important;
}

/* Security Badges */
.security-badge {
    transition: all 0.3s ease;
}

.security-badge:hover {
    transform: translateY(-2px);
    color: #333 !important;
}

.security-badge i {
    transition: all 0.3s ease;
}

.security-badge:hover i {
    transform: scale(1.2);
}

/* Section Icons */
.section-icon {
    transition: all 0.3s ease;
}

.section-header:hover .section-icon {
    transform: scale(1.1);
    box-shadow: 0 4px 15px rgba(231,84,128,0.3);
}

/* Alert Enhancements */
.alert {
    transition: all 0.3s ease;
}

.alert:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .checkout-header h1 {
        font-size: 2.5rem !important;
    }
    
    .coupon-form {
        flex-direction: column !important;
        gap: 1rem !important;
    }
    
    .security-badges .d-flex {
        flex-direction: column !important;
        gap: 1rem !important;
    }
    
    .place-order-btn {
        padding: 1rem 2rem !important;
        font-size: 1.1rem !important;
    }
}

/* Smooth transitions */
.card, .btn, .form-control, .alert {
    transition: all 0.3s ease;
}
</style>

<?php require_once 'includes/footer.php'; ?> 
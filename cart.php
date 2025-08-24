<?php
require_once 'includes/functions.php';
if (!is_logged_in()) {
    redirect('login.php');
}
$user_id = $_SESSION['user_id'];
global $conn;
// Add to cart
if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = max(1, intval($_POST['quantity']));
    // Check if already in cart
    $stmt = $conn->prepare('SELECT id FROM cart WHERE user_id = ? AND product_id = ?');
    $stmt->bind_param('ii', $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        // Update quantity

        $stmt2 = $conn->prepare('UPDATE cart SET quantity = quantity + ? WHERE id = ?');
        $stmt2->bind_param('ii', $quantity, $row['id']);
        $stmt2->execute();
    } else {
        // Insert new
        $stmt2 = $conn->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)');
        $stmt2->bind_param('iii', $user_id, $product_id, $quantity);
        $stmt2->execute();
    }
    redirect('cart.php');
}
// Update quantities
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $cart_id => $qty) {
        $qty = max(1, intval($qty));
        $cart_id = intval($cart_id);
        $stmt = $conn->prepare('UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?');
        $stmt->bind_param('iii', $qty, $cart_id, $user_id);
        $stmt->execute();
    }
    redirect('cart.php');
}
// Remove item
if (isset($_POST['remove'])) {
    $cart_id = intval($_POST['remove']);
    $stmt = $conn->prepare('DELETE FROM cart WHERE id = ? AND user_id = ?');
    $stmt->bind_param('ii', $cart_id, $user_id);
    $stmt->execute();
    redirect('cart.php');
}
 $items = get_cart_items($user_id);
$total = 0;

require_once 'includes/header.php';
?>

<!-- Enhanced Shopping Bag Container -->
<div class="shopping-bag-container">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <!-- Shopping Bag Header -->
                <div class="bag-header text-center mb-5">
                    <div class="header-decoration mb-3" style="width:80px;height:4px;background:linear-gradient(90deg, #e75480, #ff6b9d);margin:0 auto;border-radius:2px;"></div>
                    <h1 style="font-family:'Dancing Script',cursive;color:#e75480;font-size:3rem;font-weight:700;margin-bottom:0.5rem;">
                        Your Shopping Bag
                    </h1>
                    <p style="color:#666;font-size:1.1rem;font-style:italic;">Premium shopping experience with elegant design</p>
                </div>

                <?php if (!empty($items)): ?>
                <div class="row">
                    <!-- Main Cart Items -->
                    <div class="col-lg-8 mb-4">
                        <div class="cart-items-card">
                            <div class="card shadow-xl border-0" style="border-radius: 25px; overflow: hidden; background: linear-gradient(135deg, #fff, #fafbfc); box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                                <!-- Decorative Elements -->
                                <div class="card-decoration-top" style="position:absolute;top:0;right:0;width:120px;height:120px;background:linear-gradient(135deg, rgba(231,84,128,0.03), rgba(255,107,157,0.03));border-radius:0 25px 0 120px;z-index:1;"></div>
                                <div class="card-decoration-bottom" style="position:absolute;bottom:0;left:0;width:100px;height:100px;background:linear-gradient(135deg, rgba(255,193,7,0.03), rgba(255,140,0,0.03));border-radius:0 100px 0 25px;z-index:1;"></div>
                                
                                <div class="card-body p-5" style="position:relative;z-index:2;">
                                    <form method="post">
                                        <!-- Cart Header -->
                                        <div class="cart-header mb-4">
                                            <div class="d-flex align-items-center">
                                                <div class="section-icon me-3" style="width:50px;height:50px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                                    <i class="fas fa-shopping-bag" style="color:#fff;font-size:1.2rem;"></i>
                                                </div>
                                                <h3 style="color:#333;font-weight:700;margin:0;">Shopping Cart Items</h3>
                                            </div>
                                        </div>

                                        <!-- Cart Items -->
                                        <div class="cart-items-container">
                                            <?php foreach ($items as $item):
                                                $subtotal = $item['price'] * $item['quantity'];
                                                $total += $subtotal;
                                            ?>
                                            <div class="cart-item-card mb-4">
                                                <div class="card border-0" style="border-radius: 20px; background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(250,251,252,0.9)); box-shadow: 0 8px 25px rgba(0,0,0,0.08); transition: all 0.3s ease;">
                                                    <div class="card-body p-4">
                                                        <div class="row align-items-center">
                                                            <!-- Product Image -->
                                                            <div class="col-md-2 text-center">
                                                                <div class="product-image-container" style="position:relative;display:inline-block;">
                                                                    <img src="<?php echo e($item['image'] ?? '/370-project/assets/bg1.jpg'); ?>" 
                                                                         class="cart-product-img" 
                                                                         alt="Product image"
                                                                         style="width:80px;height:80px;object-fit:cover;border-radius:15px;box-shadow:0 4px 15px rgba(0,0,0,0.1);transition:all 0.3s ease;">
                                                                    <div class="image-badge" style="position:absolute;top:-5px;right:-5px;background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;font-size:0.7rem;padding:0.2rem 0.4rem;border-radius:8px;font-weight:600;">PREMIUM</div>
                                                                </div>
                                                            </div>
                                                            
                                                            <!-- Product Info -->
                                                            <div class="col-md-3">
                                                                <div class="product-info">
                                                                    <div class="product-name" style="font-weight:700;color:#333;font-size:1.1rem;margin-bottom:0.3rem;"><?php echo e($item['name']); ?></div>
                                                                    <div class="product-meta" style="color:#666;font-size:0.9rem;">SKU: <?php echo strtoupper(substr($item['name'], 0, 3)) . rand(1000, 9999); ?></div>
                                                                </div>
                                                            </div>
                                                            
                                                            <!-- Price -->
                                                            <div class="col-md-2 text-center">
                                                                <div class="product-price" style="font-weight:700;color:#e75480;font-size:1.2rem;">$<?php echo number_format($item['price'], 2); ?></div>
                                                            </div>
                                                            
                                                            <!-- Quantity -->
                                                            <div class="col-md-2 text-center">
                                                                <div class="quantity-controls">
                                                                    <div class="quantity-container" style="display:flex;align-items:center;justify-content:center;gap:0.5rem;">
                                                                        <button type="button" class="qty-btn" onclick="updateQuantity(<?php echo $item['id']; ?>, -1)" style="width:35px;height:35px;border-radius:50%;border:none;background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;font-weight:700;transition:all 0.3s ease;">-</button>
                                                                        <input type="number" name="quantities[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="cart-qty-input" style="width:60px;text-align:center;border:2px solid #e9ecef;border-radius:10px;padding:0.5rem;font-weight:600;transition:all 0.3s ease;">
                                                                        <button type="button" class="qty-btn" onclick="updateQuantity(<?php echo $item['id']; ?>, 1)" style="width:35px;height:35px;border-radius:50%;border:none;background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;font-weight:700;transition:all 0.3s ease;">+</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            
                                                            <!-- Total -->
                                                            <div class="col-md-2 text-center">
                                                                <div class="product-total" style="font-weight:700;color:#333;font-size:1.3rem;">$<?php echo number_format($subtotal, 2); ?></div>
                                                            </div>
                                                            
                                                            <!-- Remove Button -->
                                                            <div class="col-md-1 text-center">
                                                                <button type="submit" name="remove" value="<?php echo $item['id']; ?>" class="remove-btn" title="Remove item" style="width:40px;height:40px;border-radius:50%;border:none;background:linear-gradient(135deg, #dc3545, #c82333);color:#fff;font-size:1.2rem;font-weight:700;transition:all 0.3s ease;box-shadow:0 4px 15px rgba(220,53,69,0.3);">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <!-- Cart Actions -->
                                        <div class="cart-actions mt-4">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <button type="submit" name="update_cart" class="update-cart-btn" style="background:linear-gradient(135deg, #6c757d, #5a6268);color:#fff;font-weight:600;padding:1rem 2rem;border-radius:12px;border:none;font-size:1rem;transition:all 0.3s ease;box-shadow:0 4px 15px rgba(108,117,125,0.3);">
                                                    <i class="fas fa-sync-alt me-2"></i>Update Cart
                                                </button>
                                                <a href="checkout.php" class="checkout-btn" style="background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;font-weight:700;padding:1rem 2.5rem;border-radius:12px;text-decoration:none;font-size:1.1rem;transition:all 0.3s ease;box-shadow:0 6px 20px rgba(231,84,128,0.3);display:flex;align-items:center;gap:0.5rem;">
                                                    <i class="fas fa-lock"></i>
                                                    Secure Checkout
                                                </a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <div class="col-lg-4">
                        <div class="cart-summary-card">
                            <div class="card shadow-xl border-0" style="border-radius: 25px; overflow: hidden; background: linear-gradient(135deg, #fff, #fafbfc); box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                                <!-- Decorative Elements -->
                                <div class="card-decoration-top" style="position:absolute;top:0;right:0;width:80px;height:80px;background:linear-gradient(135deg, rgba(231,84,128,0.03), rgba(255,107,157,0.03));border-radius:0 25px 0 80px;z-index:1;"></div>
                                <div class="card-decoration-bottom" style="position:absolute;bottom:0;left:0;width:60px;height:60px;background:linear-gradient(135deg, rgba(255,193,7,0.03), rgba(255,140,0,0.03));border-radius:0 60px 0 25px;z-index:1;"></div>
                                
                                <div class="card-body p-4" style="position:relative;z-index:2;">
                                    <!-- Summary Header -->
                                    <div class="summary-header mb-4">
                                        <div class="d-flex align-items-center">
                                            <div class="section-icon me-3" style="width:45px;height:45px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                                <i class="fas fa-calculator" style="color:#fff;font-size:1.1rem;"></i>
                                            </div>
                                            <h4 style="color:#333;font-weight:700;margin:0;">Order Summary</h4>
                                        </div>
                                    </div>

                                    <!-- Summary Details -->
                                    <div class="summary-details">
                                        <div class="summary-row d-flex justify-content-between align-items-center mb-3">
                                            <span style="color:#666;font-size:1rem;">Cart Subtotal:</span>
                                            <span style="font-weight:600;color:#333;font-size:1.1rem;">$<?php echo number_format($total, 2); ?></span>
                                        </div>
                                        <div class="summary-row d-flex justify-content-between align-items-center mb-3">
                                            <span style="color:#666;font-size:1rem;">
                                                <i class="fas fa-shipping-fast me-1" style="color:#28a745;"></i>Shipping:
                                            </span>
                                            <span style="font-weight:600;color:#28a745;font-size:1.1rem;">FREE</span>
                                        </div>
                                        
                                        <div class="summary-divider" style="height:1px;background:rgba(231,84,128,0.2);margin:1.5rem 0;"></div>
                                        
                                        <div class="final-total d-flex justify-content-between align-items-center mb-4">
                                            <span style="color:#333;font-weight:700;font-size:1.3rem;">Total:</span>
                                            <span style="font-weight:700;color:#e75480;font-size:1.5rem;text-shadow:0 2px 4px rgba(231,84,128,0.1);">$<?php echo number_format($total, 2); ?></span>
                                        </div>
                                    </div>

                                    <!-- Coupon Section -->
                                    <div class="coupon-section mb-4">
                                        <div class="coupon-container" style="background:linear-gradient(135deg, rgba(231,84,128,0.02), rgba(255,107,157,0.02));border:2px dashed rgba(231,84,128,0.3);border-radius:15px;padding:1.5rem;">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="coupon-icon me-2" style="width:35px;height:35px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                                    <i class="fas fa-ticket-alt" style="color:#fff;font-size:0.9rem;"></i>
                                                </div>
                                                <h6 style="color:#333;font-weight:600;margin:0;">Coupon Code</h6>
                                            </div>
                                            <input type="text" class="form-control coupon-input" placeholder="Enter coupon code" disabled style="border-radius:10px;border:2px solid #e9ecef;padding:0.8rem;font-size:0.9rem;background:#f8f9fa;opacity:0.7;">
                                            <button class="btn apply-coupon-btn mt-2" disabled style="width:100%;background:linear-gradient(135deg, #6c757d, #5a6268);color:#fff;font-weight:600;padding:0.8rem;border-radius:10px;border:none;font-size:0.9rem;opacity:0.7;cursor:not-allowed;">
                                                <i class="fas fa-magic me-2"></i>Apply
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Shipping Section -->
                                    <div class="shipping-section">
                                        <div class="shipping-container" style="background:linear-gradient(135deg, rgba(255,193,7,0.02), rgba(255,140,0,0.02));border:2px dashed rgba(255,193,7,0.3);border-radius:15px;padding:1.5rem;">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="shipping-icon me-2" style="width:35px;height:35px;background:linear-gradient(135deg, #ffc107, #ff8c00);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                                    <i class="fas fa-map-marker-alt" style="color:#fff;font-size:0.9rem;"></i>
                                                </div>
                                                <h6 style="color:#333;font-weight:600;margin:0;">Shipping Address</h6>
                                            </div>
                                            <input type="text" class="form-control shipping-input mb-2" placeholder="Country" disabled style="border-radius:10px;border:2px solid #e9ecef;padding:0.8rem;font-size:0.9rem;background:#f8f9fa;opacity:0.7;">
                                            <input type="text" class="form-control shipping-input mb-2" placeholder="State / City" disabled style="border-radius:10px;border:2px solid #e9ecef;padding:0.8rem;font-size:0.9rem;background:#f8f9fa;opacity:0.7;">
                                            <input type="text" class="form-control shipping-input mb-2" placeholder="ZIP Code" disabled style="border-radius:10px;border:2px solid #e9ecef;padding:0.8rem;font-size:0.9rem;background:#f8f9fa;opacity:0.7;">
                                            <button class="btn update-shipping-btn" disabled style="width:100%;background:linear-gradient(135deg, #6c757d, #5a6268);color:#fff;font-weight:600;padding:0.8rem;border-radius:10px;border:none;font-size:0.9rem;opacity:0.7;cursor:not-allowed;">
                                                <i class="fas fa-sync-alt me-2"></i>Update
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <!-- Empty Cart -->
                <div class="empty-cart-container text-center">
                    <div class="card shadow-xl border-0" style="border-radius: 25px; background: linear-gradient(135deg, #fff, #fafbfc); box-shadow: 0 20px 40px rgba(0,0,0,0.1); padding: 4rem 2rem;">
                        <!-- Decorative Elements -->
                        <div style="position:absolute;top:0;right:0;width:100px;height:100px;background:linear-gradient(135deg, rgba(231,84,128,0.03), rgba(255,107,157,0.03));border-radius:0 25px 0 100px;"></div>
                        <div style="position:absolute;bottom:0;left:0;width:80px;height:80px;background:linear-gradient(135deg, rgba(255,193,7,0.03), rgba(255,140,0,0.03));border-radius:0 80px 0 25px;"></div>
                        
                        <div style="position:relative;z-index:2;">
                                                         <div class="empty-cart-icon" style="width:120px;height:120px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 2rem;box-shadow:0 10px 30px rgba(231,84,128,0.3);">
                                 <span style="color:#fff;font-size:4rem;line-height:1;">😔</span>
                             </div>
                            <h2 style="font-family:'Dancing Script',cursive;color:#e75480;font-size:2.5rem;font-weight:700;margin-bottom:1rem;">Your Bag is Empty</h2>
                            <p style="color:#666;font-size:1.1rem;margin-bottom:2rem;">Looks like you haven't added any items to your shopping bag yet.</p>
                            <a href="index.php" class="btn continue-shopping-btn" style="background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;font-weight:700;padding:1rem 2.5rem;border-radius:15px;text-decoration:none;font-size:1.1rem;transition:all 0.3s ease;box-shadow:0 6px 20px rgba(231,84,128,0.3);display:inline-flex;align-items:center;gap:0.5rem;">
                                <i class="fas fa-shopping-cart"></i>
                                Start Shopping
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
/* Enhanced Shopping Bag Styles */
.shopping-bag-container {
    position: relative;
    overflow: hidden;
}

.bag-header {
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

/* Cart Items Card Enhancements */
.cart-items-card {
    opacity: 0;
    animation: fadeInUp 1s ease forwards 0.3s;
}

.cart-items-card .card {
    transition: all 0.4s ease;
}

.cart-items-card .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.15) !important;
}

/* Cart Item Card Enhancements */
.cart-item-card .card {
    transition: all 0.3s ease;
}

.cart-item-card .card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.12) !important;
}

/* Product Image Enhancements */
.cart-product-img {
    transition: all 0.3s ease;
}

.cart-item-card .card:hover .cart-product-img {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
}

.image-badge {
    transition: all 0.3s ease;
}

.cart-item-card .card:hover .image-badge {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(231,84,128,0.3);
}

/* Quantity Controls Enhancements */
.qty-btn {
    transition: all 0.3s ease;
}

.qty-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(231,84,128,0.4) !important;
}

.cart-qty-input {
    transition: all 0.3s ease;
}

.cart-qty-input:focus {
    border-color: #e75480 !important;
    box-shadow: 0 0 0 0.2rem rgba(231,84,128,0.25) !important;
    outline: none;
    transform: scale(1.02);
}

/* Remove Button Enhancements */
.remove-btn {
    transition: all 0.3s ease;
}

.remove-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(220,53,69,0.4) !important;
}

/* Cart Actions Enhancements */
.update-cart-btn {
    transition: all 0.3s ease;
}

.update-cart-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(108,117,125,0.4) !important;
}

.checkout-btn {
    transition: all 0.3s ease;
}

.checkout-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(231,84,128,0.4) !important;
    background: linear-gradient(135deg, #ff6b9d, #e75480) !important;
    text-decoration: none;
    color: #fff;
}

/* Cart Summary Enhancements */
.cart-summary-card .card {
    transition: all 0.4s ease;
}

.cart-summary-card .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.15) !important;
}

/* Summary Details Enhancements */
.summary-row {
    transition: all 0.3s ease;
}

.cart-summary-card .card:hover .summary-row {
    transform: translateX(5px);
}

.final-total {
    transition: all 0.3s ease;
}

.cart-summary-card .card:hover .final-total {
    transform: scale(1.02);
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

/* Shipping Section Enhancements */
.shipping-container {
    transition: all 0.3s ease;
}

.shipping-container:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255,193,7,0.1);
    border-color: rgba(255,193,7,0.5) !important;
}

/* Empty Cart Enhancements */
.empty-cart-container .card {
    transition: all 0.4s ease;
}

.empty-cart-container .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.15) !important;
}

.empty-cart-icon {
    transition: all 0.3s ease;
}

.empty-cart-container .card:hover .empty-cart-icon {
    transform: scale(1.05);
    box-shadow: 0 15px 35px rgba(231,84,128,0.4) !important;
}

.continue-shopping-btn {
    transition: all 0.3s ease;
}

.continue-shopping-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(231,84,128,0.4) !important;
    background: linear-gradient(135deg, #ff6b9d, #e75480) !important;
    text-decoration: none;
    color: #fff;
}

/* Section Icons */
.section-icon {
    transition: all 0.3s ease;
}

.cart-header:hover .section-icon,
.summary-header:hover .section-icon {
    transform: scale(1.1);
    box-shadow: 0 4px 15px rgba(231,84,128,0.3);
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .bag-header h1 {
        font-size: 2.5rem !important;
    }
    
    .cart-actions {
        flex-direction: column !important;
        gap: 1rem !important;
    }
    
    .checkout-btn {
        padding: 1rem 2rem !important;
        font-size: 1rem !important;
    }
    
    .update-cart-btn {
        padding: 1rem 2rem !important;
        font-size: 1rem !important;
    }
}

/* Smooth transitions */
.card, .btn, .form-control {
    transition: all 0.3s ease;
}
</style>

<script>
// Quantity update function
function updateQuantity(itemId, change) {
    const input = document.querySelector(`input[name="quantities[${itemId}]"]`);
    const currentValue = parseInt(input.value);
    const newValue = Math.max(1, currentValue + change);
    input.value = newValue;
}

// Add hover effects for quantity buttons
document.addEventListener('DOMContentLoaded', function() {
    const qtyBtns = document.querySelectorAll('.qty-btn');
    qtyBtns.forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1)';
        });
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
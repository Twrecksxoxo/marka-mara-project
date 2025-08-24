<?php
session_start();
require_once __DIR__ . '/../config.php';

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

function redirect($url) {
    header('Location: ' . $url);
    exit();
}

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function get_products($category_id = null) {
    global $conn;
    $sql = 'SELECT * FROM products';
    if ($category_id) {
        $sql .= ' WHERE category_id = ' . intval($category_id);
    }
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_categories() {
    global $conn;
    $result = $conn->query('SELECT * FROM categories');
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_cart_items($user_id) {
    global $conn;
    $sql = 'SELECT c.*, p.name, p.price, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ' . intval($user_id);
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Coupon Functions
function validate_coupon($code, $user_id, $order_total) {
    global $conn;
    
    $stmt = $conn->prepare('SELECT * FROM coupons WHERE code = ? AND is_active = 1');
    $stmt->bind_param('s', $code);
    $stmt->execute();
    $coupon = $stmt->get_result()->fetch_assoc();
    
    if (!$coupon) {
        return ['valid' => false, 'message' => 'Invalid coupon code.'];
    }
    
    // Check if expired
    if (strtotime($coupon['valid_until']) < time()) {
        return ['valid' => false, 'message' => 'Coupon has expired.'];
    }
    
    // Check if used up
    if ($coupon['max_uses'] && $coupon['used_count'] >= $coupon['max_uses']) {
        return ['valid' => false, 'message' => 'Coupon usage limit reached.'];
    }
    
    // Check minimum order amount
    if ($coupon['min_order_amount'] > 0 && $order_total < $coupon['min_order_amount']) {
        return ['valid' => false, 'message' => 'Minimum order amount not met.'];
    }
    
    // Check if user already used this coupon
    $usage_stmt = $conn->prepare('SELECT id FROM coupon_usage WHERE coupon_id = ? AND user_id = ?');
    $usage_stmt->bind_param('ii', $coupon['id'], $user_id);
    $usage_stmt->execute();
    if ($usage_stmt->get_result()->num_rows > 0) {
        return ['valid' => false, 'message' => 'You have already used this coupon.'];
    }
    
    return ['valid' => true, 'coupon' => $coupon];
}

function calculate_discount($coupon, $order_total) {
    if ($coupon['discount_type'] == 'percentage') {
        return ($order_total * $coupon['discount_value']) / 100;
    } else {
        return min($coupon['discount_value'], $order_total); // Don't discount more than order total
    }
}

function apply_coupon_to_order($coupon_id, $user_id, $order_id) {
    global $conn;
    
    // Record coupon usage
    $stmt = $conn->prepare('INSERT INTO coupon_usage (coupon_id, user_id, order_id) VALUES (?, ?, ?)');
    $stmt->bind_param('iii', $coupon_id, $user_id, $order_id);
    $stmt->execute();
    
    // Update coupon usage count
    $stmt = $conn->prepare('UPDATE coupons SET used_count = used_count + 1 WHERE id = ?');
    $stmt->bind_param('i', $coupon_id);
    $stmt->execute();
}
?> 
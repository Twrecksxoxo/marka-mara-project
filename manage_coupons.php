<?php
require_once '../includes/functions.php';

// Check if user is admin
if (!is_logged_in() || !is_admin()) {
    header('Location: ../login.php');
    exit;
}

// Handle coupon creation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_coupon'])) {
    $code = strtoupper(trim($_POST['code']));
    $discount_type = $_POST['discount_type'];
    $discount_value = floatval($_POST['discount_value']);
    $min_order_amount = floatval($_POST['min_order_amount']);
    $max_uses = !empty($_POST['max_uses']) ? intval($_POST['max_uses']) : null;
    $valid_from = $_POST['valid_from'];
    $valid_until = $_POST['valid_until'];
    
    if (!empty($code) && $discount_value > 0) {
        $stmt = $conn->prepare('INSERT INTO coupons (code, discount_type, discount_value, min_order_amount, max_uses, valid_from, valid_until) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssddiss', $code, $discount_type, $discount_value, $min_order_amount, $max_uses, $valid_from, $valid_until);
        
        if ($stmt->execute()) {
            $success_message = "Coupon created successfully!";
        } else {
            $error_message = "Error creating coupon. Code might already exist.";
        }
    } else {
        $error_message = "Please fill all required fields.";
    }
}

// Handle coupon deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt = $conn->prepare('DELETE FROM coupons WHERE id = ?');
    $stmt->bind_param('i', $delete_id);
    $stmt->execute();
    $success_message = "Coupon deleted successfully!";
}

// Get all coupons
$coupons = $conn->query('SELECT * FROM coupons ORDER BY created_at DESC');

require_once '../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-lg border-0" style="border-radius: 22px;">
                <div class="card-header bg-light" style="border-radius: 22px 22px 0 0;">
                    <h3 class="mb-0" style="color:#e75480;font-weight:600;">Create New Coupon</h3>
                </div>
                <div class="card-body">
                    <?php if (isset($success_message)): ?>
                        <div class="alert alert-success"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    
                    <form method="post">
                        <div class="mb-3">
                            <label for="code" class="form-label">Coupon Code *</label>
                            <input type="text" name="code" id="code" class="form-control" required placeholder="e.g., SAVE20">
                        </div>
                        
                        <div class="mb-3">
                            <label for="discount_type" class="form-label">Discount Type *</label>
                            <select name="discount_type" id="discount_type" class="form-control" required>
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed Amount ($)</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="discount_value" class="form-label">Discount Value *</label>
                            <input type="number" name="discount_value" id="discount_value" class="form-control" step="0.01" min="0" required placeholder="e.g., 20">
                        </div>
                        
                        <div class="mb-3">
                            <label for="min_order_amount" class="form-label">Minimum Order Amount</label>
                            <input type="number" name="min_order_amount" id="min_order_amount" class="form-control" step="0.01" min="0" placeholder="e.g., 50">
                        </div>
                        
                        <div class="mb-3">
                            <label for="max_uses" class="form-label">Maximum Uses (Optional)</label>
                            <input type="number" name="max_uses" id="max_uses" class="form-control" min="1" placeholder="e.g., 100">
                        </div>
                        
                        <div class="mb-3">
                            <label for="valid_from" class="form-label">Valid From</label>
                            <input type="date" name="valid_from" id="valid_from" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="valid_until" class="form-label">Valid Until</label>
                            <input type="date" name="valid_until" id="valid_until" class="form-control" value="<?php echo date('Y-m-d', strtotime('+30 days')); ?>">
                        </div>
                        
                        <button type="submit" name="create_coupon" class="btn w-100" style="background:#e75480;color:#fff;font-weight:600;">Create Coupon</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card shadow-lg border-0" style="border-radius: 22px;">
                <div class="card-header bg-light" style="border-radius: 22px 22px 0 0;">
                    <h3 class="mb-0" style="color:#e75480;font-weight:600;">Manage Coupons</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Type</th>
                                    <th>Value</th>
                                    <th>Min Order</th>
                                    <th>Uses</th>
                                    <th>Valid Until</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($coupon = $coupons->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?php echo e($coupon['code']); ?></strong></td>
                                        <td>
                                            <?php if ($coupon['discount_type'] == 'percentage'): ?>
                                                <span class="badge bg-primary"><?php echo $coupon['discount_value']; ?>%</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">$<?php echo $coupon['discount_value']; ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($coupon['discount_type'] == 'percentage'): ?>
                                                <?php echo $coupon['discount_value']; ?>%
                                            <?php else: ?>
                                                $<?php echo $coupon['discount_value']; ?>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($coupon['min_order_amount'] > 0): ?>
                                                $<?php echo $coupon['min_order_amount']; ?>
                                            <?php else: ?>
                                                <span class="text-muted">No minimum</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo $coupon['used_count']; ?>
                                            <?php if ($coupon['max_uses']): ?>
                                                / <?php echo $coupon['max_uses']; ?>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($coupon['valid_until'])); ?></td>
                                        <td>
                                            <?php 
                                            $is_expired = strtotime($coupon['valid_until']) < time();
                                            $is_used_up = $coupon['max_uses'] && $coupon['used_count'] >= $coupon['max_uses'];
                                            ?>
                                            <?php if (!$coupon['is_active']): ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php elseif ($is_expired): ?>
                                                <span class="badge bg-danger">Expired</span>
                                            <?php elseif ($is_used_up): ?>
                                                <span class="badge bg-warning">Used Up</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="?delete=<?php echo $coupon['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this coupon?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?> 
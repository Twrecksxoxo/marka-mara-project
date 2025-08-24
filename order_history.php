<?php
require_once 'includes/functions.php';
if (!is_logged_in()) {
    redirect('login.php');
}
$user_id = $_SESSION['user_id'];
global $conn;
$orders = $conn->query('SELECT * FROM orders WHERE user_id = ' . intval($user_id) . ' ORDER BY created_at DESC');
require_once 'includes/header.php';
?>
<h2>Order History</h2>
<?php if ($orders->num_rows == 0): ?>
  <p>No orders found.</p>
<?php else: ?>
  <?php while ($order = $orders->fetch_assoc()): ?>
    <div class="card mb-3" style="background: #ffe3ef; border: 2px solid #e75480; border-radius: 18px; box-shadow: 0 4px 18px 0 rgba(231,84,128,0.08);">
      <div class="card-header" style="background: #e75480; color: #fff; font-weight: 600; border-radius: 16px 16px 0 0; font-size: 1.1rem;">
        <strong>Order #<?php echo $order['id']; ?></strong> - <?php echo $order['created_at']; ?> - Total: $<?php echo number_format($order['total'], 2); ?>
      </div>
      <div class="card-body" style="background: transparent;">
        <table class="table table-sm mb-0" style="background: transparent;">
          <thead>
            <tr style="color: #e75480; font-weight: 700;">
              <th>Product</th>
              <th>Quantity</th>
              <th>Price</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $stmt = $conn->prepare('SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?');
            $stmt->bind_param('i', $order['id']);
            $stmt->execute();
            $items = $stmt->get_result();
            while ($item = $items->fetch_assoc()):
            ?>
            <tr>
              <td style="vertical-align:middle;">
                  <img src="<?php echo e($item['image'] ?? '/370-project/assets/bg1.jpg'); ?>" alt="<?php echo e($item['name']); ?>" style="width:54px;height:54px;object-fit:cover;border-radius:8px;box-shadow:0 2px 8px 0 rgba(31,38,135,0.07);margin-right:12px;">
                  <span style="vertical-align:middle;font-weight:600;"><?php echo e($item['name']); ?></span>
              </td>
              <td style="vertical-align:middle;"><?php echo e($item['quantity']); ?></td>
              <td style="vertical-align:middle;">$<?php echo number_format($item['price'], 2); ?></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endwhile; ?>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?> 
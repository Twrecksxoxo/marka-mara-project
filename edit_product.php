<?php
require_once '../includes/functions.php';
if (!is_admin()) {
    redirect('../index.php');
}
if (!isset($_GET['id'])) {
    redirect('index.php');
}
$id = intval($_GET['id']);
global $conn;
$stmt = $conn->prepare('SELECT * FROM products WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
if (!$product) {
    redirect('index.php');
}
$error = '';
$success = '';
$categories = get_categories();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $image = trim($_POST['image']);
    $cat = intval($_POST['category_id']);
    if (!$name || !$price) {
        $error = 'Name and price are required.';
    } else {
        $stmt2 = $conn->prepare('UPDATE products SET name=?, description=?, price=?, image=?, category_id=? WHERE id=?');
        $stmt2->bind_param('ssdsii', $name, $desc, $price, $image, $cat, $id);
        $stmt2->execute();
        $success = 'Product updated!';
    }
}
require_once '../includes/header.php';
?>
<h2>Edit Product</h2>
<?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<form method="post" class="mb-3" style="max-width:500px;">
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control" value="<?php echo e($product['name']); ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control"><?php echo e($product['description']); ?></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Price</label>
    <input type="number" name="price" step="0.01" class="form-control" value="<?php echo $product['price']; ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Image URL</label>
    <input type="text" name="image" class="form-control" value="<?php echo e($product['image']); ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-control">
      <option value="">None</option>
      <?php foreach ($categories as $cat): ?>
        <option value="<?php echo $cat['id']; ?>"<?php if ($product['category_id'] == $cat['id']) echo ' selected'; ?>><?php echo e($cat['name']); ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button type="submit" class="btn btn-primary">Update Product</button>
  <a href="index.php" class="btn btn-link">Back</a>
</form>
<?php require_once '../includes/footer.php'; ?> 
<?php
require_once '../includes/functions.php';
if (!is_admin()) {
    redirect('../index.php');
}
$error = '';
$success = '';
$categories = get_categories();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $conn;
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $image = trim($_POST['image']);
    $cat = intval($_POST['category_id']);
    if (!$name || !$price) {
        $error = 'Name and price are required.';
    } else {
        $stmt = $conn->prepare('INSERT INTO products (name, description, price, image, category_id) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('ssdsi', $name, $desc, $price, $image, $cat);
        $stmt->execute();
        $success = 'Product added!';
    }
}
require_once '../includes/header.php';
?>
<h2>Add Product</h2>
<?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<form method="post" class="mb-3" style="max-width:500px;">
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control"></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Price</label>
    <input type="number" name="price" step="0.01" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Image URL</label>
    <input type="text" name="image" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-control">
      <option value="">None</option>
      <?php foreach ($categories as $cat): ?>
        <option value="<?php echo $cat['id']; ?>"><?php echo e($cat['name']); ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button type="submit" class="btn btn-success">Add Product</button>
  <a href="index.php" class="btn btn-link">Back</a>
</form>
<?php require_once '../includes/footer.php'; ?> 
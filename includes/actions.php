<!DOCTYPE html>
<html lang="en">
<?php include(__DIR__ . '/../head.php'); ?>
<body>
<?php include(__DIR__ . '/../header.php'); ?>
<div id="layoutSidenav">
<?php include(__DIR__ . '/../header2.php'); ?>
<div id="layoutSidenav_content">
<main>

<?php
include 'config.php';

$id = intval($_GET['id'] ?? 0);
$product = null;

if ($id > 0) {
    $result = $conn->query("SELECT * FROM products WHERE id=$id");
    $product = $result->fetch_assoc();
}

if (isset($_POST['update'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $price = $conn->real_escape_string($_POST['price']);
    $description = $conn->real_escape_string($_POST['description']);

    $sql = "UPDATE products SET name='$name', price='$price', description='$description' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-info'>✏️ Product updated successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>❌ Update Error: " . $conn->error . "</div>";
    }
}
?>

<div class="card mb-4">
  <div class="card-header">✏️ Edit Product</div>
  <div class="card-body">
    <?php if ($product): ?>
    <form method="POST">
      <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Price</label>
        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"><?= htmlspecialchars($product['description']) ?></textarea>
      </div>
      <button type="submit" name="update" class="btn btn-info">Update Product</button>
      <a href="list_products.php" class="btn btn-secondary">Cancel</a>
    </form>
    <?php else: ?>
      <div class="alert alert-danger">⚠️ Product not found.</div>
    <?php endif; ?>
  </div>
</div>

</main>
</div>
</div>
</body>
</html>

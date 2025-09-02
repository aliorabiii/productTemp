<!DOCTYPE html>
<html lang="en">

<?php include("forms/add_product.php") ?>
<div class="card mb-4">
  <div class="card-header">➕ Add New Product</div>
  <div class="card-body">
    <form method="POST">
      <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Price</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
      </div>
      <button type="submit" name="save" class="btn btn-success">Add Product</button>
    </form>
  </div>
</div>

</main>
</div>
</div>
</body>
</html>

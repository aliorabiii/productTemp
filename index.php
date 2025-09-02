<!DOCTYPE html>
<html lang="en">
<?php include('head.php'); ?>
<body>
<?php include('header.php'); ?>

<div id="layoutSidenav">
<?php include('header2.php'); ?>
<div id="layoutSidenav_content">
               
                <main>
                    <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Dashboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body">Primary Card</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="#">View Details</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-body">Warning Card</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="#">View Details</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body">Success Card</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="#">View Details</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-body">Danger Card</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="#">View Details</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                       
                        <?php
include 'includes/config.php';

// --- Delete Product ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM products WHERE id=$id") === TRUE) {
        echo "<div class='alert alert-warning'>🗑️ Product deleted successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>❌ Delete Error: " . $conn->error . "</div>";
    }
}
?>

<div class="card">
  <div class="card-header">📋 Products List</div>
  <div class="card-body">
    <a href="add_product.php" class="btn btn-success mb-3">➕ Add Product</a>
    <table class="table table-bordered table-striped">
      <tr>
        <th>ID</th><th>Name</th><th>Price</th><th>Description</th><th>Created</th><th>Actions</th>
      </tr>
      <?php
      $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              $desc = htmlspecialchars($row['description'], ENT_QUOTES);
              $name = htmlspecialchars($row['name'], ENT_QUOTES);
              echo "<tr>
                <td>{$row['id']}</td>
                <td>{$name}</td>
                <td>{$row['price']}</td>
                <td>{$desc}</td>
                <td>{$row['created_at']}</td>
                <td>
                  <a href='includes/actions.php?id={$row['id']}' class='btn btn-primary btn-sm'>Edit</a>
                  <a href='?delete={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure?')\">Delete</a>
                </td>
              </tr>";
          }
      } else {
          echo "<tr><td colspan='6' class='text-center'>No products found</td></tr>";
      }
      ?>
    </table>
  </div>
</div>
                </main>
            </div>
</div>

     
</body>
</html>
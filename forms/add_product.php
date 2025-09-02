<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php include('head.php'); ?>
<body>
<?php include('header.php'); ?>
<div id="layoutSidenav">
<?php include('header2.php'); ?>
<div id="layoutSidenav_content">
<main>

<?php
include 'includes/config.php';

if (isset($_POST['save'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $price = $conn->real_escape_string($_POST['price']);
    $description = $conn->real_escape_string($_POST['description']);

    $sql = "INSERT INTO products (name, price, description) VALUES ('$name', '$price', '$description')";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>✅ Product added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>❌ Insert Error: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
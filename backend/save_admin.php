<?php
require_once "connection.php";

$name = $_POST['name'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];

mysqli_query($conn, "INSERT INTO users (name, username, password, role)
                     VALUES ('$name', '$username', '$password', '$role')");

$user_id = mysqli_insert_id($conn);

// Save category access
if (!empty($_POST['categories'])) {
    foreach ($_POST['categories'] as $cat_id) {
        mysqli_query($conn, "INSERT INTO user_category_access (user_id, category_id)
                             VALUES ($user_id, $cat_id)");
    }
}

// Save product access
if (!empty($_POST['products'])) {
    foreach ($_POST['products'] as $product_id) {
        mysqli_query($conn, "INSERT INTO user_product_access (user_id, product_id)
                             VALUES ($user_id, $product_id)");
    }
}

header("Location: users.php");
exit;

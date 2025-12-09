<?php
require_once "connection.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'super') {
    die("Access Denied");
}

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$admin_id = $_GET['id'];

// Fetch admin data
$user = mysqli_query($conn, "SELECT * FROM users WHERE id = $admin_id AND role='admin'");
$admin = mysqli_fetch_assoc($user);

if (!$admin) {
    die("Admin Not Found");
}

// Fetch all categories
$categories = mysqli_query($conn, "SELECT * FROM categories");

// Fetch all products grouped by category
$products = mysqli_query($conn, "
    SELECT p.*, c.name AS category_name 
    FROM products p 
    JOIN categories c ON p.category_id = c.id
");

// Fetch existing access
$cat_access = mysqli_query($conn, "SELECT category_id FROM user_category_access WHERE user_id = $admin_id");
$product_access = mysqli_query($conn, "SELECT product_id FROM user_product_access WHERE user_id = $admin_id");

$allowed_cats = [];
$allowed_products = [];

while ($c = mysqli_fetch_assoc($cat_access)) {
    $allowed_cats[] = $c['category_id'];
}

while ($p = mysqli_fetch_assoc($product_access)) {
    $allowed_products[] = $p['product_id'];
}

$message = "";

// Form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $selected_categories = $_POST['categories'] ?? [];
    $selected_products = $_POST['products'] ?? [];

    // Update username
    mysqli_query($conn, "UPDATE users SET username='$username' WHERE id=$admin_id");

    // Update password only if provided
    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password='$hashed' WHERE id=$admin_id");
    }

    // Reset access
    mysqli_query($conn, "DELETE FROM user_category_access WHERE user_id=$admin_id");
    mysqli_query($conn, "DELETE FROM user_product_access WHERE user_id=$admin_id");

    // Insert new category access
    foreach ($selected_categories as $cat_id) {
        mysqli_query($conn, "INSERT INTO user_category_access (user_id, category_id) VALUES ($admin_id, $cat_id)");
    }

    // Insert new product access
    foreach ($selected_products as $pid) {
        mysqli_query($conn, "INSERT INTO user_product_access (user_id, product_id) VALUES ($admin_id, $pid)");
    }

    $message = "Admin updated successfully!";
    header("Location: users.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Admin</title>
</head>
<body>

<h2>Edit Admin: <?= $admin['username'] ?></h2>

<p style="color:green;"><?= $message ?></p>

<form method="POST">

    <label>Username:</label><br>
    <input type="text" name="username" value="<?= $admin['username'] ?>" required><br><br>

    <label>New Password (leave blank to keep same):</label><br>
    <input type="password" name="password"><br><br>

    <h3>Assign Categories</h3>
    <?php while ($c = mysqli_fetch_assoc($categories)) : ?>
        <label>
            <input type="checkbox" name="categories[]" value="<?= $c['id'] ?>"
                <?= in_array($c['id'], $allowed_cats) ? 'checked' : '' ?>>
            <?= $c['name'] ?>
        </label>
        <br>
    <?php endwhile; ?>

    <h3>Assign Products</h3>
    <?php mysqli_data_seek($products, 0); ?>
    <?php while ($p = mysqli_fetch_assoc($products)) : ?>
        <label>
            <input type="checkbox" name="products[]" value="<?= $p['id'] ?>"
                <?= in_array($p['id'], $allowed_products) ? 'checked' : '' ?>>
            <?= $p['category_name'] ?> → <?= $p['name'] ?>
        </label>
        <br>
    <?php endwhile; ?>

    <br>
    <button type="submit">Update Admin</button>
    

</form>

</body>
</html>

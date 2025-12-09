<?php
require_once "connection.php";
// session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'];

// -------------------------------------------------------------------
// PRODUCT ADD LOGIC
// -------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name       = mysqli_real_escape_string($conn, $_POST['name']);
    $category   = mysqli_real_escape_string($conn, $_POST['category']);
    $sku        = mysqli_real_escape_string($conn, $_POST['sku']);
    $desc       = mysqli_real_escape_string($conn, $_POST['description']);
    $price      = mysqli_real_escape_string($conn, $_POST['price']);
    $imageName  = "";

    // IMAGE UPLOAD
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageName);
    }
    if ($role === 'admin') {
    $check = mysqli_query($conn, "
        SELECT * FROM user_category_access 
        WHERE user_id = $user_id AND category_id = $category
    ");

    if (mysqli_num_rows($check) === 0) {
        die("Access Denied: You cannot add products in this category.");
    }
}


    // INSERT PRODUCT
    $query = "
        INSERT INTO products (name, category_id, image, sku, description, price)
        VALUES ('$name', '$category', '$imageName', '$sku', '$desc', '$price')
    ";

    mysqli_query($conn, $query);

    // Get inserted product ID
    $newProductId = mysqli_insert_id($conn);

    // -------------------------------------------------------------------
    // IF ROLE = ADMIN → Assign this new product to the admin user
    // -------------------------------------------------------------------
    if ($role === 'admin') {
        mysqli_query($conn, "
            INSERT INTO user_product_access (user_id, product_id)
            VALUES ($user_id, $newProductId)
        ");
    }

    header("Location: products.php");
    exit;
}

// fetch categories
if ($role === 'super') {
    // Super user sees all categories
    $categories = mysqli_query($conn, "SELECT * FROM categories");
} else {
    // Admin sees only assigned categories
    $categories = mysqli_query($conn, "
        SELECT c.*
        FROM categories c
        INNER JOIN user_category_access uca 
            ON c.id = uca.category_id
        WHERE uca.user_id = $user_id
    ");
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Product</title></head>

<body>

<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Product Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Select Category</label><br>
    <select name="category" required>
        <option value="">Select Category</option>
        <?php while($c = mysqli_fetch_assoc($categories)): ?>
            <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Image Upload</label><br>
    <input type="file" name="image"><br><br>

    <label>SKU</label><br>
    <input type="text" name="sku"><br><br>

    <label>Description</label><br>
    <textarea name="description"></textarea><br><br>

    <label>Price</label><br>
    <input type="number" name="price" step="0.01"><br><br>

    <button type="submit">Save Product</button>

</form>

</body>
</html>

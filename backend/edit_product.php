<?php
require_once "connection.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

if ($role === 'admin') {
    $check = mysqli_query($conn, "
        SELECT * FROM user_product_access
        WHERE user_id = $user_id AND product_id = $product_id
    ");

    if (mysqli_num_rows($check) == 0) {
        die("You do not have permission to edit this product.");
    }
}

$product = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM products WHERE id=$id")
);

// fetch categories
$categories = mysqli_query($conn, "SELECT * FROM categories");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $category = $_POST['category'];
    $sku = $_POST['sku'];
    $desc = $_POST['description'];
    $price = $_POST['price'];

    $imageName = $product['image'];

    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageName);
    }

    $query = "UPDATE products 
              SET name='$name',
                  category_id='$category',
                  image='$imageName',
                  sku='$sku',
                  description='$desc',
                  price='$price'
              WHERE id=$id";

    mysqli_query($conn, $query);

    header("Location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Product</title></head>

<body>

<h2>Edit Product</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Product Name</label><br>
    <input type="text" name="name" value="<?= $product['name'] ?>" required><br><br>

    <label>Select Category</label><br>
    <select name="category" required>
        <?php while($c = mysqli_fetch_assoc($categories)): ?>
            <option value="<?= $c['id'] ?>" 
                    <?= $c['id'] == $product['category_id'] ? 'selected' : '' ?>>
                <?= $c['name'] ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Current Image</label><br>
    <?php if($product['image']): ?>
        <img src="uploads/<?= $product['image'] ?>" width="80"><br>
    <?php endif; ?><br>

    <label>Upload New Image</label><br>
    <input type="file" name="image"><br><br>

    <label>SKU</label><br>
    <input type="text" name="sku" value="<?= $product['sku'] ?>"><br><br>

    <label>Description</label><br>
    <textarea name="description"><?= $product['description'] ?></textarea><br><br>

    <label>Price</label><br>
    <input type="number" name="price" step="0.01" value="<?= $product['price'] ?>"><br><br>

    <button type="submit">Update Product</button>

</form>

</body>
</html>

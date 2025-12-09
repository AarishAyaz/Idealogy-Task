<?php
require_once "connection.php";
// session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

/* ------------------------------------------
   FETCH PRODUCTS BASED ON ROLE
------------------------------------------- */

if ($role === 'super') {

    $products = mysqli_query($conn, "
        SELECT p.*, c.name AS category_name
        FROM products p
        INNER JOIN categories c ON p.category_id = c.id
    ");

} elseif ($role === 'admin') {

    // Admin sees only assigned products
    $products = mysqli_query($conn, "
        SELECT p.*, c.name AS category_name
        FROM products p
        INNER JOIN user_product_access upa ON p.id = upa.product_id
        INNER JOIN categories c ON p.category_id = c.id
        WHERE upa.user_id = $user_id
    ");
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>

<body>

<h2>Products List</h2>

<!-- ADMIN & SUPER can add products -->
<a href="add_product.php">+ Add Product</a>

<table border="1" cellpadding="8" cellspacing="0">
<tr>
    <th>ID</th>
    <th>Product Name</th>
    <th>Category</th>
    <th>Image</th>
    <th>SKU</th>
    <th>description</th>
    <th>Price</th>
    <th>Action</th>
</tr>

<?php while($p = mysqli_fetch_assoc($products)): ?>
<tr>
    <td><?= $p['id'] ?></td>
    <td><?= $p['name'] ?></td>
    <td><?= $p['category_name'] ?></td>
    <td>
        <?php if($p['image']): ?>
            <img src="uploads/<?= $p['image'] ?>" width="60">
        <?php else: ?>
            No Image
        <?php endif; ?>
    </td>
    <td><?= $p['sku'] ?></td>
    <td><?= $p['description'] ?></td>
    <td><?= $p['price'] ?></td>

    <td>
        <!-- SUPER can edit all / ADMIN can edit only assigned -->
        <a href="edit_product.php?id=<?= $p['id'] ?>">Edit</a>
    </td>

</tr>
<?php endwhile; ?>

</table>

</body>
</html>

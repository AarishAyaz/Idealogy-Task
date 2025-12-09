<?php
require_once "connection.php";

// Fetch categories with products
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Admin</title>
</head>
<body>

<h2>Create Admin User</h2>

<form method="POST" action="save_admin.php">

    <label>Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Username</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <input type="hidden" name="role" value="admin">

    <h3>Assign Access</h3>

    <?php while ($cat = mysqli_fetch_assoc($categories)): ?>

        <label>
            <input type="checkbox" name="categories[]" value="<?= $cat['id'] ?>">
            <strong><?= $cat['name'] ?></strong>
        </label>

        <?php
        $cat_id = $cat['id'];
        $products = mysqli_query($conn, "SELECT * FROM products WHERE category_id = $cat_id");
        ?>

        <ul style="margin-left:20px;">
        <?php while ($p = mysqli_fetch_assoc($products)): ?>
            <li>
                <label>
                    <input type="checkbox" name="products[]" value="<?= $p['id'] ?>">
                    <?= $p['name'] ?>
                </label>
            </li>
        <?php endwhile; ?>
        </ul>

    <?php endwhile; ?>

    <br>
    <button type="submit">Create Admin</button>

</form>

</body>
</html>

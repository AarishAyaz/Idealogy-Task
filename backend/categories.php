<?php
require_once "connection.php";
// session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'];

// Fetch categories based on role
if ($role === 'super') {
    $categories = mysqli_query($conn, "SELECT * FROM categories");
} else {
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
<head>
    <title>Categories</title>
</head>
<body>

<h2>Categories List</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <?php if($role === 'super'): ?>
            <th>Action</th>
        <?php endif; ?>
    </tr>

    <?php while ($c = mysqli_fetch_assoc($categories)): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= $c['name'] ?></td>

            <?php if($role === 'super'): ?>
                <td>
                    <a href="edit_category.php?id=<?= $c['id'] ?>">Edit</a>
                </td>
            <?php endif; ?>
        </tr>
    <?php endwhile; ?>
</table>

<?php if ($role === 'super'): ?>
    <br>
    <a href="add_category.php">Add Category</a>
<?php endif; ?>

</body>
</html>

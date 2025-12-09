<?php
require_once "connection.php";
// session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'super') {
    die("Access Denied");
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
</head>
<body>

<h2>Users</h2>

<a href="add_admin.php">+ Add New Admin</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Role</th>
        <th>Action</th>
    </tr>

    <?php while ($u = mysqli_fetch_assoc($users)) : ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= $u['username'] ?></td>
            <td><?= $u['role'] ?></td>
            <td>
                <?php if ($u['role'] === 'admin') : ?>
                    <a href="edit_admin.php?id=<?= $u['id'] ?>">Edit</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>

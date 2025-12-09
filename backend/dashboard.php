<?php
require_once("connection.php");
$section = $_GET['section'] ?? '';

if(!isset($_SESSION['username'])){
    header(("Location:login.php"));
    exit;
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'] ?? 0;

if ($section === 'users' && $role === 'super') {
    header("Location: users.php");
    exit;
    // $users = mysqli_query($conn, "SELECT * FROM users");

    // echo "<h3>Users List</h3>";
    // echo "<table border='1' cellpadding='5'>";
    // echo "<tr><th>ID</th><th>Name</th><th>Username</th><th>Role</th></tr>";

    // while ($u = mysqli_fetch_assoc($users)) {
    //     echo "<tr>";
    //     echo "<td>".$u['id']."</td>";
    //     echo "<td>".$u['name']."</td>";
    //     echo "<td>".$u['username']."</td>";
    //     echo "<td>".$u['role']."</td>";
    //     echo "</tr>";
    // }
    // echo "</table>";
}
if ($section === 'categories') {
    header("Location: categories.php");
    exit;
}
// if ($section === 'categories') {

//     if ($role === 'super') {
//         $categories = mysqli_query($conn, "SELECT * FROM categories");
//     } elseif($role === "admin") {
//         $categories = mysqli_query($conn, "
//             SELECT c.*
//             FROM categories c
//             INNER JOIN user_category_access uca ON c.id = uca.category_id
//             WHERE uca.user_id = $user_id
//         ");
//     }

//     echo "<h3>Categories List</h3>";
//     echo "<table border='1' cellpadding='5'>";
//     echo "<tr><th>ID</th><th>Name</th></tr>";

//     while ($c = mysqli_fetch_assoc($categories)) {
//         echo "<tr>";
//         echo "<td>".$c['id']."</td>";
//         echo "<td>".$c['name']."</td>";
//         echo "</tr>";
//     }
//     echo "</table>";
// }
if ($section === 'products') {

    // Redirect to products.php instead of showing products inside dashboard
    header("Location: products.php");
    exit;
}

// if ($section === 'products') {

//     if ($role === 'super' ) {
//         $products = mysqli_query($conn, "SELECT p.*, c.name AS category_name 
//                                          FROM products p
//                                          JOIN categories c ON p.category_id = c.id");
//     } elseif($role === 'admin'){
//         $products = mysqli_query($conn, "
//             SELECT p.*, c.name AS category_name
//             FROM products p
//             INNER JOIN user_product_access upa ON p.id = upa.product_id
//             INNER JOIN categories c ON p.category_id = c.id
//             WHERE upa.user_id = $user_id
//         ");
//     }

//     echo "<h3>Products List</h3>";
//     echo "<table border='1' cellpadding='5'>";
//     echo "<tr><th>ID</th><th>Product Name</th><th>Category</th></tr>";

//     while ($p = mysqli_fetch_assoc($products)) {
//         echo "<tr>";
//         echo "<td>".$p['id']."</td>";
//         echo "<td>".$p['name']."</td>";
//         echo "<td>".$p['category_name']."</td>";
//         echo "</tr>";
//     }
//     echo "</table>";
// }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h2>Welcome, <?php echo$_SESSION['username']?></h2>
    <h3>Available Sections:</h3>
    <ul>
        <?php 
     if ($role === 'super') : ?>
        <li><a href="dashboard.php?section=users">Users</a></li>
    <?php endif; ?>
    <li><a href="dashboard.php?section=categories">Categories</a></li>
    <li><a href="dashboard.php?section=products">Products</a></li>
    </ul>

    <br>

    <a href="logout.php">Logout</a>
</body>
</html>
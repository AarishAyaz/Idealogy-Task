<?php
require_once "connection.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    // $description = trim($_POST['description']);

    $query = mysqli_query($conn, "
        INSERT INTO categories (name) 
        VALUES ('$name')
    ");

    if ($query) {
        $message = "Category added successfully!";
    } else {
        $message = "Error adding category!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Category</title>
</head>
<body>

<h2>Add Category</h2>

<?php if ($message) : ?>
    <p style="color:green;"><?= $message ?></p>
<?php endif; ?>

<form method="POST">
    <label>Category Name</label><br>
    <input type="text" name="name" required><br><br>

    <!-- <label>Description</label><br>
    <textarea name="description" rows="3" required></textarea><br><br> -->

    <button type="submit">Save</button>
</form>

</body>
</html>

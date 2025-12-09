<?php
require_once "connection.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$id = $_GET['id'];
$message = "";

// Fetch existing category
$category = mysqli_query($conn, "SELECT * FROM categories WHERE id = $id");
$data = mysqli_fetch_assoc($category);

if (!$data) {
    die("Category not found");
}

// Update category
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    // $description = trim($_POST['description']);

    $query = mysqli_query($conn, "
        UPDATE categories 
        SET name='$name'
        WHERE id=$id
    ");

    if ($query) {
        $message = "Category updated successfully!";
        // Refresh values
        $category = mysqli_query($conn, "SELECT * FROM categories WHERE id = $id");
        $data = mysqli_fetch_assoc($category);
    } else {
        $message = "Error updating category!";
    }
    header("Location: categories.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>
</head>
<body>

<h2>Edit Category</h2>

<?php if ($message) : ?>
    <p style="color:green;"><?= $message ?></p>
<?php endif; ?>

<form method="POST">
    <label>Category Name</label><br>
    <input type="text" name="name" value="<?= $data['name'] ?>" required><br><br>

    <!-- <label>Description</label><br>
    <textarea name="description" rows="3" required><?= $data['description'] ?></textarea><br><br> -->

    <button type="submit">Save</button>
</form>

</body>
</html>

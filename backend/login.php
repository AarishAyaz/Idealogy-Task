<?php 
require_once "connection.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Fixed credentials (super/admin)
    $fixed_users = [
        "super" => ["password" => "super", "role" => "super"],
        "admin" => ["password" => "admin", "role" => "admin"],
    ];

    // First, check if it's a fixed user
    if (isset($fixed_users[$username]) && $fixed_users[$username]["password"] === $password) {
        
        // Get user_id from DB if exists
        $result = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
        if ($row = mysqli_fetch_assoc($result)) {
            $_SESSION['user_id'] = $row['id'];
        } else {
            // If not exists, insert the fixed user in DB
            $role = $fixed_users[$username]["role"];
            $pass_hashed = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username', '$pass_hashed', '$role')");
            $_SESSION['user_id'] = mysqli_insert_id($conn);
        }

        $_SESSION['username'] = $username;
        $_SESSION['role'] = $fixed_users[$username]["role"];

        header("Location: dashboard.php");
        exit;

    } else {
        // Check in database for other admin users
        $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' LIMIT 1");

        if ($query && mysqli_num_rows($query) > 0) {
            $user = mysqli_fetch_assoc($query);

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "Invalid username or password!";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<?php if ($error) : ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Username</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

</body>
</html>

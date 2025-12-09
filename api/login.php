<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
header("Content-Type: application/json");
require_once("connection.php");
session_start();

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['username'], $data['password'])) {
    http_response_code(400);
    echo json_encode(["success"=>false,"message"=>"Missing username or password"]);
    exit;
}

$username = $conn->real_escape_string($data['username']);
$password = $data['password'];

$result = $conn->query("SELECT * FROM users WHERE username='$username'");
$user = $result ? $result->fetch_assoc() : null;

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    echo json_encode(["success"=>true,"user_id"=>$user['id'],"role"=>$user['role']]);
    // header("Location: dashboard.html");
} else {
    echo json_encode(["success"=>false,"message"=>"Invalid username or password"]);
}

<?php
header("Content-Type: application/json");
error_reporting(0); // disable PHP warnings from breaking JSON
require_once "connection.php";

// Get HTTP method
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

switch($method) {

    // --------------------------------------
    case 'GET':  // Fetch users
        if ($id) {
            $result = $conn->query("SELECT id, name, username, email, role FROM users WHERE id=$id");
            
            $user = $result->fetch_assoc();
            if ($user) echo json_encode($user);
            else {
                http_response_code(404);
                echo json_encode(["error" => "User not found"]);
            }
        } else {
            $result = $conn->query("SELECT id, name, username, email, role FROM users");
            $users = [];
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
            echo json_encode($users);
        }
        break;

    // --------------------------------------
    case 'POST': // Create user (Signup)
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid JSON input"]);
    exit;
}

        if (!isset($data['name'], $data['username'], $data['password'], $data['email'])) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Missing required fields"]);
            exit;
        }

        $name     = $conn->real_escape_string($data['name']);
        $username = $conn->real_escape_string($data['username']);
        $email    = $conn->real_escape_string($data['email']);
        $password = password_hash($data['password'], PASSWORD_DEFAULT);

        // default role for signup
        $role = "admin";

        $sql = "INSERT INTO users (name, username, password, email, role)
                VALUES ('$name', '$username', '$password', '$email', '$role')";

        if ($conn->query($sql)) {
            echo json_encode(["success" => true, "message" => "Signup successful!", "id" => $conn->insert_id]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Database insert failed"]);
        }
        break;

    // --------------------------------------
    case 'PUT': // Update user
        if (!$id) { http_response_code(400); echo json_encode(["error"=>"ID required"]); exit; }

        $data = json_decode(file_get_contents("php://input"), true);
        $updates = [];

        if(isset($data['name']))     $updates[] = "name='".$conn->real_escape_string($data['name'])."'";
        if(isset($data['username'])) $updates[] = "username='".$conn->real_escape_string($data['username'])."'";
        if(isset($data['password'])) $updates[] = "password='".password_hash($data['password'], PASSWORD_DEFAULT)."'";
        if(isset($data['email']))    $updates[] = "email='".$conn->real_escape_string($data['email'])."'";
        if(isset($data['role']))     $updates[] = "role='".$conn->real_escape_string($data['role'])."'";

        if(empty($updates)){ 
            http_response_code(400); 
            echo json_encode(["error"=>"Nothing to update"]); 
            exit; 
        }

        $sql = "UPDATE users SET ".implode(",", $updates)." WHERE id=$id";
        if ($conn->query($sql)) echo json_encode(["success"=>true]);
        else { http_response_code(500); echo json_encode(["error"=>"Update failed"]); }
        break;

    // --------------------------------------
    case 'DELETE':
        if (!$id) { http_response_code(400); echo json_encode(["error"=>"ID required"]); exit; }

        $sql = "DELETE FROM users WHERE id=$id";
        if ($conn->query($sql)) echo json_encode(["success"=>true]);
        else { http_response_code(500); echo json_encode(["error"=>"Delete failed"]); }
        break;

    // --------------------------------------
    default:
        http_response_code(405);
        echo json_encode(["error"=>"Method not allowed"]);
        break;
}
?>

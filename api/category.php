<?php
require_once "connection.php";

// Get HTTP method
$method = $_SERVER['REQUEST_METHOD'];

// Optional: get id from query string (e.g., category.php?id=1)
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

switch($method) {

    // -----------------------------
    case 'GET':  // Fetch categories
        if ($id) {
            $sql = "SELECT * FROM categories WHERE id=$id";
            $result = $conn->query($sql);
            $category = $result->fetch_assoc();
            if ($category) {
                echo json_encode($category);
            } else {
                http_response_code(404);
                echo json_encode(["error" => "Category not found"]);
            }
        } else {
            $sql = "SELECT * FROM categories";
            $result = $conn->query($sql);
            $categories = [];
            while($row = $result->fetch_assoc()) {
                $categories[] = $row;
            }
            echo json_encode($categories);
        }
        break;

    // -----------------------------
    case 'POST': // Create new category
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['name'])) {
            http_response_code(400);
            echo json_encode(["error" => "Category name is required"]);
            exit;
        }

        $name = $conn->real_escape_string($data['name']);
        $description = isset($data['description']) ? $conn->real_escape_string($data['description']) : '';

        $sql = "INSERT INTO categories (name, description) VALUES ('$name', '$description')";
        if ($conn->query($sql)) {
            echo json_encode(["success" => true, "id" => $conn->insert_id]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Database insert failed"]);
        }
        break;

    // -----------------------------
    case 'PUT':  // Update category
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "Category ID is required"]);
            exit;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        $updates = [];
        if (isset($data['name'])) $updates[] = "name='" . $conn->real_escape_string($data['name']) . "'";
        if (isset($data['description'])) $updates[] = "description='" . $conn->real_escape_string($data['description']) . "'";

        if (empty($updates)) {
            http_response_code(400);
            echo json_encode(["error" => "Nothing to update"]);
            exit;
        }

        $sql = "UPDATE categories SET " . implode(',', $updates) . " WHERE id=$id";
        if ($conn->query($sql)) {
            echo json_encode(["success" => true]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Database update failed"]);
        }
        break;

    // -----------------------------
    case 'DELETE': // Delete category
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "Category ID is required"]);
            exit;
        }

        $sql = "DELETE FROM categories WHERE id=$id";
        if ($conn->query($sql)) {
            echo json_encode(["success" => true]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Database delete failed"]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
        break;
}
?>

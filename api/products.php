<?php
require_once "connection.php";

// Get HTTP method
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

switch($method) {

    // -----------------------------
    case 'GET':  // Fetch products
        if ($id) {
            $sql = "SELECT p.*, c.name AS category_name FROM products p 
                    JOIN categories c ON p.category_id=c.id WHERE p.id=$id";
            $result = $conn->query($sql);
            $product = $result->fetch_assoc();
            if ($product) echo json_encode($product);
            else { http_response_code(404); echo json_encode(["error"=>"Product not found"]); }
        } else {
            $sql = "SELECT p.*, c.name AS category_name FROM products p 
                    JOIN categories c ON p.category_id=c.id";
            $result = $conn->query($sql);
            $products = [];
            while($row = $result->fetch_assoc()) {
                // Include full image URL
                $row['image_url'] = isset($row['image']) ? "http://localhost/IdealogyTask/backend/uploads/".$row['image'] : null;
                $products[] = $row;
            }
            echo json_encode($products);
        }
        break;

    // -----------------------------
    case 'POST': // Create product
        $data = json_decode(file_get_contents("php://input"), true);
        if(!isset($data['name'], $data['category_id'])) {
            http_response_code(400); echo json_encode(["error"=>"Missing required fields"]); exit;
        }

        $name = $conn->real_escape_string($data['name']);
        $category_id = intval($data['category_id']);
        $sku = isset($data['sku']) ? $conn->real_escape_string($data['sku']) : '';
        $description = isset($data['description']) ? $conn->real_escape_string($data['description']) : '';
        $price = isset($data['price']) ? floatval($data['price']) : 0;
        $image = isset($data['image']) ? $conn->real_escape_string($data['image']) : '';

        $sql = "INSERT INTO products (name, category_id, sku, description, price, image) 
                VALUES ('$name','$category_id','$sku','$description','$price','$image')";

        if($conn->query($sql)){
            echo json_encode(["success"=>true, "id"=>$conn->insert_id]);
        } else {
            http_response_code(500);
            echo json_encode(["error"=>"Insert failed"]);
        }
        break;

    // -----------------------------
    case 'PUT': // Update product
        if (!$id){ http_response_code(400); echo json_encode(["error"=>"ID required"]); exit; }
        $data = json_decode(file_get_contents("php://input"), true);
        $updates = [];
        if(isset($data['name'])) $updates[] = "name='".$conn->real_escape_string($data['name'])."'";
        if(isset($data['category_id'])) $updates[] = "category_id=".intval($data['category_id']);
        if(isset($data['sku'])) $updates[] = "sku='".$conn->real_escape_string($data['sku'])."'";
        if(isset($data['description'])) $updates[] = "description='".$conn->real_escape_string($data['description'])."'";
        if(isset($data['price'])) $updates[] = "price=".floatval($data['price']);
        if(isset($data['image'])) $updates[] = "image='".$conn->real_escape_string($data['image'])."'";

        if(empty($updates)){ http_response_code(400); echo json_encode(["error"=>"Nothing to update"]); exit; }

        $sql = "UPDATE products SET ".implode(",", $updates)." WHERE id=$id";
        if($conn->query($sql)) echo json_encode(["success"=>true]);
        else { http_response_code(500); echo json_encode(["error"=>"Update failed"]); }
        break;

    // -----------------------------
    case 'DELETE':
        if (!$id){ http_response_code(400); echo json_encode(["error"=>"ID required"]); exit; }
        $sql = "DELETE FROM products WHERE id=$id";
        if($conn->query($sql)) echo json_encode(["success"=>true]);
        else { http_response_code(500); echo json_encode(["error"=>"Delete failed"]); }
        break;

    default:
        http_response_code(405);
        echo json_encode(["error"=>"Method not allowed"]);
        break;
}
?>

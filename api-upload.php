<?php
// Create uploads directory if it doesn't exist
$upload_dir = 'uploads/products/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

require_once 'config.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        createProduct();
        break;
    case 'read':
        readProducts();
        break;
    case 'update':
        updateProduct();
        break;
    case 'delete':
        deleteProduct();
        break;
    case 'restore':
        restoreProduct();
        break;
    case 'get_archived':
        getArchivedProducts();
        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
}

function handleImageUpload() {
    global $upload_dir;
    
    if (!isset($_FILES['picture']) || $_FILES['picture']['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    $file = $_FILES['picture'];
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    
    if (!in_array($file['type'], $allowed_types)) {
        return null;
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('product_') . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return $filepath;
    }
    
    return null;
}

function createProduct() {
    global $conn;
    
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $quantity = $_POST['quantity'] ?? 0;
    $description = $_POST['description'] ?? '';
    
    // Handle image upload
    $picture = handleImageUpload();
    
    if (!$picture) {
        echo json_encode(['error' => 'Failed to upload image. Please select a valid image file.']);
        return;
    }
    
    $stmt = $conn->prepare("INSERT INTO products (name, price, quantity, picture, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdiss", $name, $price, $quantity, $picture, $description);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Product created successfully!',
            'id' => $conn->insert_id
        ]);
    } else {
        echo json_encode(['error' => 'Failed to create product']);
    }
    
    $stmt->close();
}

function readProducts() {
    global $conn;
    
    $sql = "SELECT * FROM products WHERE archived = 0 ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $products = [];
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    echo json_encode(['products' => $products]);
}

function updateProduct() {
    global $conn;
    
    $id = $_POST['id'] ?? 0;
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $quantity = $_POST['quantity'] ?? 0;
    $description = $_POST['description'] ?? '';
    
    // Check if new image is uploaded
    $picture = handleImageUpload();
    
    if ($picture) {
        // New image uploaded, delete old image
        $stmt = $conn->prepare("SELECT picture FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if (file_exists($row['picture'])) {
                unlink($row['picture']);
            }
        }
        $stmt->close();
        
        // Update with new image
        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, quantity=?, picture=?, description=? WHERE id=?");
        $stmt->bind_param("sdissi", $name, $price, $quantity, $picture, $description, $id);
    } else {
        // No new image, keep existing
        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, quantity=?, description=? WHERE id=?");
        $stmt->bind_param("sdisi", $name, $price, $quantity, $description, $id);
    }
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Product updated successfully!'
        ]);
    } else {
        echo json_encode(['error' => 'Failed to update product']);
    }
    
    $stmt->close();
}

function deleteProduct() {
    global $conn;
    
    $id = $_POST['id'] ?? 0;
    
    $stmt = $conn->prepare("UPDATE products SET archived = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Product archived successfully!'
        ]);
    } else {
        echo json_encode(['error' => 'Failed to archive product']);
    }
    
    $stmt->close();
}

function restoreProduct() {
    global $conn;
    
    $id = $_POST['id'] ?? 0;
    
    $stmt = $conn->prepare("UPDATE products SET archived = 0 WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Product restored successfully!'
        ]);
    } else {
        echo json_encode(['error' => 'Failed to restore product']);
    }
    
    $stmt->close();
}

function getArchivedProducts() {
    global $conn;
    
    $sql = "SELECT * FROM products WHERE archived = 1 ORDER BY updated_at DESC";
    $result = $conn->query($sql);
    
    $products = [];
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    echo json_encode(['products' => $products]);
}

$conn->close();
?>

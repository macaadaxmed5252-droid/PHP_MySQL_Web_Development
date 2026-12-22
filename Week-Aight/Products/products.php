<?php
header("Content-Type: application/json; charset=utf-8");
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Return JSON to the browser.
function respond($status, $message, $data = null, $errors = []) {
    echo json_encode(["status" => $status, "message" => $message, "data" => $data, "errors" => $errors]);
    exit;
}

function productId() {
    $id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if (!$id) respond(false, "Invalid product ID.");
    return $id;
}

// Validate input again before writing to MySQL.
function productValues() {
    $fields = ["name", "category", "product_date", "purchase_price", "selling_price", "quantity"];
    $values = [];
    foreach ($fields as $field) {
        $values[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : "";
    }
    $errors = [];
    $name = $values["name"];
    $length = preg_match_all('/./us', $name);
    if ($name === "") {
        $errors["name"] = "Please enter a product name.";
    } elseif ($length === false || $length > 120 || !preg_match('/\p{L}/u', $name) ||
        !preg_match("~^[\p{L}\p{N} .&+/()'-]+$~u", $name)) {
        $errors["name"] = "Use letters and optional numbers or spaces. A name must contain a letter.";
    }
    $categories = ["Electronics", "Furniture", "Clothing", "Food", "Other"];
    if (!in_array($values["category"], $categories, true)) {
        $errors["category"] = "Please select a category.";
    }
    $date = $values["product_date"];
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $parts) ||
        (int)$parts[1] < 1000 || !checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1])) {
        $errors["product_date"] = "Please enter a valid date.";
    }
    foreach (["purchase_price" => "Purchase price", "selling_price" => "Selling price"] as $field => $label) {
        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $values[$field]) || (float)$values[$field] <= 0) {
            $errors[$field] = "$label must be greater than 0, with up to two decimal places.";
        }
    }
    $quantity = $values["quantity"];
    if (!preg_match('/^\d+$/', $quantity) || (float)$quantity > 2147483647) {
        $errors["quantity"] = "Enter a whole number from 0 to 2147483647.";
    }
    if ($errors) respond(false, "Please correct the highlighted fields.", null, $errors);
    return [$name, $values["category"], $date, $values["purchase_price"], $values["selling_price"], (int)$quantity];
}


// Read product records.
function readAll($conn) {
    $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
    respond(true, "Products loaded.", $result->fetch_all(MYSQLI_ASSOC));
}

function read($conn) {
    $id = productId();
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) respond(false, "Product not found.");
    respond(true, "Product loaded.", $row);
}

// Insert a product with a prepared statement.
function create($conn) {
    [$name, $category, $date, $buy, $sell, $qty] = productValues();
    $stmt = $conn->prepare("INSERT INTO products (name, category, product_date, purchase_price, selling_price, quantity) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $name, $category, $date, $buy, $sell, $qty);
    $stmt->execute();
    respond(true, "Product saved successfully.");
}

// Update the product identified by its ID.
function update($conn) {
    $id = productId();
    [$name, $category, $date, $buy, $sell, $qty] = productValues();
    $stmt = $conn->prepare("UPDATE products SET name=?, category=?, product_date=?, purchase_price=?, selling_price=?, quantity=? WHERE id=?");
    $stmt->bind_param("sssssii", $name, $category, $date, $buy, $sell, $qty, $id);
    $stmt->execute();
    respond(true, "Product updated successfully.");
}

// Delete one product by ID.
function delete($conn) {
    $id = productId();
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    respond(true, "Product deleted.");
}

// Route the requested action to its handler.
try {
    require __DIR__ . "/config.php";
    $action = $_POST["action"] ?? "";
    switch ($action) {
        case "readAll": readAll($conn); break;
        case "read": read($conn); break;
        case "create": create($conn); break;
        case "update": update($conn); break;
        case "delete": delete($conn); break;
        case "deleteAll":
            $conn->query("DELETE FROM products");
            respond(true, "All products deleted.");
        default: respond(false, "Unknown action.");
    }
} catch (Throwable $e) {
    respond(false, "Database error. Check MySQL and config.php.");
}

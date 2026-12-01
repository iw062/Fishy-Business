<?php
// Fishy Business: Checkout

header("Content-Type: application/json");
header("Cache-Control: no-store");

require_once __DIR__ . "/../login/db.php";

// Reads and validates the cart

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    echo json_encode([
        "success" => false,
        "error" => "Invalid JSON."
    ]);
    exit;
}

$items = $data["items"] ?? [];

if (!is_array($items) || count($items) == 0) {
    echo json_encode([
        "success" => false,
        "error" => "Your cart is empty."
    ]);
    exit;
}

$cart = [];

foreach ($items as $item) {
    if (!is_array($item)) {
        echo json_encode([
            "success" => false,
            "error" => "Invalid cart item."
        ]);
        exit;
    }

    $id = $item["id"] ?? 0;
    $quantity = $item["quantity"] ?? 0;

    if (!is_int($id) || $id <= 0 || !is_int($quantity) || $quantity < 1 || $quantity > 20) {
        echo json_encode([
            "success" => false,
            "error" => "Invalid product ID or quantity."
        ]);
        exit;
    }

    if (isset($cart[$id])) {
        echo json_encode([
            "success" => false,
            "error" => "Duplicate product ID."
        ]);
        exit;
    }

    $cart[$id] = $quantity;
}

// Retrieves the products and calculates totals

$checkoutItems = [];
$subtotalCents = 0;
$products = [];

$stmt = $conn->prepare("SELECT id, name, price, stock FROM fishproducts WHERE id = ?");

foreach ($cart as $id => $quantity) {
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if (!$product) {
        echo json_encode([
            "success" => false,
            "error" => "Product not found."
        ]);
        exit;
    }

    $priceCents = (int) round($product["price"] * 100);
    $lineCents = $priceCents * $quantity;

    $subtotalCents += $lineCents;

    $checkoutItems[] = [
        "id" => (int)$product["id"],
        "name" => $product["name"],
        "price" => $priceCents / 100,
        "quantity" => $quantity,
        "lineTotal" => $lineCents / 100
    ];

    $products[] = [
        "name" => $product["name"],
        "stock" => $product["stock"],
        "quantity" => $quantity
    ];
}

$stmt->close();

// Checks the available stock

foreach ($products as $product) {
    if ($product["quantity"] > $product["stock"]) {
        echo json_encode([
            "success" => false,
            "error" => "Not enough stock for " . $product["name"]
        ]);
        exit;
    }
}

// Calculate the final total

$totalCents = $subtotalCents;

echo json_encode([
    "success" => true,
    "items" => $checkoutItems,
    "subtotal" => $subtotalCents / 100,
    "total" => $totalCents / 100
]);

$conn->close();
?>
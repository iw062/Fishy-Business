<?php
header("Content-Type: application/json");
header("Cache-Control: no-store");

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    require_once __DIR__ . "/../login/db.php";

    $conn->set_charset("utf8mb4");

    $result = $conn->query("SELECT id, name, price, stock, priceunit, imagename FROM fishproducts ORDER BY id");

    $products = [];

    while ($row = $result->fetch_assoc()) {
        $products[] = [
            "id" => (int)$row["id"],
            "name" => $row["name"],
            "price" => (float)$row["price"],
            "stock" => (int)$row["stock"],
            "priceunit" => $row["priceunit"],
            "imagename" => $row["imagename"]
        ];
    }

    echo json_encode(["success" => true, "products" => $products]);

} catch (Throwable $e) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "error" => "Could not load products."
    ]);
}
?>
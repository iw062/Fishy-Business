
<?php
session_start();

$search = strtolower(trim($_GET['search'] ?? ''));

$pages = [
    "home" => "MainPage.php",
    "main page" => "MainPage.php",
    "store" => "FishProducts.php",
    "shop" => "FishProducts.php",
    "products" => "FishProducts.php",
    "contact" => "contact.php",
    "contact us" => "contact.php",
    "login" => "login.php",
    "log in" => "login.php",
    "register" => "register.php",
    "account" => "Account.php",
    "my account" => "Account.php",
    "cart" => "cart.php",
    "shopping cart" => "cart.php",
    "checkout" => "checkout.php"
];

if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'employee') {
    $pages["employee dashboard"] = "EmployeeDashboard.php";
    $pages["dashboard"] = "EmployeeDashboard.php";
    $pages["employee"] = "EmployeeDashboard.php";
}

if (isset($pages[$search])) {
    header("Location: " . $pages[$search]);
    exit;
}

header("Location: FishProducts.php?search=" . urlencode($search));
exit;
?>

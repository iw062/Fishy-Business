
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$navLinks = [
    "Home" => "MainPage.php",
    "Store" => "FishProducts.php",
    "Contact" => "contact.php",
    //"Employee Dashboard" => "EmployeeDashboard.php"
];

if (isset($_SESSION['user_id']) && in_array($_SESSION['role'] ?? '', ['employee', 'admin'])) {
    $navLinks["Employee Dashboard"] = "EmployeeDashboard.php";
}

if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin') {
    $navLinks["Admin Dashboard"] = "user.php";
}

$currentPage = basename($_SERVER['SCRIPT_NAME']);
$loggedIn = isset($_SESSION['user_id']);

$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $quantity) {
        if (is_numeric($quantity) && $quantity > 0) {
            $cartCount += (int)$quantity;
        }
    }
}
?>

<header class="site-header">
    <div class="header-content">
        <div class="branding">
            <div class="fish-icons">𓆟 𓆟 𓆟 𓆟 𓆟</div>
            <div class="fish-icons2">𓆟 𓆟 𓆟 𓆟 𓆟</div>
            <h1>Fishy Business</h1>
        </div>

        <div class="header-actions">
            <?php if ($loggedIn): ?>
                <a href="Account.php">My Account</a>
            <?php else: ?>
                <a href="login.php">Log In</a>
            <?php endif; ?>

            
        </div>
    </div>
</header>

<nav class="navbar">
    <div class="nav-links">
        <?php foreach ($navLinks as $label => $url): ?>
            <a href="<?php echo htmlspecialchars($url); ?>"
               class="<?php echo ($currentPage === $url) ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($label); ?>
            </a>
        <?php endforeach; ?>
    </div>

<?php if (!in_array($currentPage, [
    'cart.php',
    'checkout.php',
    'FishProducts.php',
    'EmployeeDashboard.php',
    'AddProduct.php',
    'ModifyProduct.php',
    'RemoveProduct.php'
])): ?>
        <form class="search-form" action="search.php" method="GET">
            <input type="text"
                   name="search"
                   placeholder="Search for fish, products, or supplies..."
                   value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            <button type="submit">Search</button>
        </form>
    <?php endif; ?>
</nav>

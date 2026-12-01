<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shopping Cart - Fishy Business</title>
    <link rel="stylesheet" href="cart.css">
    <script src="script.js" defer></script>
</head>

<body>

<header>
    <h1>Fishy Business</h1>
    <p>Fresh Fish | Live Fish | Fillets</p>
</header>

<div class="page-title">
    <h1>Your Shopping Cart</h1>
    <p>Review your items before checking out.</p>
</div>

<main>

    <section class="cart-section">

        <h2>Cart Items</h2>

        <div class="cart-heading">
            <span>Product</span>
            <span>Quantity</span>
            <span>Total</span>
        </div>

        <p id="catalogStatus" role="status">Loading cart...</p>

        <div id="cart"></div>

        <a class="continue-shopping" href="../mainpage/mainpage.php">
            &larr; Continue Shopping
        </a>

    </section>

    <aside class="order-summary">

        <h2>Order Summary</h2>

        <hr>

        <p id="subtotal">Estimated subtotal: $0.00</p>

        <hr>

        <button id="checkoutBtn" type="button">
            Checkout
        </button>

        <div id="checkoutResult" role="status" aria-live="polite"></div>

        <p class="note">
            Prices and availability will be verified at checkout.
        </p>

    </aside>

</main>

<footer>
    <p>&copy; 2026 Fishy Business</p>
</footer>

</body>
</html>
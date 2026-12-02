<?php
session_start();

require_once __DIR__ . '/db.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$products = [];
$productTypes = [];
$databaseError = false;

try {
	$database = $conn;
	$database->set_charset('utf8mb4');

	$result = $database->query(
		'SELECT id, name, price, priceunit, weight, stock, type, imagename
		FROM fishproducts
		ORDER BY id'
	);
	$products = $result->fetch_all(MYSQLI_ASSOC);
	foreach ($products as $product) {
		$productTypes[] = (string) $product['type'];
	}
	$productTypes = array_values(array_unique($productTypes));
	sort($productTypes);
	$database->close();
} catch (mysqli_sql_exception $exception) {
	error_log('sad: ' . $exception->getMessage());
	http_response_code(500);
	$databaseError = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Store | Fishy Business</title>

	<link rel="stylesheet" href="style.css">

	<style>
		* { box-sizing: border-box; }
		:root {
			--header-background: linear-gradient(135deg, #1c64bd, #7ab0f2);
		}
		body {
			margin: 0;
			font-family: Arial, sans-serif;
			color: #243746;
			background: linear-gradient(rgba(0, 0, 0, 0.22), rgba(0, 0, 0, 0.22)),
				url("background.gif") center / cover fixed no-repeat;
		}
		header {
			display: flex;
			align-items: center;
			min-height: 160px;
			padding: 24px 32px;
			background: var(--header-background);
		}
		header h1 {
			margin: 0;
			color: #fff;
			font-size: clamp(32px, 7vw, 72px);
		}


        
        header h1 a {
            color: inherit;
            text-decoration: none;
        }

        header h1 a:hover {
            opacity: 0.8;
        }




		main {
			width: calc(100% - 32px);
			max-width: 1200px;
			margin: 32px auto;
			padding: 24px;
			border-radius: 8px;
			background: #fff;
			box-shadow: 0 4px 16px rgba(36, 55, 70, 0.2);
		}
		.store-heading {
			margin: 0 0 8px;
			font-size: 36px;
			text-align: center;
		}
		.store-intro {
			margin: -24px -24px 24px;
			padding: 24px;
			border-radius: 8px 8px 0 0;
			background: var(--header-background);
			color: #fff;
		}
		.store-intro .store-summary {
			margin: 0;
			color: inherit;
		}
		.store-summary {
			margin: 0 0 28px;
			color: #526675;
			text-align: center;
		}
		.product-filters {
			display: flex;
			flex-wrap: wrap;
			justify-content: center;
			gap: 16px;
			margin-bottom: 24px;
		}
		.product-filters label {
			display: grid;
			gap: 6px;
			color: #526675;
			font-size: 14px;
			font-weight: bold;
		}
		.product-filters input,
		.product-filters select {
			min-width: 220px;
			padding: 10px 12px;
			border: 1px solid #b8c9d8;
			border-radius: 6px;
			background: #fff;
			color: #243746;
			font: inherit;
		}
		.product-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
			gap: 24px;
		}
		.product-card {
			overflow: hidden;
			border: 1px solid #dce7f0;
			border-radius: 12px;
			background: #f7faff;
			box-shadow: 0 4px 12px rgba(36, 55, 70, 0.1);
		}
		.product-card img,
		.product-image-placeholder {
			display: block;
			width: 100%;
			height: 190px;
		}
		.product-card img {
			object-fit: cover;
		}
		.product-card-button {
			display: block;
			width: 100%;
			padding: 0;
			border: 0;
			background: transparent;
			color: inherit;
			font: inherit;
			text-align: left;
			cursor: pointer;
		}
		.product-card-button:focus-visible {
			outline: 3px solid #145da0;
			outline-offset: 3px;
		}
		.product-image-placeholder {
			display: grid;
			place-items: center;
			background: linear-gradient(135deg, #dceeff, #a9d8ee);
			color: #24587b;
			font-size: 20px;
			font-weight: bold;
		}
		.product-details {
			display: block;
			padding: 16px;
		}
		.product-name {
			display: block;
			margin: 0 0 12px;
			font-size: 22px;
		}
		.product-price {
			display: block;
			margin: 0 0 12px;
			color: #145da0;
			font-size: 20px;
			font-weight: bold;
		}
		.add-to-cart-button,
		.product-dialog-close {
			padding: 10px 16px;
			border: 0;
			border-radius: 6px;
			background: #145da0;
			color: #fff;
			font: inherit;
			cursor: pointer;
		}
		.add-to-cart-button:hover,
		.product-dialog-close:hover {
			background: #0e477c;
		}
		.product-card-actions {
			padding: 0 16px 16px;
		}
		.product-card-actions .add-to-cart-button {
			width: 100%;
		}
		.cart-section {
			position: fixed;
			top: 24px;
			right: 24px;
			z-index: 20;
			width: 360px;
			max-height: calc(100vh - 48px);
			overflow-y: auto;
			padding: 20px;
			border: 1px solid #dce7f0;
			border-radius: 12px;
			background: #fff;
			box-shadow: 0 8px 24px rgba(36, 55, 70, 0.2);
		}
		.cart-section h2 {
			margin: -20px -20px 16px;
			padding: 14px 20px;
			border-radius: 11px 11px 0 0;
			background: var(--header-background);
			color: #fff;
		}
		.cart-row {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			padding: 16px 0;
			border-bottom: 1px solid #dce7f0;
		}
		.cart-row h3,
		.cart-row p {
			margin: 0;
		}
		.cart-row-details {
			display: grid;
			gap: 4px;
		}
		.cart-controls {
			display: flex;
			align-items: center;
			gap: 8px;
		}
		.cart-controls .add-to-cart-button {
			min-width: 40px;
			padding: 8px 12px;
		}
		.cart-controls .remove-from-cart {
			background: #8c2f39;
		}
		.cart-totals {
			display: grid;
			grid-template-columns: 1fr auto;
			gap: 8px 16px;
			max-width: 360px;
			margin: 20px 0 0 auto;
		}
		.cart-totals dt {
			color: #526675;
		}
		.cart-totals dd {
			margin: 0;
			font-weight: bold;
			text-align: right;
		}
		.cart-status {
			min-height: 1.5em;
			color: #24587b;
		}
		.cart-status.error {
			color: #8c2f39;
		}
		.cart-checkout {
			width: 100%;
			margin-top: 16px;
		}
		.product-dialog-actions {
			display: flex;
			gap: 12px;
			margin-top: 20px;
		}
		.product-dialog-actions form {
			display: flex;
			flex: 1;
			margin: 0;
		}
		.product-dialog-actions button {
			flex: 1;
		}
		@media (min-width: 1000px) {
			main {
				width: min(1200px, calc(100vw - 440px));
				margin-left: max(16px, calc((100vw - 440px - 1200px) / 2));
				margin-right: 0;
			}
		}
		@media (max-width: 999px) {
			.cart-section {
				position: static;
				width: auto;
				max-height: none;
				overflow: visible;
				margin-top: 40px;
				padding: 24px 0 0;
				border: 0;
				border-top: 1px solid #dce7f0;
				border-radius: 0;
				box-shadow: none;
			}
			.cart-section h2 {
				margin: 0 0 16px;
				padding: 14px 16px;
				border-radius: 8px;
			}
		}
		.product-dialog {
			width: min(520px, calc(100% - 32px));
			max-height: calc(100% - 32px);
			padding: 24px;
			border: 0;
			border-radius: 12px;
			color: #243746;
			box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
		}
		.product-dialog::backdrop {
			background: rgba(0, 0, 0, 0.55);
		}
		.product-dialog h2 {
			margin: 0 0 16px;
		}
		.product-dialog-image {
			display: block;
			width: 100%;
			max-height: 260px;
			margin-bottom: 16px;
			border-radius: 8px;
			object-fit: cover;
		}
		.product-dialog-details {
			display: grid;
			grid-template-columns: max-content 1fr;
			gap: 8px 16px;
			margin: 0 0 20px;
		}
		.product-dialog-details dt {
			color: #526675;
			font-weight: bold;
		}
		.product-dialog-details dd {
			margin: 0;
			overflow-wrap: anywhere;
		}
		.product-dialog-details [hidden] {
			display: none;
		}
		.notice {
			margin: 24px 0;
			padding: 16px;
			border-radius: 6px;
			background: #fff3cd;
			color: #664d03;
			text-align: center;
		}
		.empty-state {
			padding: 32px 16px;
			color: #526675;
			text-align: center;
		}
		@media (max-width: 600px) {
			header { min-height: 120px; padding: 20px; }
			main { padding: 20px 16px; }
			.store-heading { font-size: 30px; }
			.store-intro { margin: -20px -16px 20px; padding: 20px 16px; }
		}
	</style>
</head>
<body>
	<?php include 'header.php'; ?>
	<main>
		<div class="store-intro">
			<h2 class="store-heading">Our Products</h2>
			<p class="store-summary">Browse our fish, seafood, and other aquatic products.  Click on a fish to view more information.</p>
		</div>

		<?php if ($databaseError): ?>
			<p class="notice" role="alert">The store is temporarily unavailable. Please check the database connection and try again.</p>
		<?php elseif (count($products) === 0): ?>
			<p class="empty-state">There are no products to display right now.</p>
		<?php else: ?>
			<p class="store-summary" id="product-count" aria-live="polite"><?php echo count($products); ?> products available</p>
			<div class="product-filters">
				<label for="product-type-filter">
					Filter by type
					<select id="product-type-filter">
						<option value="">All types</option>
						<?php foreach ($productTypes as $type): ?>
							<option value="<?php echo htmlspecialchars($type, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"><?php echo htmlspecialchars(ucfirst($type), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<label for="product-search">
					Search products
					<input id="product-search" type="search" placeholder="Search by name" autocomplete="off">
				</label>
			</div>
			<div class="product-grid">
				<?php foreach ($products as $product): ?>
					<?php
					$name = (string) $product['name'];
					$type = (string) $product['type'];
					$imageName = str_replace('\\', '/', (string) ($product['imagename'] ?? ''));
					$imageFile = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $imageName);
					$hasImage = $imageName !== ''
						&& strpos($imageName, 'images/') === 0
						&& strpos($imageName, '..') === false
						&& is_file($imageFile);
					?>
					<article class="product-card" data-name="<?php echo htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" data-type="<?php echo htmlspecialchars($type, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
						<button
							type="button"
							class="product-card-button"
							data-id="<?php echo (int) $product['id']; ?>"
							data-name="<?php echo htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
							data-price="<?php echo number_format((float) $product['price'], 2, '.', ''); ?>"
							data-priceunit="<?php echo htmlspecialchars((string) $product['priceunit'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
							data-weight="<?php echo (int) $product['weight']; ?>"
							data-stock="<?php echo (int) $product['stock']; ?>"
							data-type="<?php echo htmlspecialchars($type, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
							data-imagename="<?php echo htmlspecialchars($imageName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
							data-has-image="<?php echo $hasImage ? 'true' : 'false'; ?>"
							aria-haspopup="dialog"
							aria-label="View details for <?php echo htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
						>
							<?php if ($hasImage): ?>
								<img src="<?php echo htmlspecialchars($imageName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
							<?php else: ?>
								<span class="product-image-placeholder" aria-hidden="true">Fishy Business</span>
							<?php endif; ?>
							<span class="product-details">
								<span class="product-name" role="heading" aria-level="3"><?php echo htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
								<span class="product-price">$<?php echo number_format((float) $product['price'], 2); ?> <span> / <?php echo htmlspecialchars((string) $product['priceunit'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span></span>
							</span>
						</button>
						<div class="product-card-actions">
							<button class="add-to-cart-button" type="button" data-product-id="<?php echo (int) $product['id']; ?>">Add to Cart</button>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<p class="empty-state" id="no-products-match" hidden>Bad Search.</p>
			<aside class="cart-section" aria-labelledby="cart-heading">
				<h2 id="cart-heading">Shopping Cart (<span id="item-count" aria-live="polite">0</span>)</h2>
				<p class="cart-status" id="cart-status" role="status" aria-live="polite"></p>
				<div id="cart-items"></div>
				<dl class="cart-totals">
					<dt>Subtotal</dt>
					<dd id="subtotal">$0.00</dd>
					<dt>Tax (6%)</dt>
					<dd id="tax">$0.00</dd>
					<dt>Total</dt>
					<dd id="total">$0.00</dd>
				</dl>
				<button class="add-to-cart-button cart-checkout" id="checkout-button" type="button">Checkout</button>
			</aside>
			<dialog class="product-dialog" id="product-dialog" aria-labelledby="dialog-product-name">
				<img class="product-dialog-image" id="dialog-product-image" alt="" hidden>
				<h2 id="dialog-product-name"></h2>
				<dl class="product-dialog-details">
					<dt id="dialog-price-label">Price</dt>
					<dd id="dialog-product-price"></dd>
					<dt id="dialog-weight-label" hidden>Weight</dt>
					<dd id="dialog-product-weight" hidden></dd>
					<dt id="dialog-final-price-label" hidden>Final price</dt>
					<dd id="dialog-final-price" hidden></dd>
					<dt>Type</dt>
					<dd id="dialog-product-type"></dd>
					<dt>In stock</dt>
					<dd id="dialog-product-stock"></dd>
				</dl>
				<div class="product-dialog-actions">
					<form method="dialog">
						<button class="product-dialog-close" type="submit" autofocus>Close</button>
					</form>
					<button class="add-to-cart-button" id="dialog-add-to-cart" type="button">Add to Cart</button>
				</div>
			</dialog>
			<script>
				const STORAGE_KEY = 'project4_cart';
				const TAX_RATE = 0.06;
				const typeFilter = document.getElementById('product-type-filter');
				const productSearch = document.getElementById('product-search');
				const productCards = Array.from(document.querySelectorAll('.product-card'));
				const products = Array.from(document.querySelectorAll('.product-card-button')).map(function (button) {
					return {
						id: Number(button.dataset.id),
						name: button.dataset.name,
						price: Number(button.dataset.price),
						priceUnit: button.dataset.priceunit,
						weight: Number(button.dataset.weight),
						stock: Number(button.dataset.stock)
					};
				});
				const productCount = document.getElementById('product-count');
				const noProductsMatch = document.getElementById('no-products-match');
				const productDialog = document.getElementById('product-dialog');
				const dialogProductImage = document.getElementById('dialog-product-image');
				const cartStatus = document.getElementById('cart-status');
				let cart = [];

				function money(amount) {
					return '$' + amount.toFixed(2);
				}

				function getProductTotal(product) {
					const isPerPound = product.priceUnit.toLowerCase() === 'per pound';
					return product.price * (isPerPound ? product.weight : 1);
				}

				function saveCart() {
					localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
				}

				function filterProducts() {
					const selectedType = typeFilter.value.toLowerCase();
					const searchTerm = productSearch.value.trim().toLowerCase();
					let visibleCount = 0;

					productCards.forEach(function (card) {
						const matchesType = selectedType === '' || card.dataset.type.toLowerCase() === selectedType;
						const matchesSearch = card.dataset.name.toLowerCase().includes(searchTerm);
						const isVisible = matchesType && matchesSearch;

						card.hidden = !isVisible;
						if (isVisible) {
							visibleCount += 1;
						}
					});

					productCount.textContent = visibleCount + (visibleCount === 1 ? ' product available' : ' products available');
					noProductsMatch.hidden = visibleCount !== 0;
				}

				typeFilter.addEventListener('change', filterProducts);
				productSearch.addEventListener('input', filterProducts);

				document.querySelectorAll('.product-card-button').forEach(function (button) {
					button.addEventListener('click', function () {
						const priceUnit = button.dataset.priceunit;
						const isPerPound = priceUnit.toLowerCase() === 'per pound';
						const weight = Number(button.dataset.weight);
						const weightLabel = document.getElementById('dialog-weight-label');
						const productWeight = document.getElementById('dialog-product-weight');
						const finalPriceLabel = document.getElementById('dialog-final-price-label');
						const finalPrice = document.getElementById('dialog-final-price');

						document.getElementById('dialog-product-name').textContent = button.dataset.name;
						document.getElementById('dialog-add-to-cart').dataset.productId = button.dataset.id;
						document.getElementById('dialog-price-label').textContent = isPerPound ? 'Price per pound' : 'Price';
						document.getElementById('dialog-product-price').textContent =
							'$' + button.dataset.price + (isPerPound ? ' per pound' : ' / ' + priceUnit);
						weightLabel.hidden = !isPerPound;
						productWeight.hidden = !isPerPound;
						finalPriceLabel.hidden = !isPerPound;
						finalPrice.hidden = !isPerPound;
						if (isPerPound) {
							productWeight.textContent = weight + (weight === 1 ? ' lb' : ' lbs');
							finalPrice.textContent = '$' + (Number(button.dataset.price) * weight).toFixed(2);
						}
						document.getElementById('dialog-product-type').textContent = button.dataset.type;
						document.getElementById('dialog-product-stock').textContent = button.dataset.stock;
						dialogProductImage.hidden = button.dataset.hasImage !== 'true';
						if (!dialogProductImage.hidden) {
							dialogProductImage.src = button.dataset.imagename;
							dialogProductImage.alt = button.dataset.name;
						}

						productDialog.showModal();
					});
				});

				function addToCart(productId) {
					const product = products.find(function (item) {
						return item.id === productId;
					});
					if (!product) {
						console.error('Cannot add an unknown product to the cart:', productId);
						return;
					}

					const existingItem = cart.find(function (item) {
						return item.id === productId;
					});
					if (existingItem) {
						existingItem.quantity += 1;
					} else {
						cart.push({ id: productId, quantity: 1 });
					}
					saveCart();
					renderCart();
					cartStatus.textContent = product.name + ' added to cart.';
					cartStatus.classList.remove('error');
				}

				function changeQuantity(productId, delta) {
					const item = cart.find(function (cartItem) {
						return cartItem.id === productId;
					});
					if (!item) {
						return;
					}

					item.quantity += delta;
					if (item.quantity <= 0) {
						removeFromCart(productId);
						return;
					}
					saveCart();
					renderCart();
					cartStatus.textContent = '';
					cartStatus.classList.remove('error');
				}

				function removeFromCart(productId) {
					cart = cart.filter(function (item) {
						return item.id !== productId;
					});
					saveCart();
					renderCart();
					cartStatus.textContent = '';
					cartStatus.classList.remove('error');
				}

				function renderCart() {
					const container = document.getElementById('cart-items');
					container.replaceChildren();

					if (cart.length === 0) {
						const emptyMessage = document.createElement('p');
						emptyMessage.className = 'empty-state';
						emptyMessage.textContent = 'Your cart is empty.';
						container.append(emptyMessage);
					}

					cart.forEach(function (item) {
						const product = products.find(function (candidate) {
							return candidate.id === item.id;
						});
						if (!product) {
							return;
						}

						const row = document.createElement('div');
						row.className = 'cart-row';
						const details = document.createElement('div');
						details.className = 'cart-row-details';

						const name = document.createElement('h3');
						name.textContent = product.name;
						const price = document.createElement('p');
						price.textContent = money(getProductTotal(product)) + ' each';
						if (product.priceUnit.toLowerCase() === 'per pound') {
							price.textContent += ' (' + product.weight + (product.weight === 1 ? ' lb)' : ' lbs)');
						}
						details.append(name, price);

						const controls = document.createElement('div');
						controls.className = 'cart-controls';
						const decreaseButton = document.createElement('button');
						decreaseButton.className = 'add-to-cart-button';
						decreaseButton.type = 'button';
						decreaseButton.textContent = '−';
						decreaseButton.setAttribute('aria-label', 'Decrease ' + product.name + ' quantity');
						decreaseButton.addEventListener('click', function () {
							changeQuantity(item.id, -1);
						});

						const quantity = document.createElement('span');
						quantity.textContent = String(item.quantity);

						const increaseButton = document.createElement('button');
						increaseButton.className = 'add-to-cart-button';
						increaseButton.type = 'button';
						increaseButton.textContent = '+';
						increaseButton.setAttribute('aria-label', 'Increase ' + product.name + ' quantity');
						increaseButton.addEventListener('click', function () {
							changeQuantity(item.id, 1);
						});

						const removeButton = document.createElement('button');
						removeButton.className = 'add-to-cart-button remove-from-cart';
						removeButton.type = 'button';
						removeButton.textContent = 'Remove';
						removeButton.addEventListener('click', function () {
							removeFromCart(item.id);
						});

						controls.append(decreaseButton, quantity, increaseButton, removeButton);
						row.append(details, controls);
						container.append(row);
					});

					updateTotals();
				}

				function updateTotals() {
					const itemCount = cart.reduce(function (total, item) {
						return total + item.quantity;
					}, 0);
					const subtotal = cart.reduce(function (total, item) {
						const product = products.find(function (candidate) {
							return candidate.id === item.id;
						});
						return product ? total + getProductTotal(product) * item.quantity : total;
					}, 0);
					const tax = subtotal * TAX_RATE;

					document.getElementById('item-count').textContent = String(itemCount);
					document.getElementById('subtotal').textContent = money(subtotal);
					document.getElementById('tax').textContent = money(tax);
					document.getElementById('total').textContent = money(subtotal + tax);
				}

				function checkout() {
					if (cart.length === 0) {
						cartStatus.textContent = 'Cart is empty stinky >:(';
						cartStatus.classList.add('error');
						return;
					}

					for (const item of cart) {
						const product = products.find(function (candidate) {
							return candidate.id === item.id;
						});
						const requestedQuantity = cart.reduce(function (total, cartItem) {
							return cartItem.id === item.id ? total + cartItem.quantity : total;
						}, 0);
						if (!product || requestedQuantity > product.stock) {
							const productName = product ? product.name : 'A cart item';
							cartStatus.textContent = 'Too many ' + productName + 's stinky >:(';
							cartStatus.classList.add('error');
							return;
						}
					}

					cartStatus.textContent = 'Cart accepted :)';
					cartStatus.classList.remove('error');
				}

				document.querySelectorAll('.add-to-cart-button[data-product-id]').forEach(function (button) {
					button.addEventListener('click', function () {
						addToCart(Number(button.dataset.productId));
					});
				});
				document.getElementById('dialog-add-to-cart').addEventListener('click', function (event) {
					addToCart(Number(event.currentTarget.dataset.productId));
				});
				document.getElementById('checkout-button').addEventListener('click', checkout);

				const savedCart = localStorage.getItem(STORAGE_KEY);
				if (savedCart) {
					try {
						const parsedCart = JSON.parse(savedCart);
						if (Array.isArray(parsedCart)) {
							cart = parsedCart.filter(function (item) {
								return item
									&& Number.isInteger(item.id)
									&& Number.isInteger(item.quantity)
									&& item.quantity > 0
									&& products.some(function (product) {
										return product.id === item.id;
									});
							});
						} else {
							console.error('Saved cart data is not an array.');
						}
					} catch (error) {
						console.error('Could not parse saved cart data.', error);
					}
				}

				renderCart();
			</script>
		<?php endif; ?>
	</main>
</body>
</html>
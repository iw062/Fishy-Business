<?php
require_once __DIR__ . '/db.php';

session_start();
if (!isset($_SESSION['remove_csrf_token'])) {
	$_SESSION['remove_csrf_token'] = bin2hex(random_bytes(32));
}

$escape = static function ($value): string {
	return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$readInput = static function (array $input, string $key): string {
	$value = $input[$key] ?? '';
	return is_scalar($value) ? (string) $value : '';
};

$products = [];
$productTypes = [];
$errors = [];
$databaseError = false;
$removed = isset($_GET['removed']) && $_GET['removed'] === '1';

try {
	$database = $conn;

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$id = filter_var(
			$readInput($_POST, 'id'),
			FILTER_VALIDATE_INT,
			['options' => ['min_range' => 1]]
		);
		$token = $readInput($_POST, 'csrf_token');

		if ($id === false) {
			$errors[] = 'Select a valid product.';
		} elseif (!hash_equals($_SESSION['remove_csrf_token'], $token)) {
			$errors[] = 'Your form session expired. Reload the page and try again.';
		} else {
			$statement = $database->prepare('DELETE FROM fishproducts WHERE id = ?');
			$statement->bind_param('i', $id);
			$statement->execute();
			$wasRemoved = $statement->affected_rows === 1;
			$statement->close();

			if ($wasRemoved) {
				$database->close();
				header('Location: RemoveProduct.php?removed=1', true, 303);
				exit;
			}

			$errors[] = 'That product no longer exists.';
		}
	}

	$result = $database->query(
		'SELECT id, name, price, priceunit, stock, type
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
	error_log('Product removal database error: ' . $exception->getMessage());
	http_response_code(500);
	$databaseError = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Remove Products | Fishy Business</title>

	<link rel="stylesheet" href="style.css">

	<style>
		* { box-sizing: border-box; }
		:root {
			--header-background: linear-gradient(135deg, #1c64bd, #7ab0f2);
		}
		body {
			margin: 0;
			padding: 0;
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
		main {
			width: calc(100% - 32px);
			max-width: 1000px;
			margin: 32px auto;
			padding: 28px;
			border-radius: 8px;
			background: #fff;
			box-shadow: 0 4px 16px rgba(36, 55, 70, 0.2);
		}
		h1 { margin-top: 0; color: #145da0; }
		a { color: #145da0; }
		.product-table { width: 100%; border-collapse: collapse; }
		.product-table th, .product-table td {
			padding: 12px;
			border-bottom: 1px solid #dce7f0;
			text-align: left;
		}
		.product-table th { background: #edf5fc; }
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
		.visually-hidden {
			position: absolute;
			width: 1px;
			height: 1px;
			padding: 0;
			margin: -1px;
			overflow: hidden;
			clip: rect(0, 0, 0, 0);
			white-space: nowrap;
			border: 0;
		}
		.remove-button {
			width: 34px;
			height: 34px;
			border: 0;
			border-radius: 50%;
			background: #a4262c;
			color: #fff;
			font-size: 22px;
			line-height: 1;
			cursor: pointer;
		}
		.remove-button:hover { background: #7f1d22; }
		.notice, .error {
			padding: 14px;
			border-radius: 6px;
		}
		.notice { background: #d1e7dd; color: #0f5132; }
		.error { background: #f8d7da; color: #842029; }
		.confirm-dialog {
			width: min(440px, calc(100% - 32px));
			padding: 24px;
			border: 0;
			border-radius: 10px;
			color: #243746;
			box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
		}
		.confirm-dialog::backdrop { background: rgba(0, 0, 0, 0.55); }
		.dialog-actions { display: flex; justify-content: flex-end; gap: 12px; }
		.dialog-actions button {
			padding: 10px 16px;
			border: 0;
			border-radius: 6px;
			font: inherit;
			cursor: pointer;
		}
		.confirm-remove { background: #a4262c; color: #fff; }
		.cancel-remove { background: #e8eef3; color: #243746; }
		@media (max-width: 650px) {
			main { padding: 20px 14px; }
			.product-table th, .product-table td { padding: 9px 6px; }
			.optional-column { display: none; }
		}
		@media (max-width: 600px) {
			header { min-height: 120px; padding: 20px; }
		}
	</style>
</head>
<body>
	
	<?php include 'header.php'; ?>
	<main>
		<?php if ($databaseError): ?>
			<p class="error" role="alert">Products could not be loaded or removed. Please try again later.</p>
		<?php else: ?>
			<?php if ($removed): ?>
				<p class="notice" role="status">Product removed successfully.</p>
			<?php endif; ?>
			<?php foreach ($errors as $error): ?>
				<p class="error" role="alert"><?php echo $escape($error); ?></p>
			<?php endforeach; ?>

			<?php if (count($products) === 0): ?>
				<p>There are no products to display.</p>
			<?php else: ?>
				<p id="product-count" aria-live="polite"><?php echo count($products); ?> products available</p>
				<div class="product-filters">
					<label for="product-type-filter">
						Filter by type
						<select id="product-type-filter">
							<option value="">All types</option>
							<?php foreach ($productTypes as $type): ?>
								<option value="<?php echo $escape($type); ?>"><?php echo $escape(ucfirst($type)); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
					<label for="product-search">
						Search products
						<input id="product-search" type="search" placeholder="Search by name" autocomplete="off">
					</label>
				</div>
				<table class="product-table">
					<thead>
						<tr>
							<th scope="col">ID</th>
							<th scope="col">Product</th>
							<th scope="col" class="optional-column">Type</th>
							<th scope="col">Price</th>
							<th scope="col" class="optional-column">Stock</th>
							<th scope="col"><span class="visually-hidden">Remove</span></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($products as $product): ?>
							<tr
								class="product-row"
								data-name="<?php echo $escape($product['name']); ?>"
								data-type="<?php echo $escape($product['type']); ?>"
							>
								<td><?php echo (int) $product['id']; ?></td>
								<td><?php echo $escape($product['name']); ?></td>
								<td class="optional-column"><?php echo $escape($product['type']); ?></td>
								<td>$<?php echo number_format((float) $product['price'], 2); ?> / <?php echo $escape($product['priceunit']); ?></td>
								<td class="optional-column"><?php echo (int) $product['stock']; ?></td>
								<td>
									<button
										class="remove-button"
										type="button"
										data-product-id="<?php echo (int) $product['id']; ?>"
										data-product-name="<?php echo $escape($product['name']); ?>"
										aria-label="Remove <?php echo $escape($product['name']); ?>"
									>&times;</button>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<p id="no-products-match" hidden>Bad Search.</p>
			<?php endif; ?>
		<?php endif; ?>
	</main>

	<dialog class="confirm-dialog" id="remove-dialog" aria-labelledby="dialog-heading">
		<h2 id="dialog-heading">Confirm removal</h2>
		<p id="confirmation-message"></p>
		<div class="dialog-actions">
			<form method="dialog">
				<button class="cancel-remove" type="submit">No, cancel</button>
			</form>
			<form method="post" action="RemoveProduct.php">
				<input type="hidden" name="id" id="product-id">
				<input type="hidden" name="csrf_token" value="<?php echo $escape($_SESSION['remove_csrf_token']); ?>">
				<button class="confirm-remove" type="submit">Yes, remove</button>
			</form>
		</div>
	</dialog>

	<script>
		const removeDialog = document.getElementById('remove-dialog');
		const productIdInput = document.getElementById('product-id');
		const confirmationMessage = document.getElementById('confirmation-message');
		const typeFilter = document.getElementById('product-type-filter');
		const productSearch = document.getElementById('product-search');
		const productRows = Array.from(document.querySelectorAll('.product-row'));
		const productCount = document.getElementById('product-count');
		const noProductsMatch = document.getElementById('no-products-match');

		function filterProducts() {
			const selectedType = typeFilter.value.toLowerCase();
			const searchTerm = productSearch.value.trim().toLowerCase();
			let visibleCount = 0;

			productRows.forEach(function (row) {
				const matchesType = selectedType === '' || row.dataset.type.toLowerCase() === selectedType;
				const matchesSearch = row.dataset.name.toLowerCase().includes(searchTerm);
				const isVisible = matchesType && matchesSearch;

				row.hidden = !isVisible;
				if (isVisible) {
					visibleCount += 1;
				}
			});

			productCount.textContent = visibleCount + (visibleCount === 1 ? ' product available' : ' products available');
			noProductsMatch.hidden = visibleCount !== 0;
		}

		if (typeFilter && productSearch) {
			typeFilter.addEventListener('change', filterProducts);
			productSearch.addEventListener('input', filterProducts);
		}

		document.querySelectorAll('.remove-button').forEach(function (button) {
			button.addEventListener('click', function () {
				productIdInput.value = button.dataset.productId;
				confirmationMessage.textContent = 'Remove "' + button.dataset.productName + '"? This action cannot be undone.';
				removeDialog.showModal();
			});
		});
	</script>
</body>
</html>
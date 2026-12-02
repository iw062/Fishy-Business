<?php
require_once __DIR__ . '/db.php';

session_start();
if (!isset($_SESSION['modify_csrf_token'])) {
	$_SESSION['modify_csrf_token'] = bin2hex(random_bytes(32));
}

$escape = static function ($value): string {
	return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$readInput = static function (array $input, string $key): string {
	$value = $input[$key] ?? '';
	return is_scalar($value) ? (string) $value : '';
};

$products = [];
$product = null;
$errors = [];
$databaseError = false;
$selectedId = null;
$formValues = [];
$updated = isset($_GET['updated']) && $_GET['updated'] === '1';

$idInput = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
$rawId = $idInput['id'] ?? '';
if (!is_scalar($rawId)) {
	$errors[] = 'Select a valid product.';
} elseif ((string) $rawId !== '') {
	$validatedId = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
	if ($validatedId === false) {
		$errors[] = 'Select a valid product.';
	} else {
		$selectedId = $validatedId;
	}
}

try {
	$database = $conn;
	$result = $database->query('SELECT id, name FROM fishproducts ORDER BY id');
	$products = $result->fetch_all(MYSQLI_ASSOC);

	if ($selectedId !== null) {
		$statement = $database->prepare(
			'SELECT id, name, price, priceunit, weight, stock, type, imagename
			FROM fishproducts
			WHERE id = ?'
		);
		$statement->bind_param('i', $selectedId);
		$statement->execute();
		$product = $statement->get_result()->fetch_assoc() ?: null;
		$statement->close();

		if ($product === null) {
			$errors[] = ':(';
		}
	}

	if ($_SERVER['REQUEST_METHOD'] === 'POST' && $product !== null) {
		$postedToken = $readInput($_POST, 'csrf_token');
		if (!hash_equals($_SESSION['modify_csrf_token'], $postedToken)) {
			$errors[] = ':(';
		}

		$formValues = [
			'name' => trim($readInput($_POST, 'name')),
			'price' => trim($readInput($_POST, 'price')),
			'priceunit' => trim($readInput($_POST, 'priceunit')),
			'weight' => trim($readInput($_POST, 'weight')),
			'stock' => trim($readInput($_POST, 'stock')),
			'type' => trim($readInput($_POST, 'type')),
			'imagename' => trim($readInput($_POST, 'imagename')),
		];

		if ($formValues['name'] === '' || strlen($formValues['name']) > 100) {
			$errors[] = 'Too long stinky >:(';
		}
		if (
			$formValues['price'] === ''
			|| !preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $formValues['price'])
		) {
			$errors[] = 'Bad number stinky >:(';
		}
		if ($formValues['priceunit'] === '' || strlen($formValues['priceunit']) > 100) {
			$errors[] = 'Too long stinky >:(';
		}
		foreach (['weight', 'stock'] as $quantityField) {
			$quantity = filter_var(
				$formValues[$quantityField],
				FILTER_VALIDATE_INT,
				['options' => ['min_range' => 0, 'max_range' => 1000000]]
			);
			if ($quantity === false) {
				$errors[] = ucfirst($quantityField) . 'bad number stinky >:(';
			} else {
				$formValues[$quantityField] = (string) $quantity;
			}
		}
		if ($formValues['type'] === '' || strlen($formValues['type']) > 100) {
			$errors[] = 'Too long stinky >:(';
		}
		if (
			strlen($formValues['imagename']) > 100
			|| $formValues['imagename'] !== ''
				&& !preg_match('~^images/[A-Za-z0-9_-][A-Za-z0-9._-]*$~D', $formValues['imagename'])
		) {
			$errors[] = 'Bad image stinky >:(';
		}

		if (count($errors) === 0) {
			$name = $formValues['name'];
			$price = (float) $formValues['price'];
			$priceunit = $formValues['priceunit'];
			$weight = (int) $formValues['weight'];
			$stock = (int) $formValues['stock'];
			$type = $formValues['type'];
			$imagename = $formValues['imagename'] === '' ? null : $formValues['imagename'];

			$statement = $database->prepare(
				'UPDATE fishproducts
				SET name = ?, price = ?, priceunit = ?, weight = ?, stock = ?, type = ?, imagename = ?
				WHERE id = ?'
			);
			$statement->bind_param(
				'sdsiissi',
				$name,
				$price,
				$priceunit,
				$weight,
				$stock,
				$type,
				$imagename,
				$selectedId
			);
			$statement->execute();
			$statement->close();
			$database->close();

			header('Location: ModifyProduct.php?id=' . $selectedId . '&updated=1', true, 303);
			exit;
		}
	}

	$database->close();
} 	catch (mysqli_sql_exception $exception) {
	error_log('Product modification database error: ' . $exception->getMessage());
	http_response_code(500);
	$databaseError = true;
}
	/*catch (mysqli_sql_exception $exception) {
    die("Database Error: " . htmlspecialchars($exception->getMessage()));
}
*/
if ($product !== null && $formValues === []) {
	$formValues = $product;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Modify Products | Fishy Business</title>
	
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
			max-width: 900px;
			margin: 32px auto;
			padding: 28px;
			border-radius: 8px;
			background: #fff;
			box-shadow: 0 4px 16px rgba(36, 55, 70, 0.2);
		}
		h1 { margin-top: 0; color: #145da0; }
		.product-list { padding: 0; list-style: none; }
		.product-list li { padding: 10px 0; border-bottom: 1px solid #dce7f0; }
		.product-list a, .back-link { color: #145da0; }
		.product-form { display: grid; gap: 16px; max-width: 600px; }
		.product-form label { display: grid; gap: 6px; font-weight: bold; }
		.product-form input {
			width: 100%;
			padding: 10px 12px;
			border: 1px solid #b8c9d8;
			border-radius: 6px;
			font: inherit;
		}
		.product-form button {
			width: fit-content;
			padding: 10px 18px;
			border: 0;
			border-radius: 6px;
			background: #145da0;
			color: #fff;
			font: inherit;
			cursor: pointer;
		}
		.notice, .error {
			padding: 14px;
			border-radius: 6px;
			background: #fff3cd;
			color: #664d03;
		}
		.error { background: #f8d7da; color: #842029; }
		.help { margin: -10px 0 0; color: #526675; font-size: 14px; }
		@media (max-width: 600px) {
			header { min-height: 120px; padding: 20px; }
			main { padding: 20px; }
		}
	</style>
</head>
<body>
	<?php include 'header.php'; ?>
	<main>
		<?php if ($databaseError): ?>
			<p class="error" role="alert">Products could not be loaded or updated. Please try again later.</p>
		<?php else: ?>
			<?php if ($updated): ?>
				<p class="notice" role="status">Product updated successfully.</p>
			<?php endif; ?>
			<?php foreach ($errors as $error): ?>
				<p class="error" role="alert"><?php echo $escape($error); ?></p>
			<?php endforeach; ?>

			<?php if ($product !== null): ?>
				<h2>Edit <?php echo $escape($product['name']); ?></h2>
				<form class="product-form" method="post" action="ModifyProduct.php?id=<?php echo (int) $product['id']; ?>">
					<input type="hidden" name="id" value="<?php echo (int) $product['id']; ?>">
					<input type="hidden" name="csrf_token" value="<?php echo $escape($_SESSION['modify_csrf_token']); ?>">
					<label>
						Product name
						<input type="text" name="name" maxlength="100" required value="<?php echo $escape($formValues['name'] ?? ''); ?>">
					</label>
					<label>
						Price
						<input type="number" name="price" min="0" max="99999999.99" step="0.01" required value="<?php echo $escape($formValues['price'] ?? ''); ?>">
					</label>
					<label>
						Price unit
						<input type="text" name="priceunit" maxlength="100" required value="<?php echo $escape($formValues['priceunit'] ?? ''); ?>">
					</label>
					<label>
						Weight
						<input type="number" name="weight" min="0" max="2147483647" step="1" required value="<?php echo $escape($formValues['weight'] ?? ''); ?>">
					</label>
					<label>
						Stock
						<input type="number" name="stock" min="0" max="2147483647" step="1" required value="<?php echo $escape($formValues['stock'] ?? ''); ?>">
					</label>
					<label>
						Product type
						<input type="text" name="type" maxlength="100" required value="<?php echo $escape($formValues['type'] ?? ''); ?>">
					</label>
					<label>
						Image path
						<input type="text" name="imagename" maxlength="100" value="<?php echo $escape($formValues['imagename'] ?? ''); ?>">
					</label>
					<p class="help">Use a path under images/, such as images/cod.jpg, or leave it blank.</p>
					<button type="submit">Save changes</button>
				</form>
				<p><a class="back-link" href="ModifyProduct.php">Choose another product</a></p>
			<?php else: ?>
				<h2>Select a product to edit</h2>
				<?php if (count($products) === 0): ?>
					<p>No products are available.</p>
				<?php else: ?>
					<ul class="product-list">
						<?php foreach ($products as $listedProduct): ?>
							<li>
								<a href="ModifyProduct.php?id=<?php echo (int) $listedProduct['id']; ?>">
									<?php echo $escape($listedProduct['name']); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			<?php endif; ?>
		<?php endif; ?>
	</main>
</body>
</html>
<?php
require_once __DIR__ . '/db.php';

session_start();
if (!isset($_SESSION['addproduct_csrf_token'])) {
	$_SESSION['addproduct_csrf_token'] = bin2hex(random_bytes(32));
}

$escape = static function ($value): string {
	return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$readInput = static function (array $input, string $key): string {
	$value = $input[$key] ?? '';
	return is_scalar($value) ? (string) $value : '';
};

$errors = [];
$databaseError = false;
$added = isset($_GET['added']) && $_GET['added'] === '1';
$productTypes = ['Cucumber', 'Fish', 'Food', 'Octopus', 'Shark', 'Shellfish', 'Squid'];
$formValues = [
	'name' => '',
	'price' => '',
	'priceunit' => 'each',
	'weight' => '',
	'stock' => '',
	'type' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!hash_equals($_SESSION['addproduct_csrf_token'], $readInput($_POST, 'csrf_token'))) {
		$errors[] = 'The form session expired or was invalid. Reload the page and try again.';
	}

	foreach (['name', 'price', 'priceunit', 'weight', 'stock', 'type'] as $field) {
		$formValues[$field] = trim($readInput($_POST, $field));
	}

	if ($formValues['name'] === '' || strlen($formValues['name']) > 100) {
		$errors[] = 'To long stinky >:(';
	}
	if (
		$formValues['price'] === ''
		|| !preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $formValues['price'])
	) {
		$errors[] = 'Bad number stinky >:(';
	}
	if (!in_array($formValues['priceunit'], ['each', 'per pound'], true)) {
		$errors[] = 'Unit or Pound?';
	}
	$weight = 1;
	if ($formValues['priceunit'] === 'per pound') {
		$validatedWeight = filter_var(
			$formValues['weight'],
			FILTER_VALIDATE_INT,
			['options' => ['min_range' => 1, 'max_range' => 1000000]]
		);
		if ($validatedWeight === false) {
			$errors[] = 'To long stinky >:(';
		} else {
			$weight = $validatedWeight;
		}
	}
	$stock = filter_var(
		$formValues['stock'],
		FILTER_VALIDATE_INT,
		['options' => ['min_range' => 0, 'max_range' => 1000000]]
	);
	if ($stock === false) {
		$errors[] = 'Too long stinky >:(';
	}
	if (!in_array($formValues['type'], $productTypes, true)) {
		$errors[] = 'Choose a valid product type.';
	}

	$imageMimeType = null;
	$imageTemporaryPath = null;
	$upload = $_FILES['image'] ?? null;
	if (is_array($upload)) {
		$uploadError = filter_var($upload['error'] ?? null, FILTER_VALIDATE_INT);
		if ($uploadError !== UPLOAD_ERR_NO_FILE) {
			if ($uploadError !== UPLOAD_ERR_OK) {
				$uploadErrorMessages = [
					UPLOAD_ERR_INI_SIZE => 'The image exceeds the server upload size limit.',
					UPLOAD_ERR_FORM_SIZE => 'The image exceeds the allowed upload size.',
					UPLOAD_ERR_PARTIAL => 'The image upload was incomplete. Please try again.',
					UPLOAD_ERR_NO_TMP_DIR => 'The server upload temporary folder is missing.',
					UPLOAD_ERR_CANT_WRITE => 'The server could not write the uploaded image to disk.',
					UPLOAD_ERR_EXTENSION => 'A server extension stopped the image upload.',
				];
				$errors[] = $uploadErrorMessages[$uploadError] ?? 'Image upload failed. Please try again.';
			} else {
				$imageTemporaryPath = $upload['tmp_name'] ?? null;
				$imageIsUploadedFile = is_string($imageTemporaryPath) && is_uploaded_file($imageTemporaryPath);
				$imageSize = $imageIsUploadedFile ? filesize($imageTemporaryPath) : false;
				if (
					!$imageIsUploadedFile
					|| $imageSize === false
					|| $imageSize > 5 * 1024 * 1024
				) {
					$errors[] = 'Choose a valid image smaller than 5 MB.';
				} else {
					$fileInfo = new finfo(FILEINFO_MIME_TYPE);
					$imageMimeType = $fileInfo->file($imageTemporaryPath);
					if (!in_array($imageMimeType, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) {
						$errors[] = 'Image must be a JPEG, PNG, GIF, or WebP file.';
					}
				}
			}
		}
	} elseif ($upload !== null) {
		$errors[] = 'Image upload data is invalid.';
	}

	if (count($errors) === 0) {
		$uploadedImagePath = null;
		try {
			$database = $conn;
			$imageName = null;
			if ($imageMimeType !== null) {
				$imageExtensions = [
					'image/jpeg' => 'jpg',
					'image/png' => 'png',
					'image/gif' => 'gif',
					'image/webp' => 'webp',
				];
				$imageDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'images';
				if (!is_dir($imageDirectory) || !is_writable($imageDirectory)) {
					error_log('Product image directory is missing or not writable: ' . $imageDirectory);
					$errors[] = 'The server cannot write to the images folder. Check its permissions.';
				} else {
					$imageFileName = 'product-' . bin2hex(random_bytes(16)) . '.' . $imageExtensions[$imageMimeType];
					$uploadedImagePath = $imageDirectory . DIRECTORY_SEPARATOR . $imageFileName;
					if (!move_uploaded_file($imageTemporaryPath, $uploadedImagePath)) {
						$lastError = error_get_last();
						$errorDetails = $lastError !== null ? $lastError['message'] : 'No additional PHP error details.';
						error_log('Failed to save product image: ' . $errorDetails);
						$uploadedImagePath = null;
						$errors[] = 'The server could not save the image. Check PHP upload and folder permissions.';
					} else {
						$imageName = 'images/' . $imageFileName;
					}
				}
			}

			if (count($errors) === 0) {
				$name = $formValues['name'];
				$price = (float) $formValues['price'];
				$priceUnit = $formValues['priceunit'];
				$productType = $formValues['type'];
				$statement = $database->prepare(
					'INSERT INTO fishproducts (name, price, priceunit, weight, stock, type, imagename)
					VALUES (?, ?, ?, ?, ?, ?, ?)'
				);
				$statement->bind_param(
					'sdsiiss',
					$name,
					$price,
					$priceUnit,
					$weight,
					$stock,
					$productType,
					$imageName
				);
				$statement->execute();
				$statement->close();
				$database->close();

				header('Location: addproduct.php?added=1', true, 303);
				exit;
			}

			$database->close();
		} catch (mysqli_sql_exception $exception) {
			if ($uploadedImagePath !== null && is_file($uploadedImagePath)) {
				unlink($uploadedImagePath);
			}
			error_log('Product database insert failed: ' . $exception->getMessage());
			http_response_code(500);
			$databaseError = true;
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Add Product | Fishy Business</title>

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
			max-width: 700px;
			margin: 32px auto;
			padding: 28px;
			border-radius: 8px;
			background: #fff;
			box-shadow: 0 4px 16px rgba(36, 55, 70, 0.2);
		}
		h1 { margin-top: 0; color: #145da0; }
		a { color: #145da0; }
		.product-form { display: grid; gap: 18px; }
		.product-form > label, .weight-field {
			display: grid;
			gap: 6px;
			font-weight: bold;
		}
		.product-form input[type="text"],
		.product-form input[type="number"],
		.product-form input[type="file"],
		.product-form select {
			width: 100%;
			padding: 10px 12px;
			border: 1px solid #b8c9d8;
			border-radius: 6px;
			font: inherit;
		}
		.price-options {
			display: flex;
			flex-wrap: wrap;
			gap: 18px;
			margin: 0;
			padding: 14px;
			border: 1px solid #b8c9d8;
			border-radius: 6px;
		}
		.price-options legend { padding: 0 6px; font-weight: bold; }
		.price-options label { display: flex; align-items: center; gap: 8px; }
		.product-form button {
			width: fit-content;
			padding: 11px 18px;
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
		}
		.notice { background: #d1e7dd; color: #0f5132; }
		.error { background: #f8d7da; color: #842029; }
		.help { margin: -12px 0 0; color: #526675; font-size: 14px; }
		@media (max-width: 600px) {
			header { min-height: 120px; padding: 20px; }
			main { padding: 20px; }
		}
	</style>
</head>
<body>
	<?php include 'header.php'; ?>
	<main>
		<p><strong>ALL fields required (except weight for products sold per unit).</strong></p>

		<?php if ($added): ?>
			<p class="notice" role="status">Yipee :D</p>
		<?php endif; ?>
		<?php if ($databaseError): ?>
			<p class="error" role="alert">The product could not be saved to the database. Please check the server logs and try again.</p>
		<?php endif; ?>
		<?php foreach ($errors as $error): ?>
			<p class="error" role="alert"><?php echo $escape($error); ?></p>
		<?php endforeach; ?>

		<form class="product-form" method="post" action="addproduct.php" enctype="multipart/form-data">
			<input type="hidden" name="csrf_token" value="<?php echo $escape($_SESSION['addproduct_csrf_token']); ?>">
			<label>
				Product name
				<input type="text" name="name" maxlength="100" required value="<?php echo $escape($formValues['name']); ?>">
			</label>
			<label>
				Price
				<input type="number" name="price" min="0" max="99999999.99" step="0.01" required value="<?php echo $escape($formValues['price']); ?>">
			</label>
			<fieldset class="price-options">
				<legend>Price applies per</legend>
				<label>
					<input type="radio" name="priceunit" value="each" required <?php echo $formValues['priceunit'] === 'each' ? 'checked' : ''; ?>>
					Unit
				</label>
				<label>
					<input type="radio" name="priceunit" value="per pound" required <?php echo $formValues['priceunit'] === 'per pound' ? 'checked' : ''; ?>>
					Pound
				</label>
			</fieldset>
			<div class="weight-field" id="weight-field" hidden>
				<label for="weight">Weight in pounds</label>
				<input type="number" id="weight" name="weight" min="1" max="2147483647" step="1" value="<?php echo $escape($formValues['weight']); ?>">
			</div>
			<label>
				Stock
				<input type="number" name="stock" min="0" max="2147483647" step="1" required value="<?php echo $escape($formValues['stock']); ?>">
			</label>
			<label>
				Product type
				<select name="type" required>
					<option value="" disabled <?php echo $formValues['type'] === '' ? 'selected' : ''; ?>>Select a type</option>
					<?php foreach ($productTypes as $type): ?>
						<option value="<?php echo $escape($type); ?>" <?php echo $formValues['type'] === $type ? 'selected' : ''; ?>>
							<?php echo $escape($type); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</label>
			<label>
				Product image
				<input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
			</label>
			<p class="help">DOESN'T WORK ;-;</p>
			<button type="submit">Add product</button>
		</form>
	</main>
	<script>
		const priceOptions = document.querySelectorAll('input[name="priceunit"]');
		const weightField = document.getElementById('weight-field');
		const weightInput = document.getElementById('weight');

		function updateWeightField() {
			const perPound = document.querySelector('input[name="priceunit"]:checked')?.value === 'per pound';
			weightField.hidden = !perPound;
			weightInput.required = perPound;
			weightInput.disabled = !perPound;
		}

		priceOptions.forEach(function (option) {
			option.addEventListener('change', updateWeightField);
		});
		updateWeightField();
	</script>
</body>
</html>
<?php
session_start();

require_once __DIR__ . "/db.php";

// Checks if the user is logged in

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Checks if the user is an administrator

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT role FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

if (!$user || ($user["role"] !== "admin" && $user["role"] !== "employee")) {
    http_response_code(403);
    exit("Access denied. Employee access only.");
}

$message = "";

// Creates the employee account

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $first_name = trim($_POST["first_name"] ?? "");
    $last_name = trim($_POST["last_name"] ?? "");

    if ($username === "" || $password === "" || $first_name === "" || $last_name === "") {

        $message = "Please complete all fields.";

    } elseif (strlen($password) < 8) {

        $message = "Password must be at least 8 characters.";

    } else {

        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $role = "employee";

        try {

            $stmt = $conn->prepare("INSERT INTO users (username, password_hash, first_name, last_name, role) VALUES (?, ?, ?, ?, ?)");

            $stmt->bind_param("sssss", $username, $password_hash, $first_name, $last_name, $role);

            $stmt->execute();
            $stmt->close();

            $message = "Employee account created successfully.";

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() == 1062) {
                $message = "Username already exists.";
            } else {
                $message = "Could not create employee account.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Employee - Fishy Business</title>
    <link rel="stylesheet" href="employee.css">
</head>

<body>

<header>
    <h1>Fishy Business</h1>
    <p>Employee Management</p>
</header>

<main>

    <section class="employee-form">

        <h2>Create Employee Account</h2>

        <p class="description">
            Register a new employee for Fishy Business.
        </p>

        <?php if ($message !== ""): ?>
            <p class="message">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <div class="name-row">

                <div>
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name"
                           name="first_name" maxlength="80" required>
                </div>

                <div>
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name"
                           name="last_name" maxlength="80" required>
                </div>

            </div>

            <label for="username">Username</label>
            <input type="text" id="username"
                   name="username" maxlength="50" required>

            <label for="password">Password</label>
            <input type="password" id="password"
                   name="password" minlength="8" required>

            <button type="submit">Create Employee Account</button>

        </form>

        <p class="note">Authorized employee access only.</p>

        <?php if ($user['role'] === 'employee'): ?>
            <a href="EmployeeDashboard.php">Back to Dashboard</a>
        <?php else: ?>
            <a href="Account.php">Back to Account</a>
        <?php endif; ?>


        
    </section>

</main>

<footer>
    <p>&copy; 2026 Fishy Business</p>
</footer>

</body>
</html>
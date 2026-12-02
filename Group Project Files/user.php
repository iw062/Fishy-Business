<?php
session_start();

require_once __DIR__ . "/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT role FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

if (!$user || $user["role"] !== "admin") {
    http_response_code(403);
    exit("Access denied. Administrator access only.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $selected_id = (int)($_POST["user_id"] ?? 0);
    $action = $_POST["action"] ?? "";
    $role = $_POST["role"] ?? "";

    if ($selected_id <= 0) {

        $message = "Invalid user.";

    } elseif ($selected_id === (int)$user_id) {

        $message = "You cannot modify your own account.";

    } else {

        try {

            if ($action === "update") {

                if ($role === "admin" || $role === "employee" || $role === "customer") {

                    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE user_id = ?");
                    $stmt->bind_param("si", $role, $selected_id);
                    $stmt->execute();
                    $stmt->close();

                    $message = "User role updated successfully.";

                } else {

                    $message = "Invalid user role.";

                }

            } elseif ($action === "delete") {

                $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ? AND role != 'admin'");
                $stmt->bind_param("i", $selected_id);
                $stmt->execute();

                if ($stmt->affected_rows > 0) {
                    $message = "User deleted successfully.";
                } else {
                    $message = "User could not be deleted.";
                }

                $stmt->close();
            }

        } catch (mysqli_sql_exception $e) {

            $message = "Could not complete the request.";

        }
    }
}

$result = $conn->query("SELECT user_id, username, first_name, last_name, role FROM users ORDER BY user_id");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Management - Fishy Business</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="user.css">
</head>

<body>

<?php require_once __DIR__ . "/header.php"; ?>

<main>

    <div class="page-heading">

        <div>
            <h2>Manage User Accounts</h2>
            <p>View, update, and remove registered users.</p>
        </div>

        <a class="create-button" href="employee.php">
            + Create Employee
        </a>

    </div>

    <?php if ($message !== ""): ?>
        <p class="message">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <section class="user-table">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>

                        <td><?= (int)$row["user_id"] ?></td>

                        <td><?= htmlspecialchars($row["username"]) ?></td>

                        <td><?= htmlspecialchars($row["first_name"]) ?></td>

                        <td><?= htmlspecialchars($row["last_name"]) ?></td>

                        <td><?= htmlspecialchars($row["role"]) ?></td>

                        <td>

                            <?php if ((int)$row["user_id"] === (int)$user_id): ?>

                                Your Account

                            <?php else: ?>

                                <form method="POST">

                                    <input type="hidden" name="user_id"
                                           value="<?= (int)$row["user_id"] ?>">

                                    <select name="role">

                                        <option value="customer"
                                            <?= $row["role"] === "customer" ? "selected" : "" ?>>
                                            Customer
                                        </option>

                                        <option value="employee"
                                            <?= $row["role"] === "employee" ? "selected" : "" ?>>
                                            Employee
                                        </option>

                                        <option value="admin"
                                            <?= $row["role"] === "admin" ? "selected" : "" ?>>
                                            Administrator
                                        </option>

                                    </select>

                                    <button type="submit" name="action"
                                            value="update" class="update-button">
                                        Update
                                    </button>

                                    <?php if ($row["role"] !== "admin"): ?>

                                        <button type="submit" name="action"
                                                value="delete" class="delete-button"
                                                onclick="return confirm('Are you sure you want to delete this user?');">
                                            Delete
                                        </button>

                                    <?php endif; ?>

                                </form>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </section>

    <p class="note">Administrator access only.</p>

    <a class="back-link" href="Account.php">Back to Account</a>

</main>

<footer>
    <p>&copy; 2026 Fishy Business</p>
</footer>

</body>
</html>

<?php
$conn->close();
?>
<?php 
    require_once __DIR__ . '/EmployeeAuth.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .employee-dashboard {
            max-width: 1100px;
            margin: 40px auto;
            padding: 40px;
            text-align: center;
            background-color: #f0f4f8;
            border-radius: 15px;
        }

        .employee-dashboard h1 {
            font-size: 40px;
            color: #1E3A5F;
        }

        .employee-dashboard p {
            font-size: 22px;
            color: #555;
            margin-bottom: 35px;
        }

        .employee-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .employee-options a {
            display: block;
            background-color: #245F96;
            color: white;
            padding: 40px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 22px;
            font-weight: bold;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            transition: 0.2s;
        }

        .employee-options a:hover {
            background-color: #1E3A5F;
            transform: translateY(-5px);
        }

        .employee-options a:last-child {
            background-color: #b94040;
        }

        .employee-options a:last-child:hover {
            background-color: #8b2929;
        }

        @media (max-width: 700px) {
            .employee-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    
<?php include 'header.php'; ?>



<main class = "employee-dashboard">

    <h1>Employee Dashboard</h1>
    <p> Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

        <div class = "employee-options">

        <a href="AddProduct.php">Add New Product</a>
        <a href="ModifyProduct.php">Modify Existing Product</a>
        <a href="RemoveProduct.php">Remove Product</a>
        <a href="employee.php">Create Employee Account</a>
        <a href="FishProducts.php">Show All Products</a>
        <a href="Account.php">Show Employee Profile</a>

        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <a href="user.php">User Management</a>
        <?php endif; ?>

        <a href="logout.php">Logout</a>

        </div>
</main>

</body>
</html>
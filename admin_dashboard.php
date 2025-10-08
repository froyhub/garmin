<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$sqlAdmin = "SELECT * FROM admins WHERE admin_id = ?";
$stmtAdmin = $conn->prepare($sqlAdmin);
$stmtAdmin->bind_param("i", $admin_id);
$stmtAdmin->execute();
$admin = $stmtAdmin->get_result()->fetch_assoc();

$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$totalPayments = $conn->query("SELECT COUNT(*) as total FROM payments")->fetch_assoc()['total'];
$totalRefunds = $conn->query("SELECT COUNT(*) as total FROM refund_requests")->fetch_assoc()['total'];
?>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            background: linear-gradient(135deg, #6a0dad, #9c27b0);
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }

        .dashboard-container {
            max-width: 1100px;
            margin: 50px auto;
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            opacity: 0;
            transform: translateY(50px);
            animation: fadeIn 0.8s ease forwards;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
            font-size: 2rem;
            color: #6a0dad;
        }

        .header p {
            margin: 5px 0 0;
            color: #555;
            font-weight: bold;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: #f5f5f5;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            transition: 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }

        .card h3 {
            margin-bottom: 10px;
            color: #6a0dad;
        }

        .btn-logout {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 20px;
            background: #e91e63;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.4s ease-in-out;
        }

        .btn-logout:hover {
            background: #c2185b;
            transform: scale(1.08);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>Admin Dashboard</h1>
            <p>Welcome, <?= htmlspecialchars($admin['name']) ?></p>
        </div>

        <div class="stats">
            <a href="admin_users.php" class="card">
                <h3>Total Users</h3>
                <p><?= $totalUsers ?></p>
            </a>

            <a href="admin_payments.php" class="card">
                <h3>Total Payments</h3>
                <p><?= $totalPayments ?></p>
            </a>

            <a href="admin_refunds.php" class="card">
                <h3>Total Refunds</h3>
                <p><?= $totalRefunds ?></p>
            </a>
        </div>

        <div style="text-align:center;">
            <a href="admin_logout.php" class="btn-logout">Logout</a>
        </div>
    </div>
</body>
</html>

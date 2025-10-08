<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

$payments = $conn->query("
                        SELECT pay.payment_id, pay.amount, pay.paid_at, u.name AS user_name, u.email
                        FROM payments pay
                        JOIN participants p ON pay.participant_id = p.participant_id
                        JOIN users u ON p.user_id = u.user_id
                        ORDER BY pay.payment_id ASC");

$totalSales = $conn->query("SELECT SUM(amount) AS total_sales FROM payments")->fetch_assoc()['total_sales'];
?>

<html>
    <head>
        <title>Manage Payments</title>
        <link rel="stylesheet" href="assets/css/style.css">
        <style>
            body {
                background: linear-gradient(135deg, #6a0dad, #9c27b0);
                font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                margin: 0;
            }

            .dashboard-container {
                max-width: 1100px;
                margin: 60px auto;
                background: #fff;
                border-radius: 15px;
                padding: 30px;
                box-shadow: 0 8px 25px rgba(0,0,0,0.2);
                animation: fadeIn 0.8s ease forwards;
            }

            h2 {
                text-align: center;
                font-size: 18px;
                margin-bottom: 20px;
                color: #444;
            }

            .total-sales {
                text-align: center;
                font-size: 18px;
                margin-bottom: 20px;
                color: #444;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 15px;
            }

            th, td {
                padding: 12px;
                border-bottom: 1px solid #ddd;
                text-align: center;
            }

            th {
                background: #6a0dad;
                color: white;
            }

            tr:hover {
                background: #f3e5f5;
                transform: scale(1.01);
                transition: 0.3s ease-in-out;
            }

            .btn-back, .btn-logout {
                display: inline-block;
                margin-top: 25px;
                padding: 10px 20px;
                color: white;
                border-radius: 8px;
                text-decoration: none;
                transition: 0.3s ease-in-out;
            }

            .btn-back {
                background: #6a0dad;
            }

            .btn-back:hover {
                background: #8e24aa;
                transform: scale(1.08);
                box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            }

            .btn-logout {
                background: #e91e63;
            }

            .btn-logout:hover {
                background: #c2185b;
                transform: scale(1.08);
                box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            }

            @keyframes fadeIn {
                from{opacity:0; transform: translateY(50px);}
                to{opacity:1; transform: translateY(0);}
            }
        </style>
    </head>
    <body>
        <div class="dashboard-container">
            <h2>Manage Payments</h2>
            <p class="total_sales"><strong>Total Sales : </strong>RM<?= number_format($totalSales, 2) ?></p>

            <table>
                <tr>
                    <th>Payment ID</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Amount</th>
                    <th>Date</th>
                </tr>
                <?php while($row = $payments->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['payment_id'] ?></td>
                        <td><?= htmlspecialchars($row['user_name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= number_format($row['amount'],2) ?></td>
                        <td><?= $row['paid_at'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>

            <div style="text-align: center;">
                <a href="admin_dashboard.php" class="btn-back">Back to Dashboard</a>
                <a href="admin_logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </body>
</html>
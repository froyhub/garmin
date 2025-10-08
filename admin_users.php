<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

$users = $conn->query("SELECT * FROM users ORDER BY user_id ASC");
?>

<html>
    <head>
        <title>Manage Users</title>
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
                opacity: 0;
                transform: translateY(50px);
                animation: fadeIn 0.8s ease forwards;
            }

            h2 {
                text-align: center;
                margin-bottom: 20px;
                color: #6a0dad;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 25px;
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

            .btn-back {
                display: inline-block;
                margin-top: 25px;
                padding: 10px 20px;
                background: #6a0dad;
                color: white;
                border-radius: 8px;
                text-decoration: none;
                transition: 0.3s ease-in-out;
            }

            .btn-back:hover {
                background: #8e24aa;
                transform: scale(1.08);
                box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            }

            .btn-logout {
                display: inline-block;
                margin-top: 25px;
                padding: 10px 20px;
                background: #e91e63;
                color: white;
                border-radius: 8px;
                text-decoration: none;
                transition: 0.3s ease-in-out;
            }

            .btn-logout:hover {
                background: #c2185b;
                transform: scale(1.08);
                box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            }

            @keyframes fadeIn {
                from {opacity:0; transform: translateY(50px);}
                to {opacity:1; transform: translateY(0);}
            }
        </style>
    </head>
    <body>
        <div class="dashboard-container">
            <h2>Manage Users</h2>

            <table>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Password</th>
                </tr>
                <?php while($row = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['user_id'] ?></td>
                        <td><?= htmlspecialchars ($row['name']) ?></td>
                        <td><?= htmlspecialchars ($row['email']) ?></td>
                        <td><?= htmlspecialchars ($row['password']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>

            <div style= "text-align:center;">
                <a href="admin_dashboard.php" class="btn-back">Back to Dashboard</a>
                <a href="admin_logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </body>
</html>
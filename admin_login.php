<?php
session_start();
include '../db.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM admins WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1){
        $admin = $result->fetch_assoc();
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['admin_name'] = $admin['admin_name'];
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password!";
    }
}
?>


<html>
    <head>
        <title>Admin Login</title>
        <link rel="stylesheet" href="assets/css/style.css">
        <style>
            body {
                background: #f7f5fc;
                font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                margin: 0;
                height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .auth-container {
                max-width: 350px;
                width: 100%;
                background: #fff;
                border-radius: 15px;
                padding: 40px;
                box-shadow: 0 8px 25px rgba(0,0,0,0.25);
                text-align: center;
                opacity: 0;
                transform: translateY(50px);
                animation: fadeIn 0.8s ease forwards;
            }

            .auth-container button {
                width: 100%;
                padding: 12px;
                background: #6a0dad;
                color: white;
                border: none;
                border-radius: 8px;
                font-size: 16px;
                font-weight: bold;
                cursor: pointer;
                transition: 0.3s;
                margin-top: 5px;
            }

            .auth-container h2 {
                margin-bottom: 25px;
                color: #6a0dad;
                font-size: 26px;
                font-weight: bold;
                letter-spacing: 1px;
            }

            .auth-container form label {
                display: block;
                margin: 12px 0 6px;
                text-align: center;
                font-weight: 500;
                color: #444;
                font-size: 15px;
            }

            .auth-container form input {
                width: 100%;
                padding: 12px;
                border: 1px solid #ddd;
                border-radius: 8px;
                margin-bottom: 18px;
                transition: all 0.3s;
                font-size: 14px;
            }

            .auth-container form input:focus {
                border-color: #a066d3;
                outline: none;
                box-shadow: 0 0 6px rgba(160, 102, 211, 0.4);
            }

            h2 {
                margin-bottom: 20px;
                color: #6a0dad;
            }

            label {
                display: block;
                margin: 10px 0 5px;
                text-align: left;
                color: #555;
                font-weight: 500;
            }

            input[type="email"], input[type="password"] {
                width: 100%;
                padding: 12px;
                margin-bottom: 15px;
                border-radius: 8px;
                border: 1px solid #ccc;
                outline: none;
                font-size: 14px;
                transition: 0.3s ease;
            }

            input[type="email"]:focus, input[type="password"]:focus {
                border-color: #6a0dad;
                box-shadow: 0 0 5px rgba(106, 13, 173, 0.4);
            }

            button {
                width: 100%;
                padding: 12px;
                background: #6a0dad;
                border: none;
                color: white;
                border-radius: 8px;
                font-size: 16px;
                transition: 0.3s ease;
                cursor: pointer;
            }

            button:hover {
                background: #8e24aa;
                transform: scale(1.05);
                box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            }

            .error {
                color: red;
                margin-bottom: 15px;
            }

            @keyframes fadeIn {
                from {opacity:0; transform: translateY(50px);}
                to {opacity:1; transform: translateY(0);}
            }
        </style>
    </head>
    <body class="auth-body">
        <div class="auth-container">
            <h2>Admin Login</h2>
            <?php if ($error): ?>
                <p class="error"><?= $error ?></p>
            <?php endif; ?>

            <form method="POST" action="">
                <label>Email :</label>
                <input type="email" name="email" required>

                <label>Password :</label>
                <input type="password" name="password" required>

                <button type="submit">Login</button>
            </form>
        </div>
    </body>
</html>

<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (name,email,password) VALUES (?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()){
        echo "<script>alert('Registration successful! Please login.'); window.location='index.php';</script>";
    } else {
        echo "<script>alert ('Email already exists or error saving data!');</script>";
    }
}
?>

<html>
    <head>
        <title>Register - Event Registration</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body class="auth-body">
        <div class="auth-container">
            <h2>Register</h2>
            <form method="POST">
                <label>Username :</label>
                <input type="text" name="name" required><br><br>

                <label>Email :</label>
                <input type="text" name="email" required><br><br>

                <label>Password :</label>
                <input type="password" name="password" required><br><br>

                <button type="submit">Register</button>
            </form>

            <p>Already Registered? <a href="index.php">Login here</a></p>
        </div>
    </body>
</html>

<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$event_id = $_GET['event_id'] ?? null;
if (!$event_id) {
    die("Event not found!");
}

$event = $conn->query("SELECT * FROM events WHERE event_id = '$event_id'")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $ic = $_POST['ic'];
    $user_id = $_SESSION['user_id'];
    $email = $_SESSION['email']; 

    $result = $conn->query("SELECT MAX(bib_number) AS last_bib FROM participants WHERE event_id = $event_id");
    $row = $result->fetch_assoc();
    $nextBib = $row['last_bib'] ? $row['last_bib'] + 1 : 1;

    $sql = "INSERT INTO participants (user_id, event_id, fullname, ic, email, distance, price, bib_number) 
            VALUES (?,?,?,?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "iisssddi", 
        $user_id, 
        $event_id, 
        $fullname, 
        $ic, 
        $email, 
        $event['distance'], 
        $event['price'], 
        $nextBib
    );

    if ($stmt->execute()) {
        $participant_id = $stmt->insert_id;

        echo "<script>
                alert('Details saved! Your Bib Number is $nextBib. Proceed to payment.');
                window.location='payment.php?participant_id=$participant_id&event_id=$event_id';
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<html>
<head>
    <title>Register Event - <?= $event['distance']?>KM</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="auth-body">
    <div class="auth-container">
        <h2>Register for <?= $event['distance'] ?>KM</h2>
        <p><strong>Price: RM<?= $event['price'] ?></strong></p>

        <form method="POST">
            <label>Full Name :</label>
            <input type="text" name="fullname" required>

            <label>IC Number :</label>
            <input type="text" name="ic" required>

            <label>Email :</label>
            <input type="text" value="<?= $_SESSION['email'] ?>" readonly>

            <label>Distance :</label>
            <input type="text" value="<?= $event['distance'] ?> KM" disabled>

            <label>Price :</label>
            <input type="text" value="RM<?= $event['price'] ?>" disabled>

            <button type="submit">Proceed to Payment</button>
        </form>
    </div>
</body>
</html>

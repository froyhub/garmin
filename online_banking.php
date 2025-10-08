<?php
include 'db.php';

if (!isset($_GET['participant_id'])){
    header("Location: dashboard.php");
    exit;
}

$participant_id = $_GET['participant_id'];

$sql = "SELECT p.participant_id, p.fullname, p.ic, p.email, e.distance, e.price
        FROM participants p
        JOIN events e ON p.event_id = e.event_id
        WHERE p.participant_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $participant_id);
$stmt->execute();
$result = $stmt->get_result();
$participant = $result->fetch_assoc();

if (!$participant){
    die("Invalid participant!");
}
?>

<html>
    <head>
        <title>Online Banking Payment</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>

    <body class="auth-body">
        <div class="auth-container">
            <h2>Online Banking Payment</h2>
            <p><b>Name :</b> <?= $participant['fullname'] ?></p>
            <p><b>Distance :</b> <?= $participant['distance'] ?>KM</p>
            <p><b>Amount :</b>RM <?= number_format($participant['price'],2) ?></p>

            <form method="POST" action="process_payment.php">
                <input type="hidden" name="participant_id" value="<?= $participant['participant_id'] ?>">
                <input type="hidden" name="amount" value="<?= $participant['price'] ?>">
                <input type="hidden" name="method" value="Online Banking"><br>

                <button type="submit">Confirm & Pay</button>
            </form><br>
            <a href="dashboard.php"><button type="button">Back to Dashboard</button></a>
        </div>
    </body>
</html>
<?php
session_start();
include 'db.php';

if (!isset($_GET['participant_id'])){
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $participant_id = $_POST['participant_id'];
    $method = $_POST['method'];

    if ($method === "Online Banking") {
        header("Location: online_banking.php?participant_id=$participant_id");
        exit;
    } elseif ($method === "Credit/Debit Card") {
        header("Location: card_payment.php?participant_id=$participant_id");
        exit;
    } elseif ($method === "E-Wallet") {
        header("Location: e-wallet.php?participant_id=$participant_id");
        exit;
    } else {
        echo "<script>alert('Please select a payment method.');</script>";
    }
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
    echo "Invalid participant";
    exit;
}
?>

<html>
    <head>
        <title>Payment - <?= $participant['fullname'] ?></title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>

    <body class="auth-body">
        <div class="auth-container">
            <h2>Payment Confirmation</h2>

            <p><b>Name : </b><?= $participant['fullname'] ?></b></p>
            <p><b>IC : </b><?= $participant['ic'] ?></b></p>
            <p><b>Email : </b><?= $participant['email'] ?></b></p>
            <p><b>Distance : </b><?= $participant ['distance'] ?>KM</b></p>
            <p><b>Price : </b> RM<?= number_format($participant['price'], 2) ?></b></p>

            <form method="POST" action="">
                <input type="hidden" name="participant_id" value="<?= $participant['participant_id'] ?>">
                <input type="hidden" name="amount" value="<?= $participant['price'] ?>">

                <label>Payment Method :</label>
                <select name="method" required>
                    <option value=""> - - Select - - </option>
                    <option value="Online Banking">Online Banking</option>
                    <option value="Credit/Debit Card">Credit/Debit Card</option>
                    <option value="E-Wallet">E-Wallet</option>
                </select><br><br>
                <button type="submit">Confirm & Pay</button>
            </form>
        </div>
    </body>
</html>
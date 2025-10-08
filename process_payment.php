<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $participant_id = $_POST['participant_id'];
    $amount = $_POST['amount'];
    $method = $_POST['method'];

    $sql = "INSERT INTO payments (participant_id, amount, method, paid_at)
            VALUES (?,?,?, NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ids", $participant_id, $amount, $method);

    if ($stmt->execute()){
        $conn->query("UPDATE participants SET status = 'paid' WHERE participant_id = $participant_id");
        $payment_id = $stmt->insert_id;
        echo "<script>alert('Payment successful!'); window.location='receipt.php?payment_id=$payment_id';</script>";
    } else {
        echo "<script>alert(Payment failed. Try again.'); window.location='payment.php?participant_id=$participant_id';</script>";
    }
}
?>
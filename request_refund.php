<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

if (isset($_POST['payment_id'])) {
    $payment_id = intval($_POST['payment_id']);
    $user_id = $_SESSION['user_id'];

    $sql = "SELECT pay.payment_id
            FROM payments pay
            JOIN participants p ON pay.participant_id = p.participant_id
            WHERE pay.payment_id = ? AND p.user_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $payment_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $check = $conn->prepare("SELECT * FROM refund_requests WHERE payment_id=? AND user_id=?");
        $check->bind_param("ii", $payment_id, $user_id);
        $check->execute();
        $exists = $check->get_result();

        if ($exists->num_rows == 0) {
            $insert = $conn->prepare("INSERT INTO refund_requests(user_id, payment_id) VALUES (?, ?)");
            $insert->bind_param("ii", $user_id, $payment_id);

            if ($insert->execute()) {
                $_SESSION['message'] = "Review is being made, please wait patiently until further actions been made.";
            } else {
                $_SESSION['message'] = "Error inserting refund request: " . $insert->error;
            }
        } else {
            $_SESSION['message'] = "You already requested a refund for this payment.";
        }
    } else {
        $_SESSION['message'] = "Invalid request!";
    }
} else {
    $_SESSION['message'] = "No payment ID provided.";
}

header("Location: profile.php");
exit;

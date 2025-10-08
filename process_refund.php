<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

if (!isset($_GET['id']) && isset($_GET['action'])){
    $id = intval ($_GET['id']);
    $action = $_GET['action'];

    if (in_array($action, ['approve', 'reject'])){
        $status = $action === 'approve' ? 'approved' : 'rejected';
        $sql = "UPDATE refund_requests SET status=?, reviewed_at=NOW() WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $status, $id);

        if ($stmt->execute()){
            $_SESSION['msg'] = "Refund request #$id has been $status.";
        } else {
            $_SESSION['msg'] = "Error updating refund request!";
        }
    }
}

header("Location: admin_refunds.php");
exit;
?>
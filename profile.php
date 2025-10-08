<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sqlUser = "SELECT * FROM users WHERE user_id = ?";
$stmtUser = $conn->prepare($sqlUser);
$stmtUser->bind_param("i", $user_id);
$stmtUser->execute();
$user = $stmtUser->get_result()->fetch_assoc();

$sqlPart = "SELECT p.participant_id, p.fullname, p.ic, p.email, p.bib_number,
            e.distance, e.price, pay.payment_id, pay.amount, pay.method, pay.paid_at
            FROM participants p
            JOIN events e ON p.event_id = e.event_id
            LEFT JOIN payments pay ON p.participant_id = pay.participant_id
            WHERE p.user_id = ?";

$stmtPart = $conn->prepare($sqlPart);
$stmtPart->bind_param("i", $user_id);
$stmtPart->execute();
$participants = $stmtPart->get_result();
?>

<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: #e6d7f5;
            font-family: 'Segoe UI', sans-serif;
            color: #333;
            margin: 0;
        }

        .profile-container {
            max-width: 1200px;
            margin: 80px auto;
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

        .user-info {
            margin-bottom: 30px;
            padding: 15px;
            border-radius: 10px;
            background: #f5f5f5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th {
            background: #6a0dad;
            color: #fff;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #6a0dad;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #801187;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(50px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <div class="profile-header">
        <div class="profile-pic">
            <img src="uploads/<?= $user['profile_pic'] ?? 'default.png' ?>" alt="Profile Picture">
        </div>
        <div class="profile-details">
            <form action="upload_profile_pic.php" method="POST" enctype="multipart/form-data" class="upload-form">
                <label for="profileUpload" class="custom-file-upload">Choose Image</label>
                <input id="profileUpload" type="file" name="profile_pic" accept="image/*" required>
                <button type="submit" class="btn-upload">Upload</button>
            </form>
        </div>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
    <div class="alert">
        <?= $_SESSION['message']; ?>
        <?php unset($_SESSION['message']); ?>
    </div>
    <?php endif; ?>


    <div class="profile-container">
        <h2>My Profile</h2>
        <div class="user-info">
            <p><b>Username :</b> <?= htmlspecialchars($user['name']) ?></p><br>
            <p><b>Email    :</b> <?= htmlspecialchars($user['email']) ?></p>
        </div>

        <h3>My Registration</h3>
        <table>
            <tr>
                <th>Participant ID</th>
                <th>Full Name</th>
                <th>IC</th>
                <th>Bib Number</th>
                <th>Distance</th>
                <th>Price</th>
                <th>Payment</th>
                <th>Date Paid</th>
                <th>Receipt</th>
                <th>Refund/Cancel</th>
            </tr>
            <?php while ($row = $participants->fetch_assoc()): ?>
            <tr>
                <td><?= $row['participant_id'] ?></td>
                <td><?= htmlspecialchars($row['fullname']) ?></td>
                <td><?= htmlspecialchars($row['ic']) ?></td>
                <td><?= $row['bib_number'] ?? '-' ?></td>
                <td><?= $row['distance'] ?>KM</td>
                <td>RM<?= number_format($row['price'], 2) ?></td>
                <td><?= $row['amount'] ? 'RM'.number_format($row['amount'], 2).' ('.$row['method'].')' : 'Unpaid' ?></td>
                <td><?= $row['paid_at'] ?? '-' ?></td>
                <td>
                    <?php if ($row['payment_id']): ?>
                        <a href="receipt.php?payment_id=<?= $row['payment_id'] ?>" target="_blank">View Receipt</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($row['payment_id']): ?>
                        <?php
                        $sqlRefund = "SELECT status FROM refund_requests WHERE payment_id=?";
                        $stmtRefund = $conn->prepare($sqlRefund);
                        $stmtRefund->bind_param("i", $row['payment_id']);
                        $stmtRefund->execute();
                        $refundResult = $stmtRefund->get_result()->fetch_assoc();
                        ?>
                        <?php if ($refundResult): ?>
                            <?php if ($refundResult['status'] == 'pending'): ?>
                                <span style="color:orange;">Pending Review</span>
                            <?php elseif ($refundResult['status'] == 'approved'): ?>
                                <span style="color:green;">Approved</span>
                            <?php elseif ($refundResult['status'] == 'rejected'): ?>
                                <span style="color:red;">Rejected</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <form action="request_refund.php" method="POST" onsubmit="return confirm('Are you sure to request refund/cancel?');">
                                <input type="hidden" name="payment_id" value="<?= $row['payment_id'] ?>">
                                <button type="submit" class="btn-back">Request Refund</button>
                            </form>
                        <?php endif; ?>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <a href="dashboard.php" class="btn-back">Back to Dashboard</a>
    </div>
</body>
</html>

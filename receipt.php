<?php
session_start();
include 'db.php';

if (!isset($_GET['payment_id'])){
    header("Location: dashboard.php");
    exit;
}

$payment_id = $_GET['payment_id'];
$sql = "SELECT pay.payment_id, pay.amount, pay.method, pay.paid_at, p.fullname, p.ic, p.bib_number, e.distance
        FROM payments pay
        JOIN participants p ON pay.participant_id = p.participant_id
        JOIN events e ON p.event_id = e.event_id
        WHERE pay.payment_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $payment_id);
$stmt->execute();
$result = $stmt->get_result();
$payment = $result->fetch_assoc();
?>

<html>
    <head>
        <title>Receipt - <?= $payment['fullname'] ?></title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body class="auth-body">
        <div class="auth-container">
            <h2>Payment Receipt</h2>

            <p><b>Receipt No  : </b><?= $payment['payment_id'] ?></p>
            <p><b>Name        : </b><?= $payment['fullname'] ?></p>
            <p><b>IC          : </b><?= $payment['ic'] ?></p>
            <p><b>Distance    : </b><?= $payment ['distance'] ?>KM</p>
            <p><b>Amount Paid : </b>RM<?= number_format($payment['amount'], 2) ?></p>
            <p><b>Method      : </b><?= $payment['method'] ?></p>
            <p><b>Date Paid   : </b><?= $payment['paid_at'] ?></p>
            <p><b>Bib Number  : </b><?= $payment['bib_number'] ?></p>
            <br>
            <a href="dashboard.php"><button>Back to Dashboard</button></a>
            <button onclick="downloadPDF()">Download PDF</button>

            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
            <script>
                function downloadPDF() {
                    const {jsPDF} = window.jspdf;
                    const doc = new jsPDF();

                    doc.setFont("courier", "normal");
                    doc.setFontSize(12);

                    doc.text("Payment Receipt", 10,10);
                    doc.text("Receipt No        : <?= $payment['payment_id'] ?>", 10, 20);
                    doc.text("Name              : <?= $payment['fullname'] ?>", 10, 30);
                    doc.text("IC                : <?= $payment['ic'] ?>", 10, 40);
                    doc.text("Distance          : <?= $payment['distance'] ?>KM", 10, 50);
                    doc.text("Amount Paid       : RM<?= number_format($payment['amount'], 2) ?>", 10, 60);
                    doc.text("Method            : <?= $payment['method'] ?>", 10, 70);
                    doc.text("Date Paid         : <?= $payment['paid_at'] ?>", 10, 80);
                    doc.text("Bib Number        : <?= $payment['bib_number'] ?>", 10, 90);

                    doc.save("Receipt-<?= $payment['fullname'] ?>.pdf");
                }
            </script>
        </div>
    </body>
</html>
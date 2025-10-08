<?php
session_start();
include 'db.php';
$events = $conn->query("SELECT * FROM events");
if (!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}
?>

<html>
    <head>
        <title>Dashboard - Event Registration</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
        <header class="header">
            <div class="container">
                <div class="logo">
                    <a href="about.php" class="logo-link">
                        <img src="assets/img/garmin.jpg" alt="Logo">
                    </a>
                    <h1>Run Asia Series 2025</h1>
                </div>
                <nav>
                    <a href="profile.php">Profile</a>
                    <a href="#events">Events</a>
                    <a href="#tshirts">T-Shirts</a>
                    <a href="index.php">Logout</a>
                </nav>
            </div>
        </header>

        <section class="hero">
            <div class="hero-content">
                <h1>Welcome to Garmin Run Asia Series 2025!</h1><br>
                <p class="event-info">📅 19 October 2025</p>
                <p class="event-info">📍 Dataran Merdeka, Kuala Lumpur</p>
                <p>Select your distance, register and get your race kit!</p>
                <button id="scrollBtn">See Events</button>
            </div>
        </section>

        <section id="events" class="section">
            <h2>Available Distances</h2>
            <div class="cards">
                <div class="card">
                    <h3>5 KM</h3>
                    <p>Intermediate challenge.</p>
                    <p><b>RM65.00</b></p>
                    <a href="register_event.php?event_id=1"><br>
                    <button type="button">Register</button>
                    </a>
                </div>

                <div class="card">
                    <h3>10 KM</h3>
                    <p>For experienced runners.</p>
                    <p><b>RM75.00</b></p>
                    <a href="register_event.php?event_id=2"><br>
                    <button type="button">Register</button>
                    </a>
                </div>

                <div class="card">
                    <h3>21 KM</h3>
                    <p>For trained runners.</p>
                    <p><b>RM85.00</b></p>
                    <a href="register_event.php?event_id=3"><br>
                    <button type="button">Register</button>
                    </a>
                </div>
            </div>
        </section>

        <section id="tshirts" class="section">
            <h2>Event T-Shirts</h2>
            <div class="cards">
                <?php while ($event = $events->fetch_assoc()): ?>
                <div class="card">
                    <img src="assets/img/<?= htmlspecialchars($event['shirt_image']) ?>"
                        alt = ""                        
                        class = "tshirt-thumb"
                        onclick = "openModal('assets/img/<?= htmlspecialchars($event['shirt_image']) ?>')">
                    <p><?= htmlspecialchars($event['distance']) ?>KM Shirt</p>
                </div>
                <?php endwhile; ?>
            </div>
        </section>

        <div id="tshirtModal" class="modal" style="display:none;">
            <span class="close" onclick="closeModal()">&times;</span>
            <img class="modal-content" id="modalImage">
        </div>
        <script src="assets/js/script.js"></script>
    </body>
</html>
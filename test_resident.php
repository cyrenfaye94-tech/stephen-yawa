<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['resident_id'])){
    header("Location: resident_login.php");
    exit();
}

// Get all schedules for this resident's barangay/purok
$resident_id = $_SESSION['resident_id'];
$resident = $conn->query("SELECT * FROM residents WHERE id='$resident_id'")->fetch_assoc();
$barangay = $resident['barangay'];
$purok = $resident['purok'];

$schedules = $conn->query("SELECT * FROM schedules WHERE barangay='$barangay' AND purok='$purok' ORDER BY collection_day ASC");

// Get announcements
$announcements = $conn->query("SELECT * FROM announcements ORDER BY date_posted DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TEST - Resident Dashboard — ECOPING</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
    min-height: 100vh;
}

/* HEADER */
header {
    background: linear-gradient(135deg, #ee5a6f 0%, #f06595 100%);
    color: white;
    padding: 25px 40px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 100;
}

.header-content {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 15px;
}

.user-avatar {
    width: 45px;
    height: 45px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: bold;
    border: 2px solid rgba(255,255,255,0.3);
}

.header-text h1 {
    font-size: 24px;
    margin: 0;
    font-weight: 600;
}

.header-text p {
    font-size: 14px;
    margin: 0;
    opacity: 0.9;
}

.btn {
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: none;
    cursor: pointer;
    background: white;
    color: #ee5a6f;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
}

.container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 20px;
}

.test-banner {
    background: white;
    border-radius: 16px;
    padding: 40px;
    margin-bottom: 25px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    text-align: center;
}

.test-banner h1 {
    color: #ee5a6f;
    font-size: 36px;
    margin-bottom: 20px;
}

.test-banner p {
    font-size: 18px;
    color: #666;
}
</style>
</head>
<body>

<header>
    <div class="header-content">
        <div class="header-left">
            <div class="user-avatar">🎨</div>
            <div class="header-text">
                <h1>TEST PAGE - NEW DESIGN</h1>
                <p>If you see this with PINK/ORANGE colors, the new design is working!</p>
            </div>
        </div>
        <a class="btn" href="resident_logout.php">Logout</a>
    </div>
</header>

<div class="container">
    <div class="test-banner">
        <h1>🎉 SUCCESS!</h1>
        <p>If you can see this pink/orange design, then your browser can load new styles!</p>
        <p style="margin-top: 20px; color: #999;">Now go back and check if resident_dashboard.php was actually saved with the new code.</p>
    </div>
</div>

</body>
</html>
<?php
include 'db_connect.php';
include 'send_email.php';

echo "<h2>Testing Email System</h2>";

// Check if residents exist
$check = $conn->query("SELECT COUNT(*) as count FROM residents");
$count = $check->fetch_assoc()['count'];
echo "<p>Total residents in database: <strong>$count</strong></p>";

if ($count == 0) {
    echo "<p style='color:red;'>❌ No residents found! Add residents first.</p>";
    exit;
}

// Show first resident email
$first = $conn->query("SELECT email, name FROM residents LIMIT 1");
if ($first->num_rows > 0) {
    $r = $first->fetch_assoc();
    echo "<p>Testing with: <strong>" . htmlspecialchars($r['email']) . "</strong></p>";
}

$subject = "Test Email from ECOPING";
$message = "<h1>Test Email</h1><p>This is a test email from ECOPING system.</p>";

echo "<p>Sending email...</p>";

$result = sendEmailToResidents($subject, $message, $conn);

if ($result['success']) {
    echo "<p style='color:green;font-size:20px;'>✅ SUCCESS! " . $result['message'] . "</p>";
} else {
    echo "<p style='color:red;font-size:20px;'>❌ FAILED! " . $result['message'] . "</p>";
    
    if (isset($result['details']) && !empty($result['details'])) {
        echo "<h3>Error Details:</h3>";
        echo "<ul>";
        foreach ($result['details'] as $error) {
            echo "<li style='color:orange;'>" . htmlspecialchars($error) . "</li>";
        }
        echo "</ul>";
    }
}

echo "<hr>";
echo "<p><a href='admin_dashboard.php'>Back to Dashboard</a></p>";
?>

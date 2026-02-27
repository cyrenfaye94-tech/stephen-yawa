<?php
session_start();

echo "<h1>Login Test</h1>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<div style='background:yellow;padding:20px;margin:20px;'>";
    echo "POST RECEIVED!<br>";
    echo "Username: " . (isset($_POST['username']) ? $_POST['username'] : 'NOT SET') . "<br>";
    echo "Password: " . (isset($_POST['password']) ? $_POST['password'] : 'NOT SET') . "<br>";
    
    if (isset($_POST['username']) && $_POST['username'] === 'admin' && 
        isset($_POST['password']) && $_POST['password'] === 'admin1234') {
        echo "<br><strong style='color:green;'>✅ CREDENTIALS MATCH!</strong><br>";
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_username'] = 'admin';
        echo "Session set!<br>";
        echo "<a href='admin_dashboard.php' style='font-size:20px;'>Click here to go to dashboard</a>";
    } else {
        echo "<br><strong style='color:red;'>❌ WRONG CREDENTIALS</strong>";
    }
    echo "</div>";
}
?>

<form method="POST" style="margin:20px;padding:20px;border:2px solid #ccc;">
    <h2>Test Login</h2>
    <input type="text" name="username" value="admin" style="display:block;margin:10px 0;padding:10px;width:300px;"><br>
    <input type="text" name="password" value="admin1234" style="display:block;margin:10px 0;padding:10px;width:300px;"><br>
    <button type="submit" style="padding:10px 20px;background:green;color:white;border:none;cursor:pointer;">TEST LOGIN</button>
</form>
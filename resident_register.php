<?php
session_start();
include 'db_connect.php';
$error = '';
$success = '';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $barangay = $_POST['barangay'];
    $purok = $_POST['purok'];

    $check = $conn->prepare("SELECT * FROM residents WHERE email=?");
    $check->bind_param("s",$email);
    $check->execute();
    $res = $check->get_result();
    if($res->num_rows>0){
        $error = "Email already registered.";
    } else {
        $stmt = $conn->prepare("INSERT INTO residents (name,email,barangay,purok) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss",$name,$email,$barangay,$purok);
        if($stmt->execute()){
            $success = "Registration successful! You can now login.";
        } else {
            $error = "Database error: ".$conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Resident Registration</title>
    <style>
        body { font-family:sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; background:#eef5ef;}
        .container { background:white; padding:30px; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1);}
        input { width:100%; padding:12px; margin-bottom:12px; border-radius:8px; border:1px solid #ccc;}
        button { width:100%; padding:12px; background:#2e8b57; color:white; border:none; border-radius:8px; cursor:pointer;}
        button:hover { background:#256f47;}
        .error { color:red; margin-bottom:10px;}
        .success { color:green; margin-bottom:10px;}
    </style>
</head>
<body>
<div class="container">
    <h2>Resident Registration</h2>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>
    <?php if($success) echo "<div class='success'>$success</div>"; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="barangay" placeholder="Barangay" required>
        <input type="text" name="purok" placeholder="Purok" required>
        <button type="submit" name="register">Register</button>
    </form>
    <p>Already registered? <a href="resident_login.php">Login here</a></p>
</div>
</body>
</html>

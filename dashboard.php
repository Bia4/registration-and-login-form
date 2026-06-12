<?php
session_start();


if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-container">
    <div class="dashboard-card">
        
        <h1>Welcome Back!</h1>
        <p>Hello, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>. You have successfully logged into your system.</p>
        
        <a href="logout.php" class="btn-logout">Log Out</a>
        
    </div>
</div>

</body>
</html>
<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
    <ul>
        <li><a href="profile.php">Update Profile</a></li>
        <li><a href="exam.php">Start Exam</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>

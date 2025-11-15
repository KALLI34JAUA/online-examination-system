<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];
$sql = "SELECT * FROM users WHERE username='$username'";
$res = $conn->query($sql);
$user = $res->fetch_assoc();

if(isset($_POST['update'])){
    $new_password = $_POST['password'];
    $sql = "UPDATE users SET password='$new_password' WHERE username='$username'";
    if($conn->query($sql)){
        $msg = "Password updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Update Profile</h2>
    <form method="POST">
        Username: <b><?php echo $username; ?></b><br>
        New Password: <input type="password" name="password" required><br>
        <input type="submit" name="update" value="Update">
    </form>
    <?php if(isset($msg)) echo "<p style='color:green;'>$msg</p>"; ?>
</body>
</html>

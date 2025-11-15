<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $answers = $_POST['answer'];
    $score = 0;

    foreach($answers as $id => $ans){
        $res = $conn->query("SELECT correct_option FROM questions WHERE id=$id");
        $row = $res->fetch_assoc();
        if($row['correct_option'] == $ans){
            $score++;
        }
    }

    echo "<h2>Exam submitted!</h2>";
    echo "<p>Your score: $score</p>";
    echo "<a href='dashboard.php'>Back to Dashboard</a>";
}
?>

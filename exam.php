<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit();
}

// Fetch questions
$sql = "SELECT * FROM questions";
$res = $conn->query($sql);
$questions = $res->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Exam</title>
    <link rel="stylesheet" href="css/style.css">
    <script>
    let timer = 300; // 5 minutes
    function startTimer() {
        let t = setInterval(() => {
            let minutes = Math.floor(timer / 60);
            let seconds = timer % 60;
            document.getElementById('timer').innerHTML = minutes + ":" + seconds;
            timer--;
            if(timer < 0){
                clearInterval(t);
                document.getElementById('examForm').submit();
            }
        }, 1000);
    }
    window.onload = startTimer;
    </script>
</head>
<body>
    <h2>Exam</h2>
    <div id="timer"></div>
    <form method="POST" action="submit_exam.php" id="examForm">
        <?php foreach($questions as $q){ ?>
            <p><?php echo $q['id'].'. '.$q['question']; ?></p>
            <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="A"> <?php echo $q['option_a']; ?><br>
            <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="B"> <?php echo $q['option_b']; ?><br>
            <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="C"> <?php echo $q['option_c']; ?><br>
            <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="D"> <?php echo $q['option_d']; ?><br><hr>
        <?php } ?>
        <input type="submit" value="Submit Exam">
    </form>
</body>
</html>

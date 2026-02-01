<!DOCTYPE html>
<html>
<head>
<title>Quiz Result</title>
<style>
body {font-family: Arial; background:#f8f9fa; text-align:center; margin-top:50px;}
.result-box {
  display:inline-block;
  background:white;
  padding:20px;
  border-radius:6px;
  box-shadow:0 0 6px rgba(0,0,0,0.1);
}
h2 {color:#333;}
a {text-decoration:none; color:#007bff;}
a:hover{text-decoration:underline;}
</style>
</head>
<body>

<?php
$score = 0;

if(isset($_POST['q1']) && $_POST['q1'] == "a") $score++;
if(isset($_POST['q2']) && $_POST['q2'] == "c") $score++;
if(isset($_POST['q3']) && $_POST['q3'] == "b") $score++;
if(isset($_POST['q4']) && $_POST['q4'] == "b") $score++;
if(isset($_POST['q5']) && $_POST['q5'] == "b") $score++;

$total = 5;
?>

<div class="result-box">
  <h2>Your Score: <?php echo $score . " / " . $total; ?></h2>
  <p><?php
    if($score == 5) echo "Excellent! 🎉";
    elseif($score >= 3) echo "Good Job 👍";
    else echo "Keep Practicing! 💪";
  ?></p>
  <a href="index.php">Take Quiz Again</a>
</div>

</body>
</html>

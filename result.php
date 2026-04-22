<?php
$score = 0;

if ($_POST['q1'] == "Java") {
    $score++;
}

if ($_POST['q2'] == "Car") {
    $score++;
}

echo "<h2>Your Score: $score / 2</h2>";
?>
<?php
session_start();
unset($_SESSION['wrong_answers']);
header("Location: review_wrong_answers.php");
exit;
?>

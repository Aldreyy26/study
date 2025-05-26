<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Deck Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<img src="design.webp" class="background-image" alt="background">

<div class="home-container">
    <h2>Deck Management</h2>
    <form action="create_deck.php" method="post" class="form">
        <label for="deck_name">Deck Name:</label>
        <input type="text" name="deck_name" required>

        <input type="submit" value="Create Deck">
    </form>
    <div class="button-container">
        <a href="home.php" class="logout-btn">Back to Home</a>
    </div>
</div>

</body>
</html>

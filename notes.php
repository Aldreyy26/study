<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();

    
}

$conn = new mysqli("localhost", "root", "", "studdybuddy");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST["title"]);
    $content = $conn->real_escape_string($_POST["content"]);
    $imagePath = "";

    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] === UPLOAD_ERR_OK) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileTmpPath = $_FILES["photo"]["tmp_name"];
        $fileName = basename($_FILES["photo"]["name"]);
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $validExtensions = ["jpg", "jpeg", "png", "gif"];
        $maxFileSize = 5 * 1024 * 1024;

        if (in_array($fileExtension, $validExtensions)) {
            if ($_FILES["photo"]["size"] <= $maxFileSize) {
                $newFileName = uniqid("img_", true) . "." . $fileExtension;
                $targetFilePath = $targetDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $targetFilePath)) {
                    $imagePath = $conn->real_escape_string($targetFilePath);
                }
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO notes (user_id, title, content, image_path, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("isss", $user_id, $title, $content, $imagePath);
    $stmt->execute();
    $stmt->close();
    header("Location: notes.php");
    exit();
}


$notes_result = $conn->query("SELECT * FROM notes WHERE user_id = $user_id ORDER BY created_at DESC");

$_SESSION['notes_created'] = ($_SESSION['notes_created'] ?? 0) + 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notes - StudyBuddy</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background-color: #141414;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 20px;
        }

        .home-container {
            background-color: #222;
            padding: 30px;
            border-radius: 10px;
            max-width: 800px;
            width: 100%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        }

        h2 {
            font-size: 28px;
            margin-bottom: 20px;
            color: #2196f3;
            text-align: center;
        }

        .form label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form input[type="text"],
        .form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #444;
            border-radius: 5px;
            font-size: 14px;
            background-color: #333;
            color: #fff;
        }

        .form input[type="file"] {
            display: none;
        }

        .custom-file-label {
            display: inline-block;
            padding: 7px 12px;
            background: linear-gradient(90deg, #fff, #222);
            color: #111;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 15px;
            transition: background 0.3s, color 0.3s;
            border: none;
        }

        .custom-file-label:hover {
            background: linear-gradient(90deg, #2196f3, #e50914);
            color: #fff;
        }

        #file-chosen {
            margin-left: 12px;
            color: #b3b3b3;
            font-size: 14px;
            font-style: italic;
        }

        .form input[type="submit"] {
            width: 100%;
            background: linear-gradient(90deg, #2196f3, #0d47a1);
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .form input[type="submit"]:hover {
            background: linear-gradient(90deg, #1565c0, #1976d2);
        }

        .note {
            background-color: #333;
            border-left: 4px solid #2196f3;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .note h3 {
            margin: 0 0 10px;
            color: #2196f3;
            font-size: 18px;
        }

        .note p {
            margin: 0;
            font-size: 14px;
            line-height: 1.5;
            color: #ddd;
        }

        .note time {
            display: block;
            margin-top: 10px;
            font-size: 12px;
            color: #999;
        }

        .note img {
            max-width: 100%;
            margin-top: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.4);
        }

        .note-actions {
            margin-top: 10px;
        }

        .note-actions a {
            color: #fff;
            text-decoration: none;
            margin-right: 15px;
        }

        .note-actions a:hover {
            color: #ddd;
        }

        .button-container {
            text-align: center;
            margin-top: 20px;
        }

        .logout-btn {
            background: linear-gradient(90deg, #2196f3, #e50914);
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
            transition: background 0.3s ease;
            border: none;
        }

        .logout-btn:hover {
            background: linear-gradient(90deg, #1565c0, #b20710);
        }
    </style>
</head>
<body>

<div class="home-container">
    <h2>📓 Write Your Note</h2>
    <form action="notes.php" method="post" class="form" enctype="multipart/form-data">
        <label for="title">Note Title:</label>
        <input type="text" name="title" required>

        <label for="content">Note Content:</label>
        <textarea name="content" rows="6" placeholder="Start writing your thoughts here..." required></textarea>

        <label for="photo">Add Photo:</label>
        <input type="file" name="photo" id="photo" accept="image/*" hidden>
        <label class="custom-file-label" for="photo">Choose File</label>
        <span id="file-chosen">No file chosen</span>

        <input type="submit" value="Save Note">
    </form>

    <h2 style="margin-top: 30px;">🗒️ Your Notes</h2>
    <?php if ($notes_result->num_rows > 0): ?>
        <?php while ($note = $notes_result->fetch_assoc()): ?>
            <div class="note">
                <h3><?= htmlspecialchars($note["title"]) ?></h3>
                <p><?= nl2br(htmlspecialchars($note["content"])) ?></p>
                <time><?= date("F j, Y g:i A", strtotime($note["created_at"])) ?></time>
                <?php if (!empty($note["image_path"])): ?>
                    <img src="<?= htmlspecialchars($note["image_path"]) ?>" alt="Note Photo">
                <?php endif; ?>
                <div class="note-actions">
                    <a href="delete_note.php?id=<?= $note['id'] ?>" onclick="return confirm('Are you sure you want to delete this note?');">🗑️ Delete</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align: center;">You don't have any notes yet.</p>
    <?php endif; ?>

    <div class="button-container">
        <a href="home.php" class="logout-btn">Back to Home</a>
    </div>
</div>

<script>
const fileInput = document.getElementById('photo');
const fileChosen = document.getElementById('file-chosen');

fileInput.addEventListener('change', function(){
    fileChosen.textContent = this.files[0] ? this.files[0].name : "No file chosen";
});
</script>

</body>
</html>

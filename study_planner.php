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

// Add reminder
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["remind_datetime"])) {
    $remind_datetime = $conn->real_escape_string($_POST["remind_datetime"]);
    $stmt = $conn->prepare("INSERT INTO study_reminders (user_id, remind_datetime) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $remind_datetime);
    $stmt->execute();
    $stmt->close();
    header("Location: study_planner.php");
    exit();
}

// Delete reminder
if (isset($_GET["delete_id"])) {
    $delete_id = intval($_GET["delete_id"]);
    $stmt = $conn->prepare("DELETE FROM study_reminders WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $delete_id, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: study_planner.php");
    exit();
}

// Get reminders
$result = $conn->query("SELECT * FROM study_reminders WHERE user_id = $user_id ORDER BY remind_datetime ASC");
$reminders = [];
while ($row = $result->fetch_assoc()) {
    $reminders[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Study Planner & Reminders - StudyBuddy</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            background: linear-gradient(to right, #1f1c2c, #928dab);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            color: #f1f1f1;
            display: flex;
            justify-content: center;
            padding: 50px 20px;
            min-height: 100vh;
        }
        .container {
            background: #2b2e4a;
            padding: 30px 40px;
            border-radius: 16px;
            box-shadow: 0 0 25px rgba(255, 255, 255, 0.1);
            max-width: 700px;
            width: 100%;
            position: relative;
        }
        .notification-bell {
            position: absolute;
            top: 20px;
            right: 25px;
            cursor: pointer;
        }
        .notification-bell img {
            width: 28px;
            height: 28px;
        }
        .notification-count {
            position: absolute;
            top: 12px;
            right: 20px;
            background: red;
            color: white;
            font-size: 12px;
            border-radius: 50%;
            padding: 3px 6px;
            font-weight: bold;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #fddb3a;
            font-size: 28px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 30px;
        }
        label {
            font-weight: 600;
        }
        input[type="datetime-local"] {
            padding: 12px;
            border-radius: 8px;
            border: none;
            background: #fff;
            color: #000;
            font-size: 16px;
        }
        input[type="submit"] {
            background: linear-gradient(90deg, #43cea2, #185a9d);
            border: none;
            padding: 12px;
            color: white;
            font-weight: bold;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        input[type="submit"]:hover {
            transform: scale(1.03);
        }
        .reminder-list {
            list-style: none;
            padding: 0;
            max-height: 400px;
            overflow-y: auto;
        }
        .reminder-list li {
            background: #1b1f3b;
            padding: 15px 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.08);
        }
        .date-time {
            font-weight: bold;
            color: #ffd369;
        }
        .delete-btn {
            background: #ff4b5c;
            border: none;
            padding: 8px 14px;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        .delete-btn:hover {
            background: #c0392b;
        }
        .back-home {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #90caf9;
            font-weight: 600;
            text-decoration: none;
        }
        .back-home:hover {
            color: #fff;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Notification bell -->
    <div class="notification-bell" onclick="alert('🔔 You have upcoming reminders within 1 hour!')">
        <img src="https://cdn-icons-png.flaticon.com/512/1827/1827392.png" alt="Bell Icon">
        <div id="notifCount" class="notification-count" style="display:none;">0</div>
    </div>

    <h1>📅 Study Planner & Reminders</h1>
    <form method="POST">
        <label for="remind_datetime">📆 Set Reminder Date & Time</label>
        <input type="datetime-local" name="remind_datetime" id="remind_datetime" required min="<?= date('Y-m-d\TH:i') ?>">
        <input type="submit" value="Add Reminder">
    </form>

    <ul class="reminder-list">
        <?php if (count($reminders) > 0): ?>
            <?php foreach ($reminders as $row): ?>
                <li class="reminder" data-time="<?= htmlspecialchars($row["remind_datetime"]) ?>">
                    <span class="date-time"><?= date("F j, Y - g:i A", strtotime($row["remind_datetime"])) ?></span>
                    <form method="GET" style="margin:0;">
                        <input type="hidden" name="delete_id" value="<?= $row["id"] ?>">
                        <button class="delete-btn" onclick="return confirm('Are you sure to delete this reminder?')">Delete</button>
                    </form>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li style="text-align:center; color:#aaa;">No reminders set. Start planning!</li>
        <?php endif; ?>
    </ul>

    <a href="home.php" class="back-home">← Back to Home</a>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    if (Notification.permission !== "granted" && Notification.permission !== "denied") {
        Notification.requestPermission();
    }

    const reminders = document.querySelectorAll(".reminder");
    const now = new Date();
    let upcomingCount = 0;
reminders.forEach(reminder => {
    const reminderTime = new Date(reminder.dataset.time);
    const timeDiff = reminderTime - now;
    const notifyBefore = 60000; // 1 minute before

    if (timeDiff > 0 && timeDiff <= 3600000) {
        upcomingCount++;
    }

    // Notify 1 minute before
    if (timeDiff > notifyBefore) {
        setTimeout(() => {
            if (Notification.permission === "granted") {
                new Notification("⏰ Upcoming Study Reminder", {
                    body: "📚 Your study session starts in 1 minute at " + reminderTime.toLocaleTimeString(),
                    icon: "https://cdn-icons-png.flaticon.com/512/1827/1827349.png"
                });
            }
        }, timeDiff - notifyBefore);
    }

    // Notify exactly at scheduled time
    if (timeDiff > 0) {
        setTimeout(() => {
            if (Notification.permission === "granted") {
                new Notification("📖 It's Time to Study!", {
                    body: "✨ Your scheduled session starts now: " + reminderTime.toLocaleTimeString(),
                    icon: "https://cdn-icons-png.flaticon.com/512/1827/1827392.png"
                });
            }
        }, timeDiff);
    }
});
;

    if (upcomingCount > 0) {        
        const notifCount = document.getElementById("notifCount");
        notifCount.innerText = upcomingCount;
        notifCount.style.display = "block";
    }

    setInterval(() => {
        document.getElementById('remind_datetime').min = new Date().toISOString().slice(0, 16);
    }, 30000);
});

if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('service-worker.js').then(reg => {
        const reminders = document.querySelectorAll(".reminder");

        reminders.forEach(reminder => {
            const reminderTime = new Date(reminder.dataset.time);
            const timeDiff = reminderTime - new Date();

            if (timeDiff > 0) {
                reg.active?.postMessage({
                    title: "⏰ Study Reminder",
                    body: "📚 Your study session starts at " + reminderTime.toLocaleString(),
                    icon: "https://cdn-icons-png.flaticon.com/512/1827/1827349.png",
                    time: reminderTime.toISOString()
                });
            }
        });
    }).catch(err => {
        console.error("Service worker registration failed:", err);
    });
}

</script>
</body>
</html>

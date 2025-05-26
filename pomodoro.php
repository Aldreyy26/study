<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();

}
$_SESSION['pomodoro_sessions'] = ($_SESSION['pomodoro_sessions'] ?? 0) + 1;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pomodoro Timer</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #141414; /* Dark background */
            color: #fff;
            display: flex;
            height: 100vh;
            margin: 0;
        }

        .sidebar {
            width: 250px;
            background-color: #222; /* Dark sidebar background */
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.5);
            overflow-y: auto;
        }

        .sidebar h3 {
            color: #2196f3; /* Blue */
            margin-bottom: 15px;
            font-size: 18px;
        }

        .schedule-item {
            margin-bottom: 10px;
            font-size: 14px;
            color: #ddd;
        }

        .schedule-item span {
            display: block;
            font-size: 12px;
            color: #999;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .pomodoro-container {
            background: rgba(0, 0, 0, 0.6);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.4);
        }

        .timer {
            font-size: 80px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .controls button {
            padding: 12px 25px;
            margin: 0 10px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            background: linear-gradient(90deg, #2196f3, #0d47a1); /* Blue gradient */
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        .controls button:hover {
            background: linear-gradient(90deg, #1565c0, #1976d2); /* Slightly different blue gradient */
        }

        .back-btn {
            margin-top: 25px;
            display: inline-block;
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 20px;
            background: linear-gradient(90deg, #2196f3, #e50914); /* Blue and Red gradient */
            border-radius: 8px;
            transition: 0.3s;
            border: none;
        }

        .back-btn:hover {
            background: linear-gradient(90deg, #1565c0, #b20710); /* Slightly different blue and red gradient */
            color: #fff;
        }

        /* Modal Styles */
        .modal {
            display: none; /* Hidden by default */
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8); /* Black with opacity */
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #222;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            color: #fff;
            width: 80%;
            max-width: 400px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
        }

        .modal-content h2 {
            margin: 0 0 15px;
        }

        .modal-content input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #444;
            border-radius: 5px;
            font-size: 16px;
            background-color: #333;
            color: #fff;
        }

        .modal-content button {
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            background: linear-gradient(90deg, #2196f3, #0d47a1); /* Blue gradient */
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        .modal-content button:hover {
            background: linear-gradient(90deg, #1565c0, #1976d2); /* Slightly different blue gradient */
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>Recent Schedule</h3>
    <div id="scheduleList">
        <!-- Recent start and stop times will be displayed here -->
    </div>
</div>

<div class="main-content">
    <div class="pomodoro-container">
        <div class="timer" id="timer">25:00</div>
        <div class="controls">
            <button onclick="startTimer()">Start</button>
            <button onclick="stopTimer()">Stop</button>
            <button onclick="resetTimer()">Reset</button>
            <button onclick="openSetTimerModal()">Set Timer</button>
        </div>
        <a href="home.php" class="back-btn">Back to Home</a>
    </div>
</div>

<!-- Modal for Set Timer -->
<div id="setTimerModal" class="modal">
    <div class="modal-content">
        <h2>Set Timer</h2>
        <input type="number" id="timerInput" placeholder="Enter minutes" min="1">
        <button onclick="setTimer()">Set</button>
        <button onclick="closeSetTimerModal()">Cancel</button>
    </div>
</div>

<audio id="alarmSound" src="alarm.mp3" preload="auto"></audio>

<script>
    let timer;
    let running = false;
    const defaultTime = 1500;
    const display = document.getElementById("timer");
    const alarm = document.getElementById("alarmSound");
    const scheduleList = document.getElementById("scheduleList");

    function updateDisplay(seconds) {
        const m = Math.floor(seconds / 60).toString().padStart(2, "0");
        const s = (seconds % 60).toString().padStart(2, "0");
        display.textContent = `${m}:${s}`;
    }

    function getRemainingTime() {
        const remaining = localStorage.getItem("pomodoroRemainingTime");
        return remaining ? parseInt(remaining) : defaultTime;
    }

    function addSchedule(action) {
        const now = new Date();
        const dateString = now.toLocaleDateString([], { year: 'numeric', month: 'short', day: 'numeric' });
        const timeString = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        const scheduleItem = document.createElement("div");
        scheduleItem.className = "schedule-item";
        scheduleItem.innerHTML = `<strong>${action}</strong> <span>${dateString} ${timeString}</span>`;
        scheduleList.prepend(scheduleItem); // Add the new item to the top of the list
    }

    function startTimer() {
        if (running) return;

        addSchedule("Started");
        let remaining = getRemainingTime();
        const endTime = new Date().getTime() + remaining * 1000;
        localStorage.setItem("pomodoroEndTime", endTime);
        localStorage.setItem("pomodoroRunning", "true");

        running = true;

        timer = setInterval(() => {
            const now = new Date().getTime();
            let secondsLeft = Math.floor((endTime - now) / 1000);
            if (secondsLeft < 0) secondsLeft = 0;

            updateDisplay(secondsLeft);
            localStorage.setItem("pomodoroRemainingTime", secondsLeft);

            if (secondsLeft <= 0) {
                clearInterval(timer);
                alarm.play();
                localStorage.removeItem("pomodoroRunning");
                localStorage.removeItem("pomodoroRemainingTime");
                localStorage.removeItem("pomodoroEndTime");
                localStorage.removeItem("pomodoroTimerID");
                running = false;
            }
        }, 1000);

        // Store the timer ID in localStorage
        localStorage.setItem("pomodoroTimerID", timer);
    }

    function stopTimer() {
        if (!running) return;

        addSchedule("Stopped");
        clearInterval(timer);
        running = false;
        localStorage.setItem("pomodoroRunning", "false");
        localStorage.removeItem("pomodoroTimerID");
    }

    function resetTimer() {
        clearInterval(timer);
        running = false;
        updateDisplay(defaultTime);
        localStorage.removeItem("pomodoroEndTime");
        localStorage.removeItem("pomodoroRemainingTime");
        localStorage.removeItem("pomodoroRunning");
        localStorage.removeItem("pomodoroTimerID");
    }

    function openSetTimerModal() {
        document.getElementById("setTimerModal").style.display = "flex";
    }

    function closeSetTimerModal() {
        document.getElementById("setTimerModal").style.display = "none";
    }

    function setTimer() {
        const minutes = document.getElementById("timerInput").value;
        if (minutes !== "" && !isNaN(minutes) && minutes > 0) {
            const newTime = parseInt(minutes) * 60;
            clearInterval(timer);
            running = false;
            updateDisplay(newTime);
            localStorage.setItem("pomodoroRemainingTime", newTime);
            localStorage.removeItem("pomodoroEndTime");
            localStorage.removeItem("pomodoroRunning");
            localStorage.removeItem("pomodoroTimerID");
            closeSetTimerModal();
        } else {
            alert("Please enter a valid number of minutes.");
        }
    }

    // Restore timer state when page loads
    window.onload = () => {
        const runningFlag = localStorage.getItem("pomodoroRunning");
        const remaining = getRemainingTime();
        const endTime = localStorage.getItem("pomodoroEndTime");
        
        if (runningFlag === "true" && endTime) {
            const now = new Date().getTime();
            let secondsLeft = Math.floor((endTime - now) / 1000);
            if (secondsLeft > 0) {
                running = true;
                updateDisplay(secondsLeft);
                
                timer = setInterval(() => {
                    const now = new Date().getTime();
                    let secondsLeft = Math.floor((endTime - now) / 1000);
                    if (secondsLeft < 0) secondsLeft = 0;

                    updateDisplay(secondsLeft);
                    localStorage.setItem("pomodoroRemainingTime", secondsLeft);

                    if (secondsLeft <= 0) {
                        clearInterval(timer);
                        alarm.play();
                        localStorage.removeItem("pomodoroRunning");
                        localStorage.removeItem("pomodoroRemainingTime");
                        localStorage.removeItem("pomodoroEndTime");
                        localStorage.removeItem("pomodoroTimerID");
                        running = false;
                    }
                }, 1000);
            } else {
                // Timer has expired while page was away
                alarm.play();
                localStorage.removeItem("pomodoroRunning");
                localStorage.removeItem("pomodoroRemainingTime");
                localStorage.removeItem("pomodoroEndTime");
                localStorage.removeItem("pomodoroTimerID");
                running = false;
            }
        } else {
            updateDisplay(remaining);
        }
    };

    // Clean up timer when navigating away
    window.onbeforeunload = () => {
        if (running) {
            const remaining = getRemainingTime();
            const endTime = new Date().getTime() + remaining * 1000;
            localStorage.setItem("pomodoroEndTime", endTime);
            localStorage.setItem("pomodoroRunning", "true");
        }
    };
</script>

</body>
</html>

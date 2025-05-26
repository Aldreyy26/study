<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}


$flashcards = 
[
    ["question" => "What is the first step when a computer fails to power on?", "choices" => ["Replace the motherboard", "Check the power cable", "Format the hard drive", "Install a new OS"], "answer" => "B"],
    ["question" => "What does POST stand for in PC troubleshooting?", "choices" => ["Power On Self Test", "Primary Output Signal Test", "Peripheral Output System Test", "Processor Overload Signal Timing"], "answer" => "A"],
    ["question" => "Which component is most likely faulty if your computer beeps several times during startup?", "choices" => ["Monitor", "RAM", "Hard Drive", "CPU Fan"], "answer" => "B"],
    ["question" => "What should you do if your monitor displays 'No Signal'?", "choices" => ["Restart the computer", "Check video cable connection", "Reinstall Windows", "Replace the mouse"], "answer" => "B"],
    ["question" => "What could cause a computer to freeze randomly?", "choices" => ["Loose monitor cable", "Overheating", "Wrong mouse driver", "Full Recycle Bin"], "answer" => "B"],
    ["question" => "Which tool do you use to test RAM for errors?", "choices" => ["CHKDSK", "MemTest86", "Disk Cleanup", "Task Manager"], "answer" => "B"],
    ["question" => "What is the likely cause if your PC restarts without warning?", "choices" => ["Outdated mouse", "Power supply issue", "Printer error", "Keyboard stuck"], "answer" => "B"],
    ["question" => "Which Windows utility can fix corrupted system files?", "choices" => ["msconfig", "sfc /scannow", "dxdiag", "defrag"], "answer" => "B"],
    ["question" => "Which device should you check if you hear a loud clicking noise from your PC?", "choices" => ["Monitor", "Hard Drive", "Keyboard", "RAM"], "answer" => "B"],
    ["question" => "What is a blue screen of death (BSOD)?", "choices" => ["A hardware test", "A Windows stop error", "A monitor failure", "A BIOS update"], "answer" => "B"],
    ["question" => "If a USB device is not recognized, what is a basic first step?", "choices" => ["Replace the hard drive", "Try a different USB port", "Format the computer", "Change monitor settings"], "answer" => "B"],
    ["question" => "What is the best way to check CPU temperature?", "choices" => ["Feel with your hand", "Use BIOS/UEFI or monitoring software", "Check the display settings", "Use Disk Management"], "answer" => "B"],
    ["question" => "Your PC is running slow. Which tool helps identify resource-heavy processes?", "choices" => ["Device Manager", "Task Manager", "File Explorer", "Paint"], "answer" => "B"],
    ["question" => "What might cause a 'Missing Operating System' error?", "choices" => ["Loose RAM", "No bootable disk", "Printer offline", "Bad USB port"], "answer" => "B"],
    ["question" => "If your computer overheats and shuts down, what should you check?", "choices" => ["Mouse driver", "Cooling fans and vents", "Wallpaper", "Recycle Bin"], "answer" => "B"],
    ["question" => "Which component should you check if you see artifacts on the screen during gaming?", "choices" => ["Sound card", "Graphics card", "Power supply", "Network card"], "answer" => "B"],
    ["question" => "What is a symptom of a failing power supply?", "choices" => ["Unusual noises from monitor", "Random reboots or not powering up", "Sticky keys", "Mouse lag"], "answer" => "B"],
    ["question" => "Your system clock keeps resetting. What is the likely cause?", "choices" => ["BIOS battery failure", "RAM issue", "Hard drive error", "Monitor settings"], "answer" => "A"],
    ["question" => "What is the purpose of Safe Mode?", "choices" => ["Increase performance", "Load Windows with minimal drivers", "Update BIOS", "Run games faster"], "answer" => "B"],
    ["question" => "Which key is often pressed to enter BIOS/UEFI setup?", "choices" => ["F1", "F2", "F8", "F12"], "answer" => "B"],
    ["question" => "What should you suspect if a PC makes no sound at all?", "choices" => ["Defective monitor", "Disconnected or faulty speakers", "Full hard drive", "Low RAM"], "answer" => "B"],
    ["question" => "What is the likely result of a dead CMOS battery?", "choices" => ["No video output", "Loss of BIOS settings", "No mouse movement", "System overheating"], "answer" => "B"],
    ["question" => "Which component can cause a 'Disk Boot Failure' error?", "choices" => ["RAM", "Hard Drive", "Graphics Card", "Monitor"], "answer" => "B"],
    ["question" => "What is the function of 'CHKDSK'?", "choices" => ["Check disk for errors", "Check CPU speed", "Check BIOS version", "Check RAM"], "answer" => "A"],
    ["question" => "Which issue can outdated drivers cause?", "choices" => ["Faster performance", "Hardware malfunctions", "Improved battery life", "More storage"], "answer" => "B"],
    ["question" => "What is a symptom of a failing hard drive?", "choices" => ["Frequent crashes and slow access", "Fast boot times", "Louder speakers", "Smooth graphics"], "answer" => "A"],
    ["question" => "What should you do if your computer won't connect to Wi-Fi?", "choices" => ["Reinstall Windows", "Check network adapter and drivers", "Change wallpaper", "Upgrade RAM"], "answer" => "B"],
    ["question" => "What is a common cause of a keyboard not working?", "choices" => ["Outdated monitor", "Disconnected or faulty cable", "No antivirus", "Dirty screen"], "answer" => "B"],
    ["question" => "If your mouse is erratic, what's a simple fix?", "choices" => ["Replace graphics card", "Clean mouse and check battery", "Format hard drive", "Change RAM"], "answer" => "B"],
    ["question" => "What is a 'loopback address' used for in troubleshooting?", "choices" => ["Test local networking", "Test hard drives", "Test monitor", "Test RAM"], "answer" => "A"],
    ["question" => "A PC powers up but no display is shown. What is a likely cause?", "choices" => ["RAM not seated properly", "Virus infection", "Full Recycle Bin", "Overclocked CPU"], "answer" => "A"],
    ["question" => "What can cause a computer to shut down suddenly?", "choices" => ["Printer offline", "Overheating or power issue", "No sound", "Dirty mouse"], "answer" => "B"],
    ["question" => "What should you do first if a software application keeps crashing?", "choices" => ["Reinstall Windows", "Update or reinstall the application", "Replace hard drive", "Change keyboard"], "answer" => "B"],
    ["question" => "What is the function of Windows System Restore?", "choices" => ["Recover deleted files", "Return system to previous state", "Increase RAM", "Uninstall software"], "answer" => "B"],
    ["question" => "Which hardware problem can cause frequent system restarts?", "choices" => ["Loose RAM", "Full Recycle Bin", "Unplugged keyboard", "No antivirus"], "answer" => "A"],
    ["question" => "Which is a possible reason for a PC not booting past BIOS?", "choices" => ["No bootable device detected", "Printer error", "Loose mouse", "Low volume"], "answer" => "A"],
    ["question" => "Which Windows feature allows you to roll back driver updates?", "choices" => ["Task Manager", "Device Manager", "Event Viewer", "Windows Update"], "answer" => "B"],
    ["question" => "A burning smell from your PC is likely caused by?", "choices" => ["Overheating or failing hardware", "Printer offline", "Slow internet", "Bad wallpaper"], "answer" => "A"],
    ["question" => "What does 'Safe Boot' do?", "choices" => ["Installs new drivers", "Starts Windows with minimal drivers", "Cleans registry", "Defragments hard drive"], "answer" => "B"],
    ["question" => "Which component failure can cause 'No Boot Device Found'?", "choices" => ["Mouse", "Hard Drive", "Keyboard", "Monitor"], "answer" => "B"],
    ["question" => "What does 'ping' test in troubleshooting?", "choices" => ["Network connectivity", "Hard drive speed", "Monitor brightness", "RAM capacity"], "answer" => "A"],
    ["question" => "Which problem can a failing GPU cause?", "choices" => ["No sound", "Graphical artifacts and crashes", "Slow internet", "No Wi-Fi"], "answer" => "B"],
    ["question" => "Which component is most likely at fault if your PC emits a series of beeps and doesn't boot?", "choices" => ["RAM", "Monitor", "Hard Drive", "Mouse"], "answer" => "A"],
    ["question" => "What is a common cause of Windows failing to update?", "choices" => ["Network issues", "Keyboard error", "Monitor failure", "Full USB drive"], "answer" => "A"],
    ["question" => "If your PC only boots in Safe Mode, what is likely the issue?", "choices" => ["Driver or software conflict", "Printer offline", "Loose monitor", "Empty Recycle Bin"], "answer" => "A"],
    ["question" => "What could cause a PC to randomly shut down?", "choices" => ["Overheating or power supply failure", "Wrong wallpaper", "No antivirus", "Missing keyboard"], "answer" => "A"],
    ["question" => "What does the Windows Reliability Monitor display?", "choices" => ["System stability and errors", "Disk usage", "Network speed", "RAM size"], "answer" => "A"],
    ["question" => "Which is a step in troubleshooting a slow computer?", "choices" => ["Check for malware", "Change monitor", "Disable keyboard", "Format hard drive"], "answer" => "A"],
    ["question" => "If your speakers emit static noise, what should you check first?", "choices" => ["Cable connections", "Monitor brightness", "RAM", "USB port"], "answer" => "A"],
    ["question" => "What can cause a laptop battery not to charge?", "choices" => ["Bad charger or battery", "Monitor off", "Full disk", "No mouse"], "answer" => "A"],
    ["question" => "What should you do if you spill water on your keyboard?", "choices" => ["Keep using it", "Disconnect and dry thoroughly", "Increase brightness", "Format computer"], "answer" => "B"],
    ["question" => "Which tool checks and repairs disk errors in Windows?", "choices" => ["sfc /scannow", "chkdsk", "defrag", "dxdiag"], "answer" => "B"],
    ["question" => "If your PC fans are loud, what could be the issue?", "choices" => ["Dust buildup", "Full hard drive", "Slow internet", "Monitor color"], "answer" => "A"],
    ["question" => "What can cause a laptop to overheat?", "choices" => ["Blocked air vents", "High volume", "Full Recycle Bin", "Keyboard stuck"], "answer" => "A"],
    ["question" => "Why might your computer's date and time be incorrect every startup?", "choices" => ["Dead CMOS battery", "No antivirus", "Outdated drivers", "Full hard drive"], "answer" => "A"],
    ["question" => "What does a 'SMART error' indicate?", "choices" => ["Hard drive failure", "Printer offline", "Monitor error", "USB not detected"], "answer" => "A"],
    ["question" => "Which key is commonly used to access Windows Advanced Startup options?", "choices" => ["F8", "F1", "F12", "ESC"], "answer" => "A"],
    ["question" => "If your PC emits a burning smell, what should you do?", "choices" => ["Turn off and unplug immediately", "Restart", "Change wallpaper", "Increase volume"], "answer" => "A"],
    ["question" => "What is the likely result of using an incompatible RAM module?", "choices" => ["PC won't boot or will be unstable", "Faster performance", "Better graphics", "No sound"], "answer" => "A"],
    ["question" => "What is the best way to remove malware?", "choices" => ["Use updated antivirus software", "Change monitor", "Increase RAM", "Open Task Manager"], "answer" => "A"],
    ["question" => "What does 'defrag' do to a hard drive?", "choices" => ["Organizes data for faster access", "Deletes files", "Increases RAM", "Formats disk"], "answer" => "A"],
    ["question" => "If your computer is infected with ransomware, what should you do?", "choices" => ["Disconnect from the internet and seek professional help", "Restart", "Update drivers", "Format USB"], "answer" => "A"],
    ["question" => "Which Windows command lists all IP configuration details?", "choices" => ["ipconfig /all", "chkdsk", "defrag", "netstat"], "answer" => "A"],
    ["question" => "What is the likely cause of a 'Disk is full' error?", "choices" => ["Insufficient storage space", "Bad monitor", "Loose keyboard", "No antivirus"], "answer" => "A"],
    ["question" => "What should you do if Windows fails to start?", "choices" => ["Use Startup Repair or System Restore", "Change monitor", "Increase volume", "Replace mouse"], "answer" => "A"],
];

shuffle($flashcards);
$flashcards = array_slice($flashcards, 0, 20); // Show 20 questions per session
$_SESSION['mysql_created'] = ($_SESSION['mysql_created'] ?? 0) + 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flashcard Quiz</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color:rgb(20, 20, 20);
            color: #fff;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #222;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            width: 90%;
            max-width: 550px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        }

        .question-count {
            font-size: 18px;
            margin-bottom: 15px;
            color: #bbb;
            font-weight: bold;
        }

        .flashcard {
            perspective: 1000px;
            width: 100%;
            height: 180px;
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card-inner {
            width: 100%;
            height: 100%;
            transition: transform 0.6s;
            transform-style: preserve-3d;
            position: relative;
        }

        .card-inner.flipped {
            transform: rotateY(180deg);
        }

        .card-front, .card-back {
            position: absolute;
            backface-visibility: hidden;
            background: #333;
            border-radius: 10px;
            padding: 15px;
            font-size: 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            width: 100%;
            box-sizing: border-box;
            transition: background 0.3s, color 0.3s, filter 0.3s;
        }

        .card-front {
            color: #dbeafe;
            font-size: 18px;
            font-weight: 500;
        }

        .card-inner.correct .card-front {
            color: #adcbfa;
            filter: blur(2.5px) brightness(0.8);
        }

        .card-inner.wrong .card-front {
            background: #b34444;
            color: #fff;
        }

        .card-back {
            transform: rotateY(180deg);
            background-color: #444;
            color: #fafafa;
        }

        .card-inner.correct .card-back {
            background: #19b37a;
            color: #fff;
        }
        .card-inner.wrong .card-back {
            background: #b34444;
            color: #fff;
        }

        .choices button {
            display: block;
            width: 100%;
            margin: 8px 0;
            padding: 12px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            background: #003366;
            color: #fff;
            transition: background 0.2s, box-shadow 0.18s;
            box-shadow: 0 2px 8px 0 #233a59cc;
        }

        .choices button:hover:not(:disabled) {
            background: #0956a1;
            color: #fff;
            box-shadow: 0 4px 22px 0 #2196f345;
        }

        .choices button:disabled {
            opacity: 0.8;
            cursor: not-allowed;
            background: #444;
        }

        .choices button.correct {
            background: #19b37a;
            color: #fff;
            box-shadow: 0 0 12px #19b37a66;
        }

        .choices button.wrong {
            background: #b34444;
            color: #fff;
            box-shadow: 0 0 12px #e0565666;
        }

        .next-btn, .back-btn {
            display: inline-block;
            padding: 15px 40px;
            text-decoration: none;
            color: #fff;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
            margin: 6px 4px 0 4px;
            background: #323439;
        }

        .next-btn:hover, .back-btn:hover {
            background: #19b37a;
            color: #fff;
            box-shadow: 0 4px 15px 0 #19b37a33;
        }

        .back-home-btn {
            background: linear-gradient(90deg, #e50914 10%, #2196f3 90%);
            color: #fff;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            padding: 15px 40px;
            margin: 6px 4px 0 4px;
            text-decoration: none;
            font-size: 16px;
            display: inline-block;
            transition: background 0.22s, color 0.22s, box-shadow 0.19s, filter 0.19s;
            box-shadow: 0 1.5px 9px 0 #2196f366;
        }
        .back-home-btn:hover {
            background: linear-gradient(90deg, #b1060f 10%, #1565c0 90%);
            color: #fff;
            box-shadow: 0 4px 15px 0 #2196f359;
            filter: brightness(1.09);
        }

        .score {
            margin-top: 20px;
            font-size: 18px;
            text-align: left;
            color: #19b37a;
        }

        .restart-btn {
            margin-top: 16px;
            padding: 12px 40px;
            border-radius: 8px;
            background: #323439;
            color: #fff;
            font-weight: bold;
            border: none;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.25s, color 0.25s, box-shadow 0.19s;
        }
        .restart-btn:hover {
            background: #19b37a;
            color: #fff;
            box-shadow: 0 4px 13px 0 #19b37a33;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="question-count" id="questionCount">Question 1 of 20</div>

    <div class="flashcard" onclick="flipCard()">
        <div class="card-inner" id="cardInner">
            <div class="card-front" id="questionText">Question</div>
            <div class="card-back" id="answerText">Answer</div>
        </div>
    </div>

    <div class="choices" id="choices"></div>

    <div>
        <button class="back-btn" onclick="prevQuestion()" id="backBtn" style="display:none;">Back</button>
        <button class="next-btn" onclick="nextQuestion()">Next</button>
        <a href="home.php" class="back-home-btn">Back to Home</a>
    </div>

    <div class="score" id="scoreBox" style="display:none;"></div>
    <button class="restart-btn" id="restartBtn" onclick="restartQuiz()" style="display:none;">Restart Quiz</button>
</div>

<script>
    const flashcards = <?= json_encode($flashcards) ?>;
    let current = 0;
    let correct = 0;
    let wrongAnswers = [];
    let lastAnswered = null;

    function renderCard() {
        document.getElementById("questionCount").textContent = `Question ${current + 1} of ${flashcards.length}`;
        document.getElementById("questionText").textContent = flashcards[current].question;
        document.getElementById("answerText").textContent = "Answer: " + flashcards[current].choices[flashcards[current].answer.charCodeAt(0) - 65];
        const cardInner = document.getElementById("cardInner");
        cardInner.classList.remove("flipped", "correct", "wrong");

        setTimeout(() => {
            if(lastAnswered === "correct") cardInner.classList.add("correct");
            else if(lastAnswered === "wrong") cardInner.classList.add("wrong");
            else cardInner.classList.remove("correct", "wrong");
        }, 80);

        const choicesDiv = document.getElementById("choices");
        choicesDiv.innerHTML = "";

        const letters = ["A", "B", "C", "D"];

        flashcards[current].choices.forEach((choice, idx) => {
            const btn = document.createElement("button");
            btn.textContent = `${letters[idx]}. ${choice}`;
            btn.onclick = () => checkAnswer(letters[idx], btn);
            choicesDiv.appendChild(btn);
        });

        document.getElementById("backBtn").style.display = current > 0 ? "inline-block" : "none";
    }

    function checkAnswer(selected, btn) {
        const choicesDiv = document.getElementById("choices");
        const buttons = choicesDiv.querySelectorAll("button");

        let isCorrect = false;
        buttons.forEach((b, idx) => {
            const correctAns = flashcards[current].answer === String.fromCharCode(65 + idx);
            if (selected === String.fromCharCode(65 + idx)) {
                if (correctAns) {
                    b.classList.add("correct");
                    isCorrect = true;
                } else {
                    b.classList.add("wrong");
                }
            }
            if (correctAns) {
                b.classList.add("correct");
            }
            b.disabled = true;
        });

        lastAnswered = isCorrect ? "correct" : "wrong";
        const cardInner = document.getElementById("cardInner");
        cardInner.classList.add(isCorrect ? "correct" : "wrong", "flipped");
        setTimeout(() => {
            cardInner.classList.remove("correct", "wrong");
        }, 1050);

        if (isCorrect) {
            correct++;
        } else {
            wrongAnswers.push({
                question: flashcards[current].question,
                userAnswer: selected,
                correctAnswer: flashcards[current].answer
            });
        }
    }

    function nextQuestion() {
        lastAnswered = null;
        if (current < flashcards.length - 1) {
            current++;
            renderCard();
        } else {
            showScore();
        }
    }

    function prevQuestion() {
        lastAnswered = null;
        if (current > 0) {
            current--;
            renderCard();
        }
    }

    function showScore() {
        document.getElementById("choices").style.display = "none";
        document.getElementById("questionCount").textContent = "Quiz Complete!";
        document.querySelector(".flashcard").style.display = "none";
        document.querySelector(".next-btn").style.display = "none";
        document.getElementById("scoreBox").style.display = "block";
        document.getElementById("restartBtn").style.display = "inline-block";

        let summary = `✅ Score: ${correct} / ${flashcards.length}<br><br>`;
        if (wrongAnswers.length > 0) {
            summary += "<strong>Incorrect Answers:</strong><ul>";
            wrongAnswers.forEach(item => {
                summary += `<li>${item.question}<br>Your Answer: ${item.userAnswer}<br>Correct Answer: ${item.correctAnswer}</li>`;
            });
            summary += "</ul>";
        }

        document.getElementById("scoreBox").innerHTML = summary;
    }

    function restartQuiz() {
        current = 0;
        correct = 0;
        wrongAnswers = [];
        lastAnswered = null;
        document.getElementById("scoreBox").style.display = "none";
        document.getElementById("restartBtn").style.display = "none";
        document.querySelector(".flashcard").style.display = "flex";
        document.getElementById("choices").style.display = "block";
        document.querySelector(".next-btn").style.display = "inline-block";
        renderCard();
    }

    function flipCard() {
        const cardInner = document.getElementById("cardInner");
        cardInner.classList.toggle("flipped");
    }

    renderCard();
</script>

</body>
</html>
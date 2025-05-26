<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}


$flashcards =  [
    ["question" => "What does CPU stand for?", "choices" => ["Central Processing Unit", "Central Printing Unit", "Central Power Unit", "Central Program Unit"], "answer" => "A"],
    ["question" => "What is the main function of RAM?", "choices" => ["Temporary data storage", "Permanent storage", "Power supply", "Display graphics"], "answer" => "A"],
    ["question" => "Which component stores data permanently?", "choices" => ["Hard Drive", "RAM", "CPU", "Cache"], "answer" => "A"],
    ["question" => "What type of device is a keyboard?", "choices" => ["Input", "Output", "Storage", "Processing"], "answer" => "A"],
    ["question" => "What is the main function of the motherboard?", "choices" => ["Connect all hardware components", "Store data", "Display graphics", "Print documents"], "answer" => "A"],
    ["question" => "What does GPU stand for?", "choices" => ["Graphics Processing Unit", "General Processing Unit", "Graphics Power Unit", "General Power Unit"], "answer" => "A"],
    ["question" => "Which component is responsible for cooling the CPU?", "choices" => ["Heat sink/fan", "Graphics card", "RAM", "Power supply"], "answer" => "A"],
    ["question" => "What is the function of the power supply unit (PSU)?", "choices" => ["Convert AC to DC power", "Store data", "Process data", "Connect to the Internet"], "answer" => "A"],
    ["question" => "What type of storage is SSD?", "choices" => ["Solid State Drive", "Soft Storage Device", "System Storage Device", "Secure Storage Device"], "answer" => "A"],
    ["question" => "Which port is commonly used to connect monitors?", "choices" => ["HDMI", "Ethernet", "USB", "Audio jack"], "answer" => "A"],
    ["question" => "Which device is used to input images into a computer?", "choices" => ["Scanner", "Monitor", "Printer", "Speaker"], "answer" => "A"],
    ["question" => "What is BIOS responsible for?", "choices" => ["Startup and hardware initialization", "Internet access", "Printing", "Sound output"], "answer" => "A"],
    ["question" => "Which storage type is fastest?", "choices" => ["SSD", "HDD", "DVD", "Blu-ray"], "answer" => "A"],
    ["question" => "What does HDD stand for?", "choices" => ["Hard Disk Drive", "High Data Drive", "High Density Drive", "Hard Data Disk"], "answer" => "A"],
    ["question" => "Which expansion slot is commonly used for graphics cards?", "choices" => ["PCI Express", "IDE", "SATA", "AGP"], "answer" => "A"],
    ["question" => "What does CMOS battery keep powered?", "choices" => ["BIOS settings and clock", "RAM", "HDD", "CPU"], "answer" => "A"],
    ["question" => "What is the function of cache memory?", "choices" => ["Provide fast data access for CPU", "Store user data", "Power the motherboard", "Display graphics"], "answer" => "A"],
    ["question" => "Which type of memory is volatile?", "choices" => ["RAM", "ROM", "Hard Disk", "SSD"], "answer" => "A"],
    ["question" => "What is an example of an output device?", "choices" => ["Monitor", "Keyboard", "Mouse", "Microphone"], "answer" => "A"],
    ["question" => "What converts digital signals to analog for display?", "choices" => ["Graphics Card", "Sound Card", "Motherboard", "CPU"], "answer" => "A"],
    ["question" => "Which port is used for network cables?", "choices" => ["Ethernet", "HDMI", "VGA", "Audio"], "answer" => "A"],
    ["question" => "Which device allows wireless connection to a network?", "choices" => ["Wi-Fi adapter", "Monitor", "Printer", "Scanner"], "answer" => "A"],
    ["question" => "Which device is used to store backups externally?", "choices" => ["External hard drive", "Monitor", "Keyboard", "CPU"], "answer" => "A"],
    ["question" => "What is the purpose of a surge protector?", "choices" => ["Protect devices from voltage spikes", "Increase Wi-Fi speed", "Boost audio", "Display graphics"], "answer" => "A"],
    ["question" => "Which device outputs audio?", "choices" => ["Speaker", "Keyboard", "Mouse", "Scanner"], "answer" => "A"],
    ["question" => "What is touchpad commonly found on?", "choices" => ["Laptops", "Desktops", "Monitors", "Speakers"], "answer" => "A"],
    ["question" => "Which connector is used for high-speed data transfer?", "choices" => ["USB 3.0", "Ethernet", "VGA", "PS/2"], "answer" => "A"],
    ["question" => "What does RAM stand for?", "choices" => ["Random Access Memory", "Read Access Memory", "Run Access Memory", "Ready Access Memory"], "answer" => "A"],
    ["question" => "Which device allows you to print documents?", "choices" => ["Printer", "Monitor", "Speaker", "Mouse"], "answer" => "A"],
    ["question" => "Which device records sound?", "choices" => ["Microphone", "Speaker", "Monitor", "Printer"], "answer" => "A"],
    ["question" => "What is an example of a pointing device?", "choices" => ["Mouse", "Printer", "Speaker", "Monitor"], "answer" => "A"],
    ["question" => "What does ROM stand for?", "choices" => ["Read Only Memory", "Random Output Memory", "Read Output Monitor", "Ready Only Module"], "answer" => "A"],
    ["question" => "Which type of memory is non-volatile?", "choices" => ["ROM", "RAM", "Cache", "Register"], "answer" => "A"],
    ["question" => "Which device is used for biometric input?", "choices" => ["Fingerprint scanner", "Monitor", "Speaker", "Printer"], "answer" => "A"],
    ["question" => "What is the main function of a sound card?", "choices" => ["Process audio signals", "Display graphics", "Store data", "Boost Wi-Fi"], "answer" => "A"],
    ["question" => "Which device is used for video conferencing?", "choices" => ["Webcam", "Printer", "Speaker", "Monitor"], "answer" => "A"],
    ["question" => "What is the function of a heat sink?", "choices" => ["Dissipate heat", "Boost audio", "Store data", "Process graphics"], "answer" => "A"],
    ["question" => "Which port is commonly used for external storage?", "choices" => ["USB", "VGA", "HDMI", "Ethernet"], "answer" => "A"],
    ["question" => "Which device is used to input handwritten signatures?", "choices" => ["Digitizer/tablet", "Speaker", "Monitor", "Printer"], "answer" => "A"],
    ["question" => "Which hardware component increases processing speed?", "choices" => ["CPU", "Monitor", "Speaker", "Mouse"], "answer" => "A"],
    ["question" => "What is the main use of an uninterruptible power supply (UPS)?", "choices" => ["Provide backup power", "Store data", "Display images", "Output sound"], "answer" => "A"],
    ["question" => "Which device is used to read barcodes?", "choices" => ["Barcode scanner", "Printer", "Speaker", "Monitor"], "answer" => "A"],
    ["question" => "What is the main function of a monitor?", "choices" => ["Display output", "Process input", "Store data", "Provide power"], "answer" => "A"],
    ["question" => "What is the purpose of thermal paste?", "choices" => ["Improve heat transfer between CPU and heat sink", "Store data", "Process graphics", "Boost Wi-Fi"], "answer" => "A"],
    ["question" => "Which type of memory is fastest?", "choices" => ["Cache", "RAM", "ROM", "HDD"], "answer" => "A"],
    ["question" => "What is the function of a fan in a computer?", "choices" => ["Cool components", "Process data", "Store data", "Print documents"], "answer" => "A"],
    ["question" => "What is the purpose of a network card?", "choices" => ["Connect computer to networks", "Store data", "Process graphics", "Print documents"], "answer" => "A"],
    ["question" => "Which device digitizes physical documents?", "choices" => ["Scanner", "Printer", "Monitor", "Speaker"], "answer" => "A"],
    ["question" => "Which port is used for older monitors?", "choices" => ["VGA", "USB", "HDMI", "Ethernet"], "answer" => "A"],
    ["question" => "Which device provides tactile feedback?", "choices" => ["Mouse with vibration", "Printer", "Speaker", "Monitor"], "answer" => "A"],
    ["question" => "What does the term 'hot-swappable' mean?", "choices" => ["Device can be connected/disconnected while powered on", "Device heats up easily", "Device cannot be removed", "Device stores heat"], "answer" => "A"],
    ["question" => "Which device is used to connect to the Internet via telephone lines?", "choices" => ["Modem", "Printer", "Speaker", "Monitor"], "answer" => "A"],
    ["question" => "Which hardware component is essential for booting a PC?", "choices" => ["BIOS/UEFI chip", "Speaker", "Mouse", "Printer"], "answer" => "A"],
    ["question" => "Which device is used to project images onto a screen?", "choices" => ["Projector", "Monitor", "Speaker", "Printer"], "answer" => "A"],
    ["question" => "Which connector is used for audio output?", "choices" => ["3.5mm jack", "HDMI", "VGA", "USB"], "answer" => "A"],
    ["question" => "Which storage device is optical?", "choices" => ["DVD", "HDD", "SSD", "RAM"], "answer" => "A"],
    ["question" => "Which port is commonly used for printers?", "choices" => ["USB", "HDMI", "VGA", "Ethernet"], "answer" => "A"],
    ["question" => "Which device is used for gaming inputs?", "choices" => ["Joystick", "Speaker", "Monitor", "Printer"], "answer" => "A"],
    ["question" => "What is the function of the chipset on a motherboard?", "choices" => ["Manage data flow between CPU, memory, and devices", "Store data", "Display graphics", "Output sound"], "answer" => "A"],
    ["question" => "Which device can backup data over a network?", "choices" => ["NAS", "Monitor", "Speaker", "Printer"], "answer" => "A"],
    ["question" => "Which device is used for video output?", "choices" => ["Monitor", "Keyboard", "Mouse", "Speaker"], "answer" => "A"],
    ["question" => "Which connector is used for wireless headsets?", "choices" => ["Bluetooth", "USB", "VGA", "HDMI"], "answer" => "A"],
    ["question" => "Which hardware component is used for storing the operating system?", "choices" => ["Hard drive/SSD", "RAM", "CPU", "Monitor"], "answer" => "A"],
    ["question" => "Which device is used to take digital photographs?", "choices" => ["Digital camera", "Speaker", "Printer", "Monitor"], "answer" => "A"],
    ["question" => "What is the function of a power button?", "choices" => ["Turn device on/off", "Increase sound", "Display graphics", "Store data"], "answer" => "A"],
];


shuffle($flashcards);
$flashcards = array_slice($flashcards, 0, 20); // Show 20 questions per session
$_SESSION['php_created'] = ($_SESSION['php_created'] ?? 0) + 1;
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
        .card-inner.correct .card-front {
            color: #b8c7e0;
            filter: blur(2.5px) brightness(0.8);
        }
        .card-inner.wrong .card-front {
            background: #b34444;
            color: #fff;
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
    let lastAnswered = null; // "correct" or "wrong" for card color effect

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
<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$flashcards =[
    ["question" => "What does HTML stand for?", "choices" => ["Hyper Text Markup Language", "Home Tool Markup Language", "Hyperlinks and Text Markup Language", "Hyper Tool Multi Language"], "answer" => "A"],
    ["question" => "Which HTML tag is used to define a paragraph?", "choices" => ["<p>", "<para>", "<paragraph>", "<text>"], "answer" => "A"],
    ["question" => "How do you create a hyperlink in HTML?", "choices" => ["<a href='url'>link</a>", "<link url='url'>link</link>", "<a>link</a>", "<url>link</url>"], "answer" => "A"],
    ["question" => "Which HTML element is used for the largest heading?", "choices" => ["<heading>", "<h6>", "<h1>", "<title>"], "answer" => "C"],
    ["question" => "Which attribute is used to provide an alternate text for an image?", "choices" => ["title", "alt", "src", "name"], "answer" => "B"],
    ["question" => "What is the correct HTML element for inserting a line break?", "choices" => ["<break>", "<lb>", "<br>", "<line>"], "answer" => "C"],
    ["question" => "Which HTML tag is used to display a picture?", "choices" => ["<img>", "<image>", "<pic>", "<photo>"], "answer" => "A"],
    ["question" => "How do you add a comment in HTML?", "choices" => ["<!-- comment -->", "// comment", "# comment", "** comment **"], "answer" => "A"],
    ["question" => "Which HTML tag is used to define an internal style sheet?", "choices" => ["<style>", "<css>", "<script>", "<head>"], "answer" => "A"],
    ["question" => "Which HTML tag is used to define a table row?", "choices" => ["<td>", "<tr>", "<th>", "<row>"], "answer" => "B"],
    ["question" => "Which HTML tag is used to define a table cell?", "choices" => ["<td>", "<th>", "<tr>", "<cell>"], "answer" => "A"],
    ["question" => "Which HTML tag is used to create an unordered list?", "choices" => ["<ol>", "<ul>", "<li>", "<list>"], "answer" => "B"],
    ["question" => "Which HTML tag is used to create a numbered list?", "choices" => ["<ol>", "<ul>", "<li>", "<list>"], "answer" => "A"],
    ["question" => "Which tag is used to define a list item?", "choices" => ["<ul>", "<li>", "<ol>", "<item>"], "answer" => "B"],
    ["question" => "Which is the correct HTML for making a text bold?", "choices" => ["<b>Text</b>", "<bold>Text</bold>", "<strong>Text</strong>", "<em>Text</em>"], "answer" => "A"],
    ["question" => "How do you make text italic in HTML?", "choices" => ["<italic>", "<i>", "<em>", "<it>"], "answer" => "B"],
    ["question" => "Which HTML element is used to specify a footer for a document or section?", "choices" => ["<bottom>", "<section>", "<footer>", "<aside>"], "answer" => "C"],
    ["question" => "Which HTML tag is used to define emphasized text?", "choices" => ["<i>", "<em>", "<strong>", "<b>"], "answer" => "B"],
    ["question" => "Which tag is used to create a checkbox in a form?", "choices" => ["<input type='checkbox'>", "<checkbox>", "<check>", "<cb>"], "answer" => "A"],
    ["question" => "How do you create a dropdown list in HTML?", "choices" => ["<dropdown>", "<input type='dropdown'>", "<select>", "<list>"], "answer" => "C"],
    ["question" => "Which tag defines a table header cell?", "choices" => ["<td>", "<th>", "<tr>", "<thead>"], "answer" => "B"],
    ["question" => "What is the default display value of a <div>?", "choices" => ["inline", "block", "inline-block", "none"], "answer" => "B"],
    ["question" => "Which tag is used for inserting an image?", "choices" => ["<img>", "<src>", "<image>", "<picture>"], "answer" => "A"],
    ["question" => "Which doctype is correct for HTML5?", "choices" => ["<!DOCTYPE HTML>", "<!DOCTYPE html5>", "<doctype html>", "<html5>"], "answer" => "A"],
    ["question" => "Which HTML tag is used to define a navigation section?", "choices" => ["<nav>", "<navigation>", "<menu>", "<link>"], "answer" => "A"],
    ["question" => "Which tag is used to create a numbered list?", "choices" => ["<ol>", "<ul>", "<li>", "<list>"], "answer" => "A"],
    ["question" => "Which tag is used to define a hyperlink?", "choices" => ["<a>", "<link>", "<href>", "<url>"], "answer" => "A"],
    ["question" => "Which tag is used to define an unordered list?", "choices" => ["<ul>", "<ol>", "<li>", "<list>"], "answer" => "A"],
    ["question" => "How do you open a link in a new tab?", "choices" => ["<a href='url' new>", "<a href='url' target='_blank'>", "<a href='url' open='new'>", "<a href='url' tab='new'>"], "answer" => "B"],
    ["question" => "Which HTML tag defines the title of a document?", "choices" => ["<meta>", "<title>", "<head>", "<h1>"], "answer" => "B"],
    ["question" => "Which HTML element is used to define important text?", "choices" => ["<b>", "<i>", "<strong>", "<important>"], "answer" => "C"],
    ["question" => "Which tag is used to define a section in a document?", "choices" => ["<section>", "<div>", "<article>", "<main>"], "answer" => "A"],
    ["question" => "How do you create a text input field in a form?", "choices" => ["<input type='text'>", "<textfield>", "<text>", "<input type='textbox'>"], "answer" => "A"],
    ["question" => "Which tag is used to define a form?", "choices" => ["<form>", "<input>", "<fieldset>", "<forms>"], "answer" => "A"],
    ["question" => "Which attribute is used to uniquely identify an element?", "choices" => ["id", "class", "unique", "key"], "answer" => "A"],
    ["question" => "How do you create a radio button?", "choices" => ["<radio>", "<input type='radio'>", "<input radio>", "<radiobutton>"], "answer" => "B"],
    ["question" => "Which attribute is used to provide a tooltip for an element?", "choices" => ["alt", "title", "tooltip", "info"], "answer" => "B"],
    ["question" => "Which tag defines a line break?", "choices" => ["<break>", "<br>", "<lb>", "<line>"], "answer" => "B"],
    ["question" => "Which tag is used to define a table?", "choices" => ["<table>", "<tab>", "<tbl>", "<tb>"], "answer" => "A"],
    ["question" => "How do you insert a comment in HTML?", "choices" => ["<!-- comment -->", "// comment", "# comment", "** comment **"], "answer" => "A"],
    ["question" => "Which tag is used to play audio files?", "choices" => ["<audio>", "<sound>", "<music>", "<voice>"], "answer" => "A"],
    ["question" => "Which HTML tag is used to play video files?", "choices" => ["<video>", "<movie>", "<media>", "<mp4>"], "answer" => "A"],
    ["question" => "Which attribute specifies the URL of an image?", "choices" => ["src", "href", "url", "link"], "answer" => "A"],
    ["question" => "Which tag is used to group block-elements?", "choices" => ["<span>", "<group>", "<div>", "<container>"], "answer" => "C"],
    ["question" => "Which HTML tag is used to group inline-elements?", "choices" => ["<span>", "<inline>", "<div>", "<group>"], "answer" => "A"],
    ["question" => "Which tag creates a horizontal line?", "choices" => ["<line>", "<hr>", "<hline>", "<hl>"], "answer" => "B"],
    ["question" => "How do you define a table header?", "choices" => ["<thead>", "<th>", "<header>", "<td>"], "answer" => "B"],
    ["question" => "Which attribute is required in an <img> tag?", "choices" => ["src", "alt", "title", "id"], "answer" => "A"],
    ["question" => "Which tag is used for emphasized text?", "choices" => ["<em>", "<i>", "<strong>", "<b>"], "answer" => "A"],
    ["question" => "Which attribute is used to merge two table cells horizontally?", "choices" => ["rowspan", "colspan", "span", "merge"], "answer" => "B"],
    ["question" => "Which element is used for a short inline quotation?", "choices" => ["<quote>", "<blockquote>", "<q>", "<shortquote>"], "answer" => "C"],
    ["question" => "Which tag is used to define preformatted text?", "choices" => ["<pre>", "<format>", "<code>", "<text>"], "answer" => "A"],
    ["question" => "Which HTML tag is used for a numbered list?", "choices" => ["<ol>", "<ul>", "<li>", "<list>"], "answer" => "A"],
    ["question" => "Which attribute is used to open a link in a new window?", "choices" => ["target='_blank'", "window='_new'", "tab='new'", "open='blank'"], "answer" => "A"],
    ["question" => "Which tag is used to define a dropdown list?", "choices" => ["<select>", "<dropdown>", "<list>", "<input type='dropdown'>"], "answer" => "A"],
    ["question" => "Which tag is used to define metadata about an HTML document?", "choices" => ["<meta>", "<head>", "<info>", "<data>"], "answer" => "A"],
    ["question" => "Which tag is used to define the main content of an HTML document?", "choices" => ["<main>", "<body>", "<section>", "<content>"], "answer" => "A"],
    ["question" => "Which tag is used to define a navigation bar?", "choices" => ["<nav>", "<navigation>", "<navbar>", "<menu>"], "answer" => "A"],
    ["question" => "Which tag is used to define a footer for a section or page?", "choices" => ["<footer>", "<bottom>", "<section>", "<aside>"], "answer" => "A"],
    ["question" => "Which tag is used for inserting a background image?", "choices" => ["<background>", "<img>", "<body background='...'>", "<image>"], "answer" => "C"],
    ["question" => "Which tag is used to define an input field for email addresses?", "choices" => ["<input type='email'>", "<input type='mail'>", "<input email>", "<emailinput>"], "answer" => "A"],
    ["question" => "Which HTML tag is used to define an unordered list?", "choices" => ["<ul>", "<ol>", "<li>", "<list>"], "answer" => "A"],
    ["question" => "Which tag is used to define a section that is quoted from another source?", "choices" => ["<q>", "<blockquote>", "<quote>", "<cite>"], "answer" => "B"],
    ["question" => "Which tag is used to define a label for an input element?", "choices" => ["<label>", "<inputlabel>", "<tag>", "<input>"], "answer" => "A"]
];
shuffle($flashcards);
$flashcards = array_slice($flashcards, 0, 20); // Show 20 questions per session
$_SESSION['html_created'] = ($_SESSION['html_created'] ?? 0) + 1;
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
            background: #232526;
            color: #fff;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: #202124;
            padding: 30px 25px 28px 25px;
            border-radius: 16px;
            width: 90%;
            max-width: 550px;
            box-shadow: 0 6px 24px rgba(0,0,0,0.49);
            text-align: center;
        }
        .question-count {
            font-size: 18px;
            margin-bottom: 15px;
            color: #bbb;
            font-weight: bold;
        }
        .flashcard {
            perspective: 1200px;
            width: 100%;
            height: 180px;
            margin-bottom: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: box-shadow 0.4s;
        }
        .card-inner {
            width: 100%;
            height: 100%;
            transition: transform 0.7s cubic-bezier(.4,2,.3,1), box-shadow 0.4s;
            transform-style: preserve-3d;
            position: relative;
        }
        .card-inner.flipped {
            transform: rotateY(180deg);
        }
        .card-inner.correct {
            box-shadow: 0 0 32px 0 #19b37aa6;
        }
        .card-inner.wrong {
            box-shadow: 0 0 32px 0 #e0565640;
        }
        .card-front, .card-back {
            position: absolute;
            backface-visibility: hidden;
            background: #282a2d;
            border-radius: 10px;
            padding: 20px;
            font-size: 17px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            width: 100%;
            box-sizing: border-box;
            box-shadow: 0 3px 16px rgba(0,0,0,0.13);
            transition: background 0.3s, color 0.3s, filter 0.3s;
        }
        .card-front {
            color: #e0e0e0;
            font-size: 19px;
            font-weight: 500;
            /* For blur effect when correct */
            transition: color 0.3s, filter 0.3s;
        }
        .card-inner.correct .card-front {
            /* Blur and muted color for question on correct answer */
            color: #b8c7e0;
            filter: blur(2.5px) brightness(0.8);
        }
        .card-inner.wrong .card-front {
            background: #b34444;
            color: #fff;
        }
        .card-back {
            transform: rotateY(180deg);
            background: #242526;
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
            background: #35363a;
            color: #fff;
            box-shadow: 0 1.5px 9px rgba(33,150,243,0.08), 0 2px 6px rgba(229,9,20,0.07);
            transition: box-shadow 0.28s, background 0.18s, color 0.18s, filter 0.2s;
        }
        .choices button:hover:not(:disabled) {
            background: #44495b;
            color: #e0e8ff;
            box-shadow: 0 4px 24px 0 #19b37a33;
            filter: brightness(1.11);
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
            padding: 12px 36px;
            text-decoration: none;
            color: #fff;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            margin: 12px 6px 0 6px;
            background: #323439;
            transition: background 0.24s, color 0.24s, box-shadow 0.19s;
        }
        .next-btn:hover, .back-btn:hover {
            background: #19b37a;
            color: #fff;
            box-shadow: 0 4px 15px 0 #19b37a33;
        }
        /* Gradient red/blue for Back to Home */
        .back-home-btn {
            background: linear-gradient(90deg, #e50914 10%, #2196f3 90%);
            color: #fff;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            padding: 12px 36px;
            margin: 12px 6px 0 6px;
            text-decoration: none;
            font-size: 16px;
            display: inline-block;
            transition: background 0.24s, color 0.24s, box-shadow 0.19s, filter 0.19s;
            box-shadow: 0 1.5px 9px 0 #2196f366;
        }
        .back-home-btn:hover {
            background: linear-gradient(90deg, #b1060f 10%, #1565c0 90%);
            color: #fff;
            box-shadow: 0 4px 15px 0 #2196f359;
            filter: brightness(1.09);
        }
        .score {
            margin-top: 24px;
            font-size: 20px;
            color: #19b37a;
            text-align: left;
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
        @media (max-width: 600px) {
            .container { padding: 12px 2vw 12px 2vw; }
            .flashcard { height: 140px; }
            .card-front, .card-back { font-size: 15px; padding: 10px; }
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
        }, 1050); // color stays briefly after flip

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
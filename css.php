<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$flashcards =[
    ["question" => "What does CSS stand for?", "choices" => ["Cascading Style Sheets", "Computer Style Sheets", "Creative Style Sheets", "Colorful Style Sheets"], "answer" => "A"],
    ["question" => "Which HTML tag is used to link an external CSS file?", "choices" => ["<style>", "<css>", "<link>", "<script>"], "answer" => "C"],
    ["question" => "Which property is used to change the text color of an element?", "choices" => ["color", "font-color", "text-color", "background-color"], "answer" => "A"],
    ["question" => "Which CSS property changes the background color?", "choices" => ["color", "background", "background-color", "bgcolor"], "answer" => "C"],
    ["question" => "How do you select an element with the id 'demo'?", "choices" => [".demo", "#demo", "demo", "*demo"], "answer" => "B"],
    ["question" => "How do you select all elements with class 'important'?", "choices" => [".important", "#important", "important", "*important"], "answer" => "A"],
    ["question" => "Which CSS property is used to change the font of an element?", "choices" => ["font-weight", "font-family", "font-style", "font-size"], "answer" => "B"],
    ["question" => "Which value of 'position' will position the element relative to its normal position?", "choices" => ["fixed", "absolute", "relative", "static"], "answer" => "C"],
    ["question" => "What is the default value of the 'position' property?", "choices" => ["relative", "fixed", "static", "absolute"], "answer" => "C"],
    ["question" => "Which CSS property controls the size of the text?", "choices" => ["font-style", "text-size", "font-size", "text-style"], "answer" => "C"],
    ["question" => "How do you make text bold in CSS?", "choices" => ["font-style: bold;", "font-weight: bold;", "font: bold;", "style: bold;"], "answer" => "B"],
    ["question" => "Which property is used to set the spacing between lines of text?", "choices" => ["line-height", "letter-spacing", "word-spacing", "text-spacing"], "answer" => "A"],
    ["question" => "Which property is used to add shadow to text?", "choices" => ["text-shadow", "box-shadow", "shadow", "font-shadow"], "answer" => "A"],
    ["question" => "Which CSS property sets the space between the border and the content?", "choices" => ["margin", "padding", "border-spacing", "spacing"], "answer" => "B"],
    ["question" => "How do you create a comment in CSS?", "choices" => ["// comment", "<!-- comment -->", "/* comment */", "# comment"], "answer" => "C"],
    ["question" => "Which property sets the left margin of an element?", "choices" => ["margin", "padding-left", "margin-left", "left-margin"], "answer" => "C"],
    ["question" => "Which property sets the width of an element?", "choices" => ["height", "width", "size", "length"], "answer" => "B"],
    ["question" => "What unit is NOT a valid CSS length unit?", "choices" => ["px", "em", "rpm", "rem"], "answer" => "C"],
    ["question" => "Which property is used to make text italic?", "choices" => ["font-style: italic;", "font-weight: italic;", "text-style: italic;", "style: italic;"], "answer" => "A"],
    ["question" => "What does 'display: none;' do?", "choices" => ["Hides the element", "Makes the element transparent", "Removes the element's content", "Shows the element"], "answer" => "A"],
    ["question" => "Which property is used to change the cursor on hover?", "choices" => ["pointer", "cursor", "mouse", "hover"], "answer" => "B"],
    ["question" => "Which CSS property makes text uppercase?", "choices" => ["font-case", "text-transform", "text-decoration", "text-style"], "answer" => "B"],
    ["question" => "Which property is used to underline text?", "choices" => ["font-decoration", "text-decoration", "underline", "decoration"], "answer" => "B"],
    ["question" => "What does the 'z-index' property do?", "choices" => ["Sets text size", "Sets stacking order", "Sets opacity", "Sets border width"], "answer" => "B"],
    ["question" => "Which property is used to make a list display horizontally?", "choices" => ["list-style", "display: inline;", "float: left;", "display: flex;"], "answer" => "D"],
    ["question" => "Which property adds rounded corners to an element?", "choices" => ["corner-radius", "border-radius", "rounded", "border-corner"], "answer" => "B"],
    ["question" => "Which selector targets all <p> elements inside a div?", "choices" => ["div p", "div.p", "div+p", "div > p"], "answer" => "A"],
    ["question" => "Which selector targets an <a> element with a hover state?", "choices" => ["a:active", "a:hover", "a:focus", "a:visited"], "answer" => "B"],
    ["question" => "Which property is used to add a background image?", "choices" => ["background-img", "backgroundImage", "background", "background-image"], "answer" => "D"],
    ["question" => "How do you make a div 100% wide?", "choices" => ["width: 100px;", "width: 100vw;", "width: 100%;", "width: 100em;"], "answer" => "C"],
    ["question" => "Which property controls the outer space of an element?", "choices" => ["margin", "padding", "border", "outline"], "answer" => "A"],
    ["question" => "What is the default display value of a <div>?", "choices" => ["inline", "block", "inline-block", "none"], "answer" => "B"],
    ["question" => "Which property hides overflow content?", "choices" => ["hidden", "overflow", "display", "visibility"], "answer" => "B"],
    ["question" => "How do you make an element float to the right?", "choices" => ["float: right;", "display: right;", "align: right;", "position: right;"], "answer" => "A"],
    ["question" => "Which selector selects only <p> elements with class 'demo'?", "choices" => ["p#demo", ".demo p", "p.demo", "p:demo"], "answer" => "C"],
    ["question" => "Which property adds space between letters?", "choices" => ["line-height", "letter-spacing", "word-spacing", "text-spacing"], "answer" => "B"],
    ["question" => "What does the 'opacity' property control?", "choices" => ["Border color", "Transparency", "Font size", "Box shadow"], "answer" => "B"],
    ["question" => "How do you specify multiple classes for an element?", "choices" => ["class='a b'", "class='a,b'", "class='a;b'", "class='a|b'"], "answer" => "A"],
    ["question" => "Which property adds a shadow to a box?", "choices" => ["box-shadow", "shadow", "border-shadow", "outline-shadow"], "answer" => "A"],
    ["question" => "How do you select every even row of a table?", "choices" => ["tr:nth-child(even)", "tr:nth-even", "tr:even", "tr[even]"], "answer" => "A"],
    ["question" => "Which property makes an element's corners circular?", "choices" => ["border-radius: 50%;", "radius: 50%;", "circle-corner: 50%;", "corner-radius: 50%;"], "answer" => "A"],
    ["question" => "Which shorthand property sets all margins at once?", "choices" => ["margin-all", "margin", "all-margin", "set-margin"], "answer" => "B"],
    ["question" => "How can you transition background color smoothly?", "choices" => ["background-transition", "transition: background-color 1s;", "color-transition", "background: transition 1s;"], "answer" => "B"],
    ["question" => "Which value of 'display' hides an element?", "choices" => ["block", "none", "inline", "hidden"], "answer" => "B"],
    ["question" => "Which selector selects all direct children?", "choices" => ["div p", "div > p", "div ~ p", "div + p"], "answer" => "B"],
    ["question" => "What is the initial value of 'flex-direction'?", "choices" => ["row", "column", "row-reverse", "column-reverse"], "answer" => "A"],
    ["question" => "Which property is used in Flexbox to space items evenly?", "choices" => ["align-items", "justify-content", "align-content", "flex-wrap"], "answer" => "B"],
    ["question" => "Which unit is relative to the parent element's font size?", "choices" => ["px", "em", "rem", "%"], "answer" => "B"],
    ["question" => "Which property specifies the stacking order of elements?", "choices" => ["z-order", "stack", "z-index", "order"], "answer" => "C"],
    ["question" => "Which property makes text overflow show as '...'?", "choices" => ["text-overflow: ellipsis;", "overflow: hidden;", "text-shadow: ...;", "text: ...;"], "answer" => "A"],
    ["question" => "How do you make a grid container?", "choices" => ["display: grid;", "grid: display;", "display: flex;", "grid-container: true;"], "answer" => "A"],
    ["question" => "What property makes an element semi-transparent?", "choices" => ["opacity", "transparent", "visibility", "alpha"], "answer" => "A"],
    ["question" => "How do you select all <h1> elements?", "choices" => ["#h1", ".h1", "h1", "*h1"], "answer" => "C"],
    ["question" => "Which property changes the style of the mouse pointer?", "choices" => ["mouse", "cursor", "pointer", "style"], "answer" => "B"],
    ["question" => "Which selector targets all <a> elements that have been visited?", "choices" => ["a:active", "a:visited", "a:hover", "a:focus"], "answer" => "B"],
    ["question" => "What is the box model?", "choices" => ["A CSS framework", "The layout of margin, border, padding, and content", "A flexbox property", "A type of selector"], "answer" => "B"],
    ["question" => "How do you select the first child of a <ul>?", "choices" => ["ul:first-child", "ul li:first-child", "ul:first", "ul > li"], "answer" => "B"],
    ["question" => "Which property changes the space between words?", "choices" => ["word-spacing", "letter-spacing", "line-height", "padding"], "answer" => "A"],
    ["question" => "Which property removes the underline from a link?", "choices" => ["text-decoration: none;", "link-decoration: none;", "underline: false;", "decoration: off;"], "answer" => "A"],
    ["question" => "Which property will create a linear gradient background?", "choices" => ["background: gradient;", "background: linear-gradient(...);", "background-gradient: linear;", "background-image: linear;"], "answer" => "B"],
    ["question" => "Which property is used to set the font size?", "choices" => ["font-style", "font-size", "font-weight", "font-family"], "answer" => "B"],
    ["question" => "Which property aligns text to the center?", "choices" => ["text-align: left;", "text-align: center;", "align: center;", "center-text: true;"], "answer" => "B"],
    ["question" => "How do you make an element stick to the top of the page when you scroll?", "choices" => ["position: fixed;", "position: absolute;", "position: sticky;", "position: top;"], "answer" => "C"],
    ["question" => "Which property is used for 3D transformations?", "choices" => ["transform", "transform3d", "perspective", "rotate3d"], "answer" => "A"],
    ["question" => "How do you make a transition effect for width changes?", "choices" => ["transition: width 1s;", "effect: width 1s;", "animation: width 1s;", "width-transition: 1s;"], "answer" => "A"],
    ["question" => "Which selector targets the last child element?", "choices" => [":last-child", ".last-child", "#last-child", "lastchild"], "answer" => "A"],
    ["question" => "Which property is used to make an element invisible but still take up space?", "choices" => ["display: none;", "opacity: 0;", "visibility: hidden;", "hidden: true;"], "answer" => "C"],
    ["question" => "Which property sets the maximum width of an element?", "choices" => ["width", "max-width", "min-width", "maximum-width"], "answer" => "B"]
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
            transition: color 0.3s, filter 0.3s;
        }
        .card-inner.correct .card-front {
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
<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}


$flashcards = [
    // Original 20 questions (same as before)
    ["question" => "What does HTML stand for?", "choices" => ["Hyper Text Markup Language", "HighText Machine Language", "Hyperlinks and Text Markup Language", "Home Tool Markup Language"], "answer" => "A"],
    ["question" => "What is the correct HTML element for inserting a line break?", "choices" => ["<break>", "<br>", "<lb>", "<line>"], "answer" => "B"],
    ["question" => "Which HTML tag is used to define an internal style sheet?", "choices" => ["<script>", "<style>", "<css>", "<head>"], "answer" => "B"],
    ["question" => "Which property is used to change the background color in CSS?", "choices" => ["color", "bgcolor", "background-color", "background"], "answer" => "C"],
    ["question" => "What is the correct CSS syntax?", "choices" => ["body:color=black;", "{body:color=black;}", "body {color: black;}", "{body;color:black;}"], "answer" => "C"],
    ["question" => "Which HTML tag is used to display a picture?", "choices" => ["<img>", "<image>", "<pic>", "<src>"], "answer" => "A"],
    ["question" => "How do you make text bold in HTML?", "choices" => ["<bold>", "<strong>", "<bld>", "<fat>"], "answer" => "B"],
    ["question" => "How do you create a hyperlink in HTML?", "choices" => ["<a>link</a>", "<a href='url'>link</a>", "<link>url</link>", "<url>link</url>"], "answer" => "B"],
    ["question" => "How do you add a comment in HTML?", "choices" => ["// comment", "<!-- comment -->", "/* comment */", "# comment"], "answer" => "B"],
    ["question" => "Which CSS property controls the text size?", "choices" => ["font-style", "text-size", "font-size", "text-style"], "answer" => "C"],
    ["question" => "How do you center text in CSS?", "choices" => ["text-align: center;", "text: center;", "align: center;", "text-align: middle;"], "answer" => "A"],
    ["question" => "Which doctype is correct for HTML5?", "choices" => ["<!DOCTYPE HTML>", "<!DOCTYPE html5>", "<doctype html>", "<html5>"], "answer" => "A"],
    ["question" => "Which tag is used to define a table row?", "choices" => ["<tr>", "<td>", "<th>", "<row>"], "answer" => "A"],
    ["question" => "Which tag is used to define a table cell?", "choices" => ["<cell>", "<td>", "<tr>", "<table>"], "answer" => "B"],
    ["question" => "How do you insert a list in HTML?", "choices" => ["<ul>", "<li>", "<list>", "<ol>"], "answer" => "B"],
    ["question" => "Which HTML attribute specifies an alternate text for an image?", "choices" => ["title", "alt", "src", "longdesc"], "answer" => "B"],
    ["question" => "Which tag creates a checkbox?", "choices" => ["<checkbox>", "<input type='checkbox'>", "<check>", "<cb>"], "answer" => "B"],
    ["question" => "What tag is used to define a dropdown list?", "choices" => ["<select>", "<dropdown>", "<list>", "<input type='dropdown'>"], "answer" => "A"],
    ["question" => "What is the default display value of a <div>?", "choices" => ["inline", "block", "inline-block", "none"], "answer" => "B"],
    ["question" => "How do you link an external CSS file?", "choices" => ["<link rel='stylesheet' href='style.css'>", "<style src='style.css'>", "<css link='style.css'>", "<stylesheet>style.css</stylesheet>"], "answer" => "A"],

    // 30 New Questions
    ["question" => "Which CSS property is used to change text color?", "choices" => ["font-color", "text-color", "color", "textstyle"], "answer" => "C"],
    ["question" => "Which HTML tag is used to create a numbered list?", "choices" => ["<ul>", "<ol>", "<li>", "<list>"], "answer" => "B"],
    ["question" => "What does the <head> tag contain?", "choices" => ["Visible page content", "Metadata", "Footer content", "Sidebar info"], "answer" => "B"],
    ["question" => "Which tag is used for the largest heading?", "choices" => ["<heading>", "<h6>", "<h1>", "<title>"], "answer" => "C"],
    ["question" => "What is the correct HTML for creating a checkbox?", "choices" => ["<checkbox>", "<input type='check'>", "<input type='checkbox'>", "<check>"], "answer" => "C"],
    ["question" => "How do you apply a class in HTML?", "choices" => ["class='name'", "id='name'", "style='name'", "type='class'"], "answer" => "A"],
    ["question" => "Which property is used for spacing inside an element?", "choices" => ["margin", "padding", "space", "border"], "answer" => "B"],
    ["question" => "Which tag defines emphasized text?", "choices" => ["<i>", "<strong>", "<em>", "<bold>"], "answer" => "C"],
    ["question" => "How do you specify a comment in CSS?", "choices" => ["// comment", "/* comment */", "<!-- comment -->", "# comment"], "answer" => "B"],
    ["question" => "Which input type is used for entering email?", "choices" => ["text", "email", "mail", "e-mail"], "answer" => "B"],
    ["question" => "What does CSS stand for?", "choices" => ["Computer Style Sheets", "Cascading Style Sheets", "Creative Style Sheets", "Colorful Style Sheets"], "answer" => "B"],
    ["question" => "Which tag is used to play audio in HTML?", "choices" => ["<media>", "<audio>", "<sound>", "<mp3>"], "answer" => "B"],
    ["question" => "What does the <title> tag do?", "choices" => ["Adds a heading", "Sets the page title", "Creates a link", "Displays a popup"], "answer" => "B"],
    ["question" => "Which HTML tag is used for italics?", "choices" => ["<italic>", "<i>", "<em>", "<it>"], "answer" => "B"],
    ["question" => "What is the correct HTML for inserting an image?", "choices" => ["<img href='image.jpg'>", "<image src='image.jpg'>", "<img src='image.jpg'>", "<src img='image.jpg'>"], "answer" => "C"],
    ["question" => "How do you make a list item?", "choices" => ["<item>", "<li>", "<ul>", "<list>"], "answer" => "B"],
    ["question" => "Which attribute specifies a unique id?", "choices" => ["class", "style", "id", "name"], "answer" => "C"],
    ["question" => "What is the purpose of the <form> tag?", "choices" => ["To create headings", "To insert images", "To collect input", "To style text"], "answer" => "C"],
    ["question" => "How do you add a background image in CSS?", "choices" => ["bg-image: url();", "background: image();", "background-image: url();", "image-background: url();"], "answer" => "C"],
    ["question" => "Which tag creates a line across the page?", "choices" => ["<line>", "<hr>", "<break>", "<rule>"], "answer" => "B"],
    ["question" => "What is the purpose of the alt attribute?", "choices" => ["Sets font", "Displays image caption", "Alternative text for image", "Adds hover effect"], "answer" => "C"],
    ["question" => "How do you group elements in HTML?", "choices" => ["<group>", "<container>", "<div>", "<box>"], "answer" => "C"],
    ["question" => "What does the 'required' attribute do?", "choices" => ["Limits input", "Marks input as required", "Adds default value", "Hides input"], "answer" => "B"],
    ["question" => "Which property changes font type?", "choices" => ["font-family", "font-style", "text-font", "font-name"], "answer" => "A"],
    ["question" => "Which tag is used for navigation links?", "choices" => ["<nav>", "<link>", "<menu>", "<navigate>"], "answer" => "A"],
    ["question" => "How do you underline text in HTML?", "choices" => ["<u>", "<underline>", "<ul>", "<text-u>"], "answer" => "A"],
    ["question" => "How do you make text italic in CSS?", "choices" => ["font-style: italic;", "text-decoration: italic;", "font-weight: italic;", "style: italic;"], "answer" => "A"],
    ["question" => "What does <span> do?", "choices" => ["Group block content", "Group inline content", "Center text", "Make bold"], "answer" => "B"],
    ["question" => "What is the default HTML text alignment?", "choices" => ["Left", "Right", "Center", "Justify"], "answer" => "A"],
    ["question" => "What does the <footer> tag represent?", "choices" => ["Header", "Top Menu", "Bottom Section", "Copyright Only"], "answer" => "C"],

    //10

    ["question" => "Which HTML element is used to define the character encoding for an HTML document?", "choices" => ["<meta charset='UTF-8'>", "<meta encoding='UTF-8'>", "<charset='UTF-8'>", "<meta http-equiv='Content-Type'>"], "answer" => "A"],
    ["question" => "What is the purpose of the <meta> tag?", "choices" => ["To define styles", "To provide metadata", "To create links", "To insert images"], "answer" => "B"],
    ["question" => "Which CSS property is used to control the layout of a flex container?", "choices" => ["display", "flex-direction", "flex-wrap", "align-items"], "answer" => "A"],
    ["question" => "What does the 'display: none;' property do?", "choices" => ["Hides the element", "Shows the element", "Makes the element invisible but takes up space", "Changes the element's color"], "answer" => "A"],
    ["question" => "Which HTML element is used to define a navigation section?", "choices" => ["<nav>", "<navigation>", "<menu>", "<link>"], "answer" => "A"],
    ["question" => "What is the purpose of the <section> tag?", "choices" => ["To create a footer", "To define a section in a document", "To create a header", "To insert an image"], "answer" => "B"],
    ["question" => "Which CSS property is used to change the font size?", "choices" => ["font-size", "text-size", "font-style", "text-font"], "answer" => "A"],
    ["question" => "What does the <blockquote> tag do?", "choices" => ["Defines a section that is quoted from another source", "Creates a list", "Inserts an image", "Defines a table"], "answer" => "A"],
    ["question" => "Which attribute is used to specify the source of an image?", "choices" => ["src", "href", "link", "source"], "answer" => "A"],
    ["question" => "What is the purpose of the <canvas> element?", "choices" => ["To create graphics on the fly", "To display images", "To create tables", "To insert videos"], "answer" => "A"],
 
    //50
    ["question" => "Which HTML tag is used to embed JavaScript code?", "choices" => ["<js>", "<script>", "<javascript>", "<code>"], "answer" => "B"],
    ["question" => "Which operator is used to assign a value in JavaScript?", "choices" => ["=", "==", "===", ":"], "answer" => "A"],
    ["question" => "Which method adds an element to the end of an array in JavaScript?", "choices" => ["push()", "add()", "append()", "insert()"], "answer" => "A"],
    ["question" => "How can you comment in JavaScript?", "choices" => ["/* comment */", "// comment", "<!-- comment -->", "# comment"], "answer" => "B"],
    ["question" => "Which keyword declares a variable in JavaScript?", "choices" => ["int", "var", "let", "both B and C"], "answer" => "D"],
    ["question" => "Which database command is used to remove records?", "choices" => ["REMOVE", "DELETE", "DROP", "ERASE"], "answer" => "B"],
    ["question" => "Which SQL statement is used to retrieve data?", "choices" => ["GET", "FETCH", "SELECT", "QUERY"], "answer" => "C"],
    ["question" => "What does CSS stand for?", "choices" => ["Creative Style Sheets", "Cascading Style Sheets", "Colorful Style Sheets", "Computer Style Sheets"], "answer" => "B"],
    ["question" => "In CSS, how do you select an element with id='box'?", "choices" => ["#box", ".box", "box", "*box"], "answer" => "A"],
    ["question" => "What is JavaScript primarily used for?", "choices" => ["Backend server", "Styling pages", "Interactivity on web pages", "Database connection"], "answer" => "C"],
    ["question" => "Which of the following is a JavaScript framework?", "choices" => ["Laravel", "React", "Django", "Flask"], "answer" => "B"],
    ["question" => "What does DOM stand for?", "choices" => ["Document Object Model", "Data Object Mode", "Display Object Model", "Digital Object Management"], "answer" => "A"],
    ["question" => "Which tag is used to define a dropdown list?", "choices" => ["<input>", "<list>", "<select>", "<dropdown>"], "answer" => "C"],
    ["question" => "How do you start an unordered list in HTML?", "choices" => ["<ol>", "<ul>", "<li>", "<list>"], "answer" => "B"],
    ["question" => "Which CSS property is used to make text bold?", "choices" => ["font-style", "text-decoration", "font-weight", "text-align"], "answer" => "C"],
    ["question" => "Which HTML attribute is used to define inline styles?", "choices" => ["style", "class", "font", "css"], "answer" => "A"],
    ["question" => "How do you call a function in JavaScript?", "choices" => ["call functionName();", "functionName();", "start functionName;", "execute functionName"], "answer" => "B"],
    ["question" => "Which symbol is used for comments in SQL?", "choices" => ["//", "--", "/*", "#"], "answer" => "B"],
    ["question" => "What does API stand for?", "choices" => ["Application Programming Interface", "Advanced Programming Interface", "Application Program Interaction", "App Plugin Interface"], "answer" => "A"],
    ["question" => "Which protocol is used to load web pages?", "choices" => ["FTP", "HTTP", "SMTP", "SNMP"], "answer" => "B"],
    ["question" => "Which HTML tag is used to create a text input field?", "choices" => ["<textfield>", "<input>", "<text>", "<form>"], "answer" => "B"],
    ["question" => "Which of the following is not a CSS unit?", "choices" => ["px", "em", "rem", "rpm"], "answer" => "D"],
    ["question" => "Which tag defines a table header cell?", "choices" => ["<td>", "<th>", "<tr>", "<thead>"], "answer" => "B"],
    ["question" => "Which JavaScript keyword defines a constant?", "choices" => ["var", "let", "const", "constant"], "answer" => "C"],
    ["question" => "What is the correct format for a function in JavaScript?", "choices" => ["function = myFunc()", "function myFunc()", "def myFunc()", "fun myFunc()"], "answer" => "B"],
    ["question" => "Which of the following is not a loop in JavaScript?", "choices" => ["for", "foreach", "while", "loop"], "answer" => "D"],
    ["question" => "How do you link a JavaScript file to HTML?", "choices" => ["<link src='script.js'>", "<script src='script.js'></script>", "<js src='script.js'>", "<script href='script.js'>"], "answer" => "B"],
    ["question" => "Which CSS property sets the outer space of an element?", "choices" => ["padding", "margin", "border", "spacing"], "answer" => "B"],
    ["question" => "Which HTML element defines the largest text?", "choices" => ["<h1>", "<heading>", "<head>", "<big>"], "answer" => "A"],
    ["question" => "Which HTML5 tag is semantic?", "choices" => ["<div>", "<span>", "<article>", "<b>"], "answer" => "C"],
    ["question" => "What does SQL stand for?", "choices" => ["Structured Query Language", "Simple Query Language", "Sequential Query Language", "Stored Query Language"], "answer" => "A"],
    ["question" => "Which method can convert JSON to an object in JavaScript?", "choices" => ["JSON.parse()", "JSON.stringify()", "parse.JSON()", "convert.JSON()"], "answer" => "A"],
    ["question" => "Which HTML tag is used for videos?", "choices" => ["<media>", "<video>", "<movie>", "<vid>"], "answer" => "B"],
    ["question" => "What is the default HTTP method for form submission?", "choices" => ["POST", "GET", "PUT", "SUBMIT"], "answer" => "B"],
    ["question" => "Which attribute is used to open a link in a new tab?", "choices" => ["open='_blank'", "target='_blank'", "newtab='true'", "window='_new'"], "answer" => "B"],
    ["question" => "What does JSON stand for?", "choices" => ["JavaScript Oriented Notation", "Java Serialized Object Notation", "JavaScript Object Notation", "Java System Object Notation"], "answer" => "C"],
    ["question" => "Which HTML element is used to display preformatted text?", "choices" => ["<code>", "<pre>", "<text>", "<format>"], "answer" => "B"],
    ["question" => "How do you start a PHP script?", "choices" => ["<php>", "<?", "<?php", "<script php>"], "answer" => "C"],
    ["question" => "Which file extension is commonly used for CSS?", "choices" => [".css", ".style", ".stylesheet", ".design"], "answer" => "A"],
    ["question" => "Which input type hides the typed characters?", "choices" => ["text", "hidden", "password", "secure"], "answer" => "C"],
    ["question" => "How do you round a number in JavaScript?", "choices" => ["Math.floor()", "Math.round()", "Math.ceil()", "All of the above"], "answer" => "D"],
    ["question" => "What tag represents the main content in HTML5?", "choices" => ["<body>", "<main>", "<content>", "<article>"], "answer" => "B"],
    ["question" => "Which SQL clause is used to sort results?", "choices" => ["SORT BY", "ORDER", "ORDER BY", "SORT"], "answer" => "C"],
    ["question" => "Which command creates a new table in SQL?", "choices" => ["INSERT TABLE", "CREATE TABLE", "NEW TABLE", "MAKE TABLE"], "answer" => "B"],
    ["question" => "What does === mean in JavaScript?", "choices" => ["Assignment", "Equal", "Strict equality", "Function equality"], "answer" => "C"],


    

];

shuffle($flashcards);
$flashcards = array_slice($flashcards, 0, 20); // Show 20 questions per session
$_SESSION['flashcards_completed'] = ($_SESSION['flashcards_completed'] ?? 0) + 1;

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
            background-color:rgb(20, 20, 20); /* Dark background */
            color: #fff; /* White text */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #222; /* Slightly lighter dark background */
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
            background: linear-gradient(90deg, #2196f3, #e50914); /* Blue and Red gradient */
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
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
            background: #333; /* Dark gray for cards */
            border-radius: 10px;
            padding: 15px;
            font-size: 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            width: 100%;
            box-sizing: border-box;
        }

        .card-back {
            transform: rotateY(180deg);
            background-color: #444; /* Slightly lighter gray for the back */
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
            background-color: #28a745; /* Green for buttons */
            color: white;
            transition: 0.3s;
        }

        .choices button:hover {
            background-color: #218838; /* Slightly darker green on hover */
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
        }

        .next-btn {
            background: none;
            color: #fff;
            border: 2px solid #28a745;
        }

        .next-btn:hover {
            background:rgb(3, 255, 45); /* Solid green on hover */
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .back-btn {
            background: #444; /* Solid dark gray for Back */
        }

        .back-btn:hover {
            background: #333;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .score {
            margin-top: 20px;
            font-size: 18px;
            text-align: left;
            color: #28a745; /* Green for score */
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
        <a href="home.php" class="back-btn">Back to Home</a>
    </div>

    <div class="score" id="scoreBox" style="display:none;"></div>
    <button class="restart-btn" id="restartBtn" onclick="restartQuiz()" style="display:none;">Restart Quiz</button>
</div>

<script>
    const flashcards = <?= json_encode($flashcards) ?>;
    let current = 0;
    let correct = 0;
    let wrongAnswers = [];

    function renderCard() {
        document.getElementById("questionCount").textContent = `Question ${current + 1} of ${flashcards.length}`;
        document.getElementById("questionText").textContent = flashcards[current].question;
        document.getElementById("answerText").textContent = "Answer: " + flashcards[current].choices[flashcards[current].answer.charCodeAt(0) - 65];
        document.getElementById("cardInner").classList.remove("flipped");

        const choicesDiv = document.getElementById("choices");
        choicesDiv.innerHTML = "";

        const letters = ["A", "B", "C", "D"];
        const color = "#003366"; // Dark blue color for all buttons

        flashcards[current].choices.forEach((choice, idx) => {
            const btn = document.createElement("button");
            btn.textContent = `${letters[idx]}. ${choice}`;
            btn.style.backgroundColor = color; // Set all buttons to dark blue
            btn.style.color = "#fff"; // White text for contrast
            btn.style.border = "none";
            btn.style.borderRadius = "8px";
            btn.style.padding = "12px";
            btn.style.margin = "8px 0";
            btn.style.cursor = "pointer";
            btn.style.transition = "background-color 0.3s ease";

            btn.onmouseover = () => (btn.style.opacity = "0.9");
            btn.onmouseout = () => (btn.style.opacity = "1");

            btn.onclick = () => checkAnswer(letters[idx]);
            choicesDiv.appendChild(btn);
        });

        document.getElementById("backBtn").style.display = current > 0 ? "inline-block" : "none";
    }

    function checkAnswer(selected) {
        const choicesDiv = document.getElementById("choices");
        const buttons = choicesDiv.querySelectorAll("button");

        buttons.forEach((btn, idx) => {
            const isCorrect = flashcards[current].answer === String.fromCharCode(65 + idx); // Check if the button corresponds to the correct answer
            if (selected === String.fromCharCode(65 + idx)) {
                if (isCorrect) {
                    btn.style.backgroundColor = "#28a745"; // Green for correct
                    btn.style.color = "#fff";
                    btn.style.transition = "background-color 0.3s ease";
                } else {
                    btn.style.backgroundColor = "#dc3545"; // Red for wrong
                    btn.style.color = "#fff";
                    btn.style.transition = "background-color 0.3s ease";
                }
            } else if (isCorrect) {
                btn.style.backgroundColor = "#28a745"; // Highlight the correct answer
                btn.style.color = "#fff";
            }
            btn.disabled = true; // Disable all buttons after an answer is selected
        });

        if (selected === flashcards[current].answer) {
            correct++;
        } else {
            wrongAnswers.push({
                question: flashcards[current].question,
                userAnswer: selected,
                correctAnswer: flashcards[current].answer
            });
        }

        document.getElementById("cardInner").classList.add("flipped");
    }

    function nextQuestion() {
        if (current < flashcards.length - 1) {
            current++;
            renderCard();
        } else {
            showScore();
        }
    }

    function prevQuestion() {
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
        document.getElementById("scoreBox").style.display = "none";
        document.getElementById("restartBtn").style.display = "none";
        document.querySelector(".flashcard").style.display = "flex";
        document.getElementById("choices").style.display = "block";
        renderCard();
    }

    function flipCard() {
        document.getElementById("cardInner").classList.toggle("flipped");
    }

    renderCard();
</script>

</body>
</html>

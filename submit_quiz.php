<?php
session_start();
require 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $score = 0;
    $userAnswers = $_POST['answers']; // Associative array: ['0' => 'A', ...]
    $flashcards = $_SESSION['flashcards'];
    $totalQuestions = count($flashcards);
    $user_id = $_SESSION["user_id"];

    foreach ($userAnswers as $index => $answer) {
        $correct = $flashcards[$index]["answer"];
        $question = $flashcards[$index]["question"];

        if ($correct === $answer) {
            $score++;
        } else {
            // Save wrong answer
            $stmt = $conn->prepare("INSERT INTO wrong_answers (user_id, question, correct_answer, user_answer) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $user_id, $question, $correct, $answer);
            $stmt->execute();
            $stmt->close();
        }
    }

    // Save quiz result
    $stmt = $conn->prepare("INSERT INTO quiz_results (user_id, score, total_questions) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $user_id, $score, $totalQuestions);
    $stmt->execute();
    $stmt->close();

    echo "✅ Quiz submitted!<br>";
    echo "📝 Your score: $score / $totalQuestions";
} else {
    echo "❌ Invalid request.";
}
?>

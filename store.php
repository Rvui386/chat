<?php
session_start(); // Start the session

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fetch the word from the POST request
    $word = htmlspecialchars($_POST['word']);
    $_SESSION['stored_word'] = $word; // Store it in the session
    // Redirect back to the form page
    header("Location: index.php"); // Change to index.php
    exit();
}
?>

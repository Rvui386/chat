<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store and Send Word</title>
</head>
<body>
    <h1>Store a Word</h1>
    <form id="wordForm" action="store.php" method="POST">
        <input type="text" name="word" id="wordInput" placeholder="Enter a word" required>
        <button type="submit">Send Word</button>
    </form>
    <div id="storedWord">
        <?php
        session_start(); // Start the session
        // Check if the stored word exists in the session
        if (isset($_SESSION['stored_word'])) {
            echo "Message: " . htmlspecialchars($_SESSION['stored_word']);
        } else {
            echo "No word stored.";
        }
        ?>
    </div>
</body>
</html>

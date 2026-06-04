<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Decode allowed IDs
    $allowedIds = isset($_POST['allowed_ids']) ? json_decode($_POST['allowed_ids'], true) : [];
    $enteredText = isset($_POST['entered_text']) ? $_POST['entered_text'] : '';

    if (!empty($allowedIds)) {
        echo "<h3>Processing the following IDs:</h3><ul>";
        foreach ($allowedIds as $id) {
            echo "<li>ID: $id</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No valid IDs to process.</p>";
    }

    if (!empty($enteredText)) {
        echo "<h3>Entered Text:</h3>";
        echo "<p>$enteredText</p>";
    } else {
        echo "<p>No text was entered.</p>";
    }
} else {
    echo "Invalid request.";
}
?>
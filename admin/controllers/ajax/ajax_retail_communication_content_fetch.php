<?php
include 'connection.php';
include '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rc_no = $_POST['rc_no'] ?? '';
    $language = $_POST['language'] ?? '';



      if ($language === 'en') {
        // Fetch from main table for English
        $stmt = $conn->prepare("SELECT content FROM `retail_communication_demo` WHERE rc_no = ?");
        $stmt->bind_param("s", $rc_no);
    } else {
        // Fetch from converted table for other languages
        $stmt = $conn->prepare("SELECT content FROM `retail_comutination_converted_language` WHERE rc_no = ? AND language = ?");
        $stmt->bind_param("ss", $rc_no, $language);
    }


    // $stmt = $conn->prepare("SELECT content FROM `retail_comutination_converted_language` WHERE rc_no = ? AND language = ?");
    // $stmt->bind_param("ss", $rc_no, $language);
    $stmt->execute();
    $stmt->bind_result($content);

    if ($stmt->fetch()) {
        // echo $content;
        echo html_entity_decode($content);
        
//         echo "<pre>";
// var_dump($content);
// echo "</pre>";


    } else {
        echo "No content found.";
    }
    // $stmt->close();
}
?>

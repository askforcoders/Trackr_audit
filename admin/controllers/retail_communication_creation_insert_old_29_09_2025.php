<?php
include '../includes/check.php';
include '../includes/functions.php';
umask(0000); 
$created_on = date('Y-m-d H:i:s');

// === Step 1: Handle Basic Form Fields ===
$communication_to = sanitize_input($conn, $_POST['communication_to']);
$rc_no = sanitize_input($conn, $_POST['rc_no']);
$subject_bucket = sanitize_input($conn, $_POST['subject_bucket']);
$complete_subject = sanitize_input($conn, $_POST['complete_subject']);
$content = $_POST['content'];

// === Step 2: Handle File Upload ===

$uploadDir = '../img/retail_communication_file/';

$uploadedFiles = [];


if (isset($_FILES['attachment']) && is_array($_FILES['attachment']['name'])) {
    foreach ($_FILES['attachment']['name'] as $index => $filename) {
        $filename = basename($filename); // Prevent path injection
        if (!empty($filename) && isset($_FILES['attachment']['tmp_name'][$index])) {
            $tmp_name = $_FILES['attachment']['tmp_name'][$index];
            $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'csv', 'zip'];

            if (in_array($fileExt, $allowedTypes)) {
                $uniqueName = uniqid('attach_', true) . '.' . $fileExt;
                $targetPath = $uploadDir . $uniqueName;

                if (move_uploaded_file($tmp_name, $targetPath)) {
                    $uploadedFiles[] = [
                        'file_name' => $uniqueName,
                        'file_path' => $targetPath,
                        'file_type' => $fileExt
                    ];
                } else {
                    error_log("Upload failed for: $filename");
                }
            }
        }
    }
}

$serializedAttachments = serialize($uploadedFiles);

// === Step 3: Insert into retail_communication_demo ===
$sql1 = "INSERT INTO `retail_communication_demo`(`to`, `rc_no`, `subject`, `complete_subject`, `content`, `attachment`, `row_created_on`, `status`) 
VALUES ('$communication_to', '$rc_no', '$subject_bucket', '$complete_subject', '$content', '$serializedAttachments', '$created_on', '1')";

if (mysqli_query($conn, $sql1)) {

    // === Step 4: Insert empty or default translations into retail_comutination_converted_language ==
    
    $languages = [
        'english' => 'en',
        'hindi' => 'hi',
        'bengali' => 'bn',
        'marathi' => 'mr',
        'odia' => 'or',
        'tamil' => 'ta',
        'telugu' => 'te',
        'kannada' => 'kn',
        'assamese' => 'as',
        'gujrati' => 'gu',
        'punjabi' => 'pa',
        // 'manipuri' => 'mni',
        'manipuri' => 'mni-Mtei',
        'urdu' => 'ur'
    ];



    foreach ($languages as $languageName => $languageCode) {
        // Do NOT sanitize HTML here, keep raw HTML
        $translated = translateHTMLPreservingTags($content, $languageCode);

        if ($translated !== false) {
            // Only escape for SQL, not for HTML display
            $translated = mysqli_real_escape_string($conn, $translated);

            // Sanitize only language code (safe)
            $languageCode = sanitize_input($conn, $languageCode);

            $rcInsert = "INSERT INTO retail_comutination_converted_language 
            (`rc_no`, `language`, `content`, `row_created_on`, `status`) 
            VALUES ('$rc_no', '$languageCode', '$translated', '$created_on', '1')";

            mysqli_query($conn, $rcInsert);
        }
    }

} else {
    echo "Error inserting main record: " . mysqli_error($conn);
}
?>


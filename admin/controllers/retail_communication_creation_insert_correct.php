<?php

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


include '../includes/check.php';
mysqli_set_charset($conn, 'utf8mb4');



include '../includes/functions.php';
umask(0000); 
$created_on = date('Y-m-d H:i:s');







// === Google Translate API Function ===
function translateTextAPI($apiKey, $source, $target, $text, $format = 'html') {
    $endpoint = 'https://translation.googleapis.com/language/translate/v2?key=' . urlencode($apiKey);
    $payload = [
        'q'      => $text,
        'source' => $source,
        'target' => $target,
        'format' => $format
    ];
    $opts = [
        'http' => [
            'method'  => 'POST',
            'header'  => "Content-Type: application/json; charset=utf-8\r\n",
            'content' => json_encode($payload, JSON_UNESCAPED_UNICODE)
        ]
    ];
    $res = file_get_contents($endpoint, false, stream_context_create($opts));
    if ($res === false) return [null, 'API request failed'];
    $data = json_decode($res, true);
    if (isset($data['error'])) return [null, 'API error: ' . $data['error']['message']];
    return [$data['data']['translations'][0]['translatedText'] ?? null, null];
}

$apiKey = 'AIzaSyADfL1SI0mUp2CSIKjXJbzpO7136OrbWs4'; // <-- put your Google API key here

// === Step 1: Handle Basic Form Fields ===
$communication_to = sanitize_input($conn, $_POST['communication_to']);
$rc_no            = sanitize_input($conn, $_POST['rc_no']);
$subject_bucket   = sanitize_input($conn, $_POST['subject_bucket']);
$complete_subject = sanitize_input($conn, $_POST['complete_subject']);
$content          = $_POST['content'];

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
$sql1 = "INSERT INTO `retail_communication_demo`
(`to`, `rc_no`, `subject`, `complete_subject`, `content`, `attachment`, `row_created_on`, `status`) 
VALUES ('$communication_to', '$rc_no', '$subject_bucket', '$complete_subject', '$content', '$serializedAttachments', '$created_on', '1')";

if (mysqli_query($conn, $sql1)) {

    // === Step 4: Insert Translations into retail_comutination_converted_language ===
    $languages = [
        'en'       => 'english',
        'hi'       => 'hindi',
        'bn'       => 'bengali',
        'mr'       => 'marathi',
        'or'       => 'odia',
        'ta'       => 'tamil',
        'te'       => 'telugu',
        'kn'       => 'kannada',
        'as'       => 'assamese',
        'gu'       => 'gujrati',
        'pa'       => 'punjabi',
        'mni-Mtei' => 'manipuri',
        'ur'       => 'urdu'
    ];
    
    
    
    
    
    foreach ($languages as $langCode => $langName) {

    // ✅ Step 1: Handle English separately (insert original directly)
    if ($langCode === 'en') {
        $englishContent = mysqli_real_escape_string($conn, $content);

        $rcInsert = "INSERT INTO retail_comutination_converted_language 
            (`rc_no`, `language`, `content`, `row_created_on`, `status`) 
            VALUES ('$rc_no', '$langCode', '$englishContent', '$created_on', '1')";

        if (!mysqli_query($conn, $rcInsert)) {
            echo "❌ Insert failed for $langName ($langCode): " . mysqli_error($conn) . "<br>";
        } else {
            echo "✅ Inserted original English content<br>";
        }
        continue; // Skip API call for English
    }

    // ✅ Step 2: Translate into other languages
    list($translated, $err) = translateTextAPI($apiKey, 'en', $langCode, $content);

    if (!$translated) {
        echo "⚠️ Translation failed for $langName ($langCode): $err<br>";
        continue;
    }

    $translated = mysqli_real_escape_string($conn, $translated);
    $langCode   = mysqli_real_escape_string($conn, $langCode);

    $rcInsert = "INSERT INTO retail_comutination_converted_language 
        (`rc_no`, `language`, `content`, `row_created_on`, `status`) 
        VALUES ('$rc_no', '$langCode', '$translated', '$created_on', '1')";

    if (!mysqli_query($conn, $rcInsert)) {
        echo "❌ Insert failed for $langName ($langCode): " . mysqli_error($conn) . "<br>";
    } else {
        echo "✅ Inserted translation: $langName ($langCode)<br>";
    }
}





//     foreach ($languages as $langCode => $langName) {
//         list($translated, $err) = translateTextAPI($apiKey, 'en', $langCode, $content);


//             if (!$translated) {
//     echo "⚠️ Translation failed for $langName ($langCode): $err<br>";
// }



//         if ($translated) {
//             $translated = mysqli_real_escape_string($conn, $translated);
//             $langCode = mysqli_real_escape_string($conn, $langCode);
            


//             $rcInsert = "INSERT INTO retail_comutination_converted_language 
//             (`rc_no`, `language`, `content`, `row_created_on`, `status`) 
//             VALUES ('$rc_no', '$langCode', '$translated', '$created_on', '1')";

//             // mysqli_query($conn, $rcInsert);
            
//             if (!mysqli_query($conn, $rcInsert)) {
//     echo "❌ Insert failed for $langName ($langCode): " . mysqli_error($conn) . "<br>";
// } else {
//     echo "✅ Inserted translation: $langName ($langCode)<br>";
// }



//         } else {
//             error_log("Translation failed for $langName: " . $err);
//         }
//     }

    echo "✅ Record inserted with translations!";
} else {
    echo "❌ Error inserting main record: " . mysqli_error($conn);
}
?>

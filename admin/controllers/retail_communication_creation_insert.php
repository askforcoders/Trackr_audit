<?php
// =============================
// Retail Communication Controller
// =============================

// uncomment for debugging if needed
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include '../includes/check.php'; // contains $conn
include '../includes/functions.php';
umask(0000); 
date_default_timezone_set('Asia/Kolkata');

$created_on = date('Y-m-d H:i:s');
mysqli_set_charset($conn, 'utf8mb4'); // ensure full UTF-8 (emojis etc.)

// === GOOGLE TRANSLATE FUNCTION ===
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

$apiKey = 'AIzaSyADfL1SI0mUp2CSIKjXJbzpO7136OrbWs4'; // your Google API key


// === STEP 1: READ INPUT FIELDS ===
$communication_to = sanitize_input($conn, $_POST['communication_to']);
$rc_no            = sanitize_input($conn, $_POST['rc_no']);
$subject_bucket   = sanitize_input($conn, $_POST['subject_bucket']);
$complete_subject = sanitize_input($conn, $_POST['complete_subject']);
$content          = $_POST['content']; // keep raw HTML/special chars


// === STEP 2: HANDLE FILE UPLOADS ===
$uploadDir = '../img/retail_communication_file/';
$uploadedFiles = [];

if (isset($_FILES['attachment']) && is_array($_FILES['attachment']['name'])) {
    foreach ($_FILES['attachment']['name'] as $i => $filename) {
        $filename = basename($filename);
        if (!empty($filename) && isset($_FILES['attachment']['tmp_name'][$i])) {
            $tmp = $_FILES['attachment']['tmp_name'][$i];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp','pdf','doc','docx','xls','xlsx','txt','csv','zip'];
            if (in_array($ext, $allowed)) {
                $unique = uniqid('attach_', true) . '.' . $ext;
                $path = $uploadDir . $unique;
                if (move_uploaded_file($tmp, $path)) {
                    $uploadedFiles[] = [
                        'file_name' => $unique,
                        'file_path' => $path,
                        'file_type' => $ext
                    ];
                }
            }
        }
    }
}

$serializedAttachments = serialize($uploadedFiles);


// === STEP 3: INSERT MAIN RECORD (prepared stmt) ===
$stmt1 = mysqli_prepare($conn, "
    INSERT INTO retail_communication_demo
    (`to`, `rc_no`, `subject`, `complete_subject`, `content`, `attachment`, `row_created_on`, `status`)
    VALUES (?, ?, ?, ?, ?, ?, ?, '1')
");

if (!$stmt1) die("❌ Prepare failed: " . mysqli_error($conn));

mysqli_stmt_bind_param(
    $stmt1, 'sssssss',
    $communication_to,
    $rc_no,
    $subject_bucket,
    $complete_subject,
    $content,
    $serializedAttachments,
    $created_on
);

if (!mysqli_stmt_execute($stmt1)) {
    die("❌ Error inserting main record: " . mysqli_stmt_error($stmt1));
}

mysqli_stmt_close($stmt1);
echo "✅ Main record inserted successfully.<br>";


// === STEP 4: TRANSLATION INSERTS ===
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

$stmt2 = mysqli_prepare($conn, "
    INSERT INTO retail_comutination_converted_language
    (`rc_no`, `language`, `content`, `row_created_on`, `status`)
    VALUES (?, ?, ?, ?, '1')
");

if (!$stmt2) die("❌ Prepare failed for translations: " . mysqli_error($conn));

foreach ($languages as $langCode => $langName) {

    if ($langCode === 'en') {
        $translated = $content; // English: original
    } else {
        list($translated, $err) = translateTextAPI($apiKey, 'en', $langCode, $content);
        if (!$translated) {
            echo "⚠️ Translation failed for $langName ($langCode): $err<br>";
            continue;
        }
    }

    // normalize & decode special quotes
    $translated = html_entity_decode($translated, ENT_QUOTES, 'UTF-8');
    $translated = str_replace(["’","‘","“","”"], ["'","'","\"","\""], $translated);

    mysqli_stmt_bind_param($stmt2, 'ssss', $rc_no, $langCode, $translated, $created_on);

    if (!mysqli_stmt_execute($stmt2)) {
        echo "❌ Insert failed for $langName ($langCode): " . mysqli_stmt_error($stmt2) . "<br>";
    } else {
        echo "✅ Inserted translation: $langName ($langCode)<br>";
    }
}

mysqli_stmt_close($stmt2);
mysqli_close($conn);

echo "<br>✅ All records inserted successfully.";
?>

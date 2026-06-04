<?php
// ==========================
// Retail Communication Controller (OOP Version)
// Handles file upload, Google Translate, and safe inserts
// ==========================

// === CONFIGURATION ===
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
umask(0000);

date_default_timezone_set('Asia/Kolkata');

// === DB CONNECTION (OOP) ===

// $conn->set_charset("utf8mb4");

$created_on = date('Y-m-d H:i:s');


// === GOOGLE TRANSLATE FUNCTION ===
function translateTextAPI($apiKey, $source, $target, $text, $format = 'html') {
    $endpoint = 'https://translation.googleapis.com/language/translate/v2?key=' . urlencode($apiKey);
    $payload = [
        'q'      => $text,
        'source' => $source,
        'target' => $target,
        'format' => $format
    ];
    $options = [
        'http' => [
            'method'  => 'POST',
            'header'  => "Content-Type: application/json; charset=utf-8\r\n",
            'content' => json_encode($payload, JSON_UNESCAPED_UNICODE)
        ]
    ];
    $response = file_get_contents($endpoint, false, stream_context_create($options));
    if ($response === false) return [null, 'API request failed'];

    $data = json_decode($response, true);
    if (isset($data['error'])) return [null, 'API error: ' . $data['error']['message']];

    return [$data['data']['translations'][0]['translatedText'] ?? null, null];
}

// === API Key ===
$apiKey = 'AIzaSyADfL1SI0mUp2CSIKjXJbzpO7136OrbWs4';


// === STEP 1: FETCH POST FIELDS ===
function sanitize_input($conn, $value) {
    return $conn->real_escape_string(trim($value ?? ''));
}

$communication_to = sanitize_input($conn, $_POST['communication_to']);
$rc_no            = sanitize_input($conn, $_POST['rc_no']);
$subject_bucket   = sanitize_input($conn, $_POST['subject_bucket']);
$complete_subject = sanitize_input($conn, $_POST['complete_subject']);
$content          = $_POST['content']; // Keep original formatting


// === STEP 2: FILE UPLOAD ===
$uploadDir = '../img/retail_communication_file/';
$uploadedFiles = [];

if (!empty($_FILES['attachment']['name'][0])) {
    foreach ($_FILES['attachment']['name'] as $i => $name) {
        $name = basename($name);
        $tmp  = $_FILES['attachment']['tmp_name'][$i];
        $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));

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

$serializedAttachments = serialize($uploadedFiles);


// === STEP 3: INSERT INTO retail_communication_demo ===
$sqlDemo = "
    INSERT INTO retail_communication_demo
    (`to`, `rc_no`, `subject`, `complete_subject`, `content`, `attachment`, `row_created_on`, `status`)
    VALUES (?, ?, ?, ?, ?, ?, ?, '1')
";

$stmtDemo = $conn->prepare($sqlDemo);
if (!$stmtDemo) die("❌ Prepare failed: " . $conn->error);

$stmtDemo->bind_param("sssssss", 
    $communication_to, 
    $rc_no, 
    $subject_bucket, 
    $complete_subject, 
    $content, 
    $serializedAttachments, 
    $created_on
);

if (!$stmtDemo->execute()) {
    die("❌ Error inserting main record: " . $stmtDemo->error);
}

$stmtDemo->close();
echo "✅ Main record inserted successfully.<br>";


// === STEP 4: TRANSLATION INSERTION ===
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

$stmtLang = $conn->prepare("
    INSERT IGNORE INTO retail_comutination_converted_language
    (`rc_no`, `language`, `content`, `row_created_on`, `status`)
    VALUES (?, ?, ?, ?, '1')
");
if (!$stmtLang) die("❌ Prepare failed for translations: " . $conn->error);

foreach ($languages as $langCode => $langName) {
    if ($langCode === 'en') {
        $translated = $content;
    } else {
        list($translated, $err) = translateTextAPI($apiKey, 'en', $langCode, $content);
        if (!$translated) {
            echo "⚠️ Translation failed for $langName ($langCode): $err<br>";
            continue;
        }
    }

    // Ensure proper text encoding and cleanup
    $translated = html_entity_decode(trim($translated), ENT_QUOTES, 'UTF-8');
    
    $stmtLang->bind_param("ssss", $rc_no, $langCode, $translated, $created_on);
    if (!$stmtLang->execute()) {
        echo "❌ Insert failed for $langName ($langCode): " . $stmtLang->error . "<br>";
    } else {
        echo "✅ Inserted translation: $langName ($langCode)<br>";
    }
}

$stmtLang->close();
$conn->close();

echo "<br>✅ All translations completed and saved successfully.";
?>

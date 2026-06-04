<?php

header('Content-Type: application/json');
// include '../includes/check.php';
include 'connection.php';

// $apiKey = 'AIzaSyADfL1SI0mUp2CSIKjXJbzpO7136OrbWs4'; // put your Google key
$apiKey = 'AIzaSyC3BA7RlrmZdQWOIBGzBHv5zz_hk1qx8kM';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = $_POST['text'] ?? '';
    $targetLang = $_POST['target_lang'] ?? 'hi';

    if (empty($text)) {
        echo json_encode(['success' => false, 'message' => 'No text provided']);
        exit;
    }

    function translate_v2($apiKey, $source, $target, $text, $format = 'html') {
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

    list($translated, $err) = translate_v2($apiKey, 'en', $targetLang, $text);

    if ($translated) {
        echo json_encode(['success' => true, 'translated' => $translated]);
    } else {
        echo json_encode(['success' => false, 'message' => $err ?: 'Translation failed']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}






















////////////////////////////////////////////////////////////////////////////////////////////////////////////////////




// header('Content-Type: application/json');
// include '../includes/check.php';
// include '../../includes/functions.php';

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $text = $_POST['text'] ?? '';
//     $targetLang = $_POST['target_lang'] ?? '';

//     if (empty($text) || empty($targetLang)) {
//         echo json_encode([
//             'success' => false,
//             'message' => 'Missing text or target language.'
//         ]);
//         exit;
//     }

//     // Call your translation function
//     $translated = translateHTMLPreservingTags($text, $targetLang);

//     if ($translated !== false) {
//         echo json_encode([
//             'success' => true,
//             'translated' => $translated
//         ]);
//     } else {
//         echo json_encode([
//             'success' => false,
//             'message' => 'Translation failed.'
//         ]);
//     }
// } else {
//     echo json_encode([
//         'success' => false,
//         'message' => 'Invalid request.'
//     ]);
// }

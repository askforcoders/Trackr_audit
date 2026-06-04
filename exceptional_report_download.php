<?php

umask(0000);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Validate input
$folder = basename($_GET['folder'] ?? '');
$file = basename($_GET['file'] ?? '');

if (!$folder || !$file) {
    http_response_code(400);
    exit("Invalid download request.");
}

$baseExportDir = realpath(__DIR__ . '/cron/exports/exception_reports');
$requestedFile = realpath("$baseExportDir/$folder/$file");

if (!$requestedFile || !is_file($requestedFile) || strpos($requestedFile, $baseExportDir) !== 0) {
    http_response_code(404);
    exit("File not found or access denied.");
}

header('Content-Description: File Transfer');
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . basename($requestedFile) . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($requestedFile));

ob_clean();
flush();
readfile($requestedFile);
exit;


// 27-06-2025 START


// $baseExportDir = __DIR__ . '/admin/trigger/exports/exception_reports/';
// $filePath = $baseExportDir . $folder . '/' . $file;

// if (!file_exists($filePath)) {
//     http_response_code(404);
//     exit("File not found.");
// }

// // Serve file securely
// header('Content-Description: File Transfer');
// header('Content-Type: application/octet-stream');
// header('X-Content-Type-Options: nosniff'); // <-- ADD THIS LINE
// header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
// header('Expires: 0');
// header('Cache-Control: must-revalidate');
// header('Pragma: public');
// header('Content-Length: ' . filesize($filePath));
// readfile($filePath);
// exit;

// 27-06-2025 END




// umask(0000);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// // Validate input
// $folder = basename($_GET['folder'] ?? '');
// $file = basename($_GET['file'] ?? '');

// if (!$folder || !$file) {
//     http_response_code(400);
//     exit("Invalid download request.");
// }

// // Your actual export folder path
// $baseExportDir = __DIR__ . '/admin/trigger/exports/exception_reports/';
// $filePath = $baseExportDir . $folder . '/' . $file;

// if (!file_exists($filePath)) {
//     http_response_code(404);
//     exit("File not found.");
// }

// // Serve file securely
// header('Content-Description: File Transfer');
// header('Content-Type: application/octet-stream');
// header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
// header('Expires: 0');
// header('Cache-Control: must-revalidate');
// header('Pragma: public');
// header('Content-Length: ' . filesize($filePath));
// readfile($filePath);
// exit;
?>

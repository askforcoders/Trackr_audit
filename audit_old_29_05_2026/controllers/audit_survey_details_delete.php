<?php
include '../includes/check.php';
include '../includes/functions.php';
header("Content-Type: application/json; charset=utf-8");

if (!empty($_POST['id'])) {
    $id = sanitize_input($conn, $_POST['id']);
    
    // Get all files associated with this survey
    $getFiles = mysqli_query($conn, "SELECT file_name FROM audit_servey_details WHERE audit_survey_id='$id' AND file_name IS NOT NULL AND file_name != ''");
    
    if ($getFiles && mysqli_num_rows($getFiles) > 0) {
        while ($row = mysqli_fetch_assoc($getFiles)) {
            if (!empty($row['file_name'])) {
                // Files are stored as comma-separated values, not JSON
                $files = explode(',', $row['file_name']);
                foreach ($files as $file) {
                    $file = trim($file); // Remove any whitespace
                    if (!empty($file)) {
                        $filePath = "../uploads/" . $file;
                        if (file_exists($filePath)) {
                            if (unlink($filePath)) {
                                // File deleted successfully
                                error_log("Deleted file: " . $filePath);
                            } else {
                                error_log("Failed to delete file: " . $filePath);
                            }
                        } else {
                            error_log("File not found: " . $filePath);
                        }
                    }
                }
            }
        }
    }

    // Delete child records
    $deleteDetails = mysqli_query($conn, "DELETE FROM audit_servey_details WHERE audit_survey_id='$id'");
    
    if (!$deleteDetails) {
        echo json_encode([
            'ok' => true,
            'success' => false,
            'message' => 'Failed to delete survey details: ' . mysqli_error($conn)
        ]);
        exit;
    }

    // Delete parent record
    $deleteSurvey = mysqli_query($conn, "DELETE FROM audit_servey WHERE id='$id'");

    if ($deleteSurvey) {
        echo json_encode([
            'ok' => true,
            'success' => true,
            'message' => 'Deleted successfully'
        ]);
    } else {
        echo json_encode([
            'ok' => true,
            'success' => false,
            'message' => 'Failed to delete survey: ' . mysqli_error($conn)
        ]);
    }
} else {
    echo json_encode([
        'ok' => true,
        'success' => false,
        'message' => 'No ID provided'
    ]);
}
?>
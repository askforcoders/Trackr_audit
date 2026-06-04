<?php 
include '../includes/check.php';
include '../includes/functions.php';

/* -------------------------
   Helper: sanitize array safely
-------------------------- */
function sanitize_array($conn, $data) {
    if (is_array($data)) {
        $clean = [];
        foreach ($data as $v) {
            $clean[] = sanitize_input($conn, $v); 
        }
        return $clean;
    }
    return sanitize_input($conn, $data);
}

/* -------------------------
   ALLOWED VALUES
-------------------------- */
$allowed_binary = ['0', '1'];

/* -------------------------
   SANITIZE INCOMING DATA
-------------------------- */
$ids    = sanitize_array($conn, $_POST['id']);
$view   = sanitize_array($conn, $_POST['view']);
$edit   = sanitize_array($conn, $_POST['edit']);
$verify = sanitize_array($conn, $_POST['verify']);
$insert = sanitize_array($conn, $_POST['insert']);
$delete = sanitize_array($conn, $_POST['delete']);

/* -------------------------
   PROCESS EACH ROW
-------------------------- */
for ($i = 0; $i < count($ids); $i++) {

    // Validate ID numeric
    if (!ctype_digit($ids[$i])) {
        continue;
    }

    // Validate only 0 or 1
    $v   = in_array($view[$i],   $allowed_binary) ? $view[$i]   : '0';
    $e   = in_array($edit[$i],   $allowed_binary) ? $edit[$i]   : '0';
    $vr  = in_array($verify[$i], $allowed_binary) ? $verify[$i] : '0';
    $ins = in_array($insert[$i], $allowed_binary) ? $insert[$i] : '0';
    $del = in_array($delete[$i], $allowed_binary) ? $delete[$i] : '0';

    /* -------------------------
       UPDATE QUERY
    -------------------------- */
    $sql = "UPDATE access_matrix SET
                `view`   = '$v',
                `edit`   = '$e',
                `verify` = '$vr',
                `insert` = '$ins',
                `delete` = '$del'
            WHERE id = '{$ids[$i]}'
            LIMIT 1";

    mysqli_query($conn, $sql);
}

echo 1;
?>

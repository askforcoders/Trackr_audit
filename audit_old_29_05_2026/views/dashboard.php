
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../includes/check.php';

switch ($_SESSION['user_category']) {
    case 'Audit Admin':
        // include 'audit_admin_dashboard.php';
        header("Location: audit_admin_dashboard.php");
        break;
    case 'Auditor':
        // include 'auditor_dashboard.php';
                header("Location: auditor_dashboard.php");
        break;
   
    default:
        include 'partials/dashboard_common.php';
}



// echo "Hello<br>";
echo "User Category ".$user_category;



?>
<?php
ob_start();
include '../includes/check.php';




?>
<!doctype html>
<html class="no-js" lang="en">

<head>
<title>TrackR - Dashboard</title>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
    .chart-container {
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
</style>
</head>

<body>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="pageHeading h2">Dashboard -  <?php echo $attstr;?></h1>
    </div>


















    
<?php
// $query = "SELECT register_name, file_name, icon FROM registers"; 
// $query = "SELECT r.register_name, r.file_name, r.icon
// FROM registers r
// JOIN user_mapped_registers umr ON r.id = umr.register_id
// JOIN users u ON u.id = umr.user_id
// WHERE u.id = '$user_id' AND umr.status='1'"; 
$query="SELECT * FROM `registers` WHERE `status`='1' AND `register_category`='1' ORDER BY `sequence_id`";
$result = $conn->query($query);

// Check if data existss
if ($result->num_rows > 0) {
    $registers = $result->fetch_all(MYSQLI_ASSOC);
} else {
    echo "No records found.";
}


?>

<style>
        .register-box {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 150px;
            background-color: #91171f; /* Theme color */
            color: white;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            transition: transform 0.2s;
        }

        .register-box:hover {
            transform: scale(1.05);
        }

        .register-box i {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .register-link {
            text-decoration: none !important;
            color: white;
        }

        .register-box h4 {
            margin-top: 10px;
        }
    </style>

<div class="container-fluid mt-5">
    <div class="row">
        <?php 
        
        
        if (isset($registers) && count($registers) > 0) 
        
        { 
            
            foreach ($registers as $register) { 
                
                ?>

             
                <div class="col-md-2 mb-4" onclick="showEmployeeModal('<?php echo htmlspecialchars($register['file_name'], ENT_QUOTES, 'UTF-8'); ?>', '<?php echo htmlspecialchars($register['id'], ENT_QUOTES, 'UTF-8'); ?>','<?php echo htmlspecialchars($store_id, ENT_QUOTES, 'UTF-8'); ?>')">
                    <a  class="register-link" >
                        <div class="register-box">
                            <div>
                                <i class="<?php echo htmlspecialchars($register['icon']); ?>"></i>
                                <h6><?php echo htmlspecialchars($register['register_name']); ?> Register</h6>
                            </div>
                        </div>
                    </a>
                </div>
            <?php } ?>
        <?php } else { ?>
            <p class="text-center">No registers available.</p>
        <?php } ?>
    </div>
</div>
</main>




<?php 


include '../includes/footer.php';
if (isset($conn)) {
    $conn->close();
}


?>


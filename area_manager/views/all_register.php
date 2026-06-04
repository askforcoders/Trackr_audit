<?php
ob_start();
include '../includes/check.php';




?>
<!doctype html>
<html class="no-js" lang="en">

<head>
<title>TrackR - All Register Report</title>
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
        <h1 class="pageHeading h2">All Register Report</h1>
    </div>


















    
<?php
// $query = "SELECT register_name, file_name, icon FROM registers"; 
// $query = "SELECT r.register_name, r.file_name, r.icon
// FROM registers r
// JOIN user_mapped_registers umr ON r.id = umr.register_id
// JOIN users u ON u.id = umr.user_id
// WHERE u.id = '$user_id' AND umr.status='1'"; 
$query="SELECT * FROM `registers` WHERE `status`='1'";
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

<div class="form-group row">
    <div class="col-md-2 mb-4">
         <a  class="register-link" href="alteration_report.php">
                        <div class="register-box">
                            <div>
                                <i class="fa-solid fa-cut"></i>
                                <h6>Alteration Report</h6>
                            </div>
                        </div>
                    </a>
    </div>


    <div class="col-md-2 mb-4">
         <a  class="register-link" href="footfall_report.php">
                        <div class="register-box">
                            <div>
                                  <i class="fa-solid fa-shoe-prints"></i>
                                <h6>Footfall Report</h6>
                            </div>
                        </div>
                    </a>
    </div>

 <div class="col-md-2 mb-4">
         <a  class="register-link" href="exchange_report.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fas fa-exchange-alt"></i>
                                <h6>Exchange Report</h6>
                            </div>
                        </div>
                    </a>
    </div>

        <div class="col-md-2 mb-4">
         <a  class="register-link" href="electricity_report.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fa-bolt"></i>
                                <h6>Electricity Report</h6>
                            </div>
                        </div>
                    </a>
    </div>


    
        <div class="col-md-2 mb-4">
         <a  class="register-link" href="generator_report.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fa-gas-pump"></i>
                                <h6>Generator Report</h6>
                            </div>
                        </div>
                    </a>
    </div>






     <div class="col-md-2 mb-4">
         <a  class="register-link" href="hk_sg_report.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fas fa-user-check"></i>
                                <h6>HK Attendance Report</h6>
                            </div>
                        </div>
                    </a>
    </div>

     <div class="col-md-2 mb-4">
         <a  class="register-link" href="lost_found_report.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fas fa-search"></i>
                                <h6>Lost & Found Report</h6>
                            </div>
                        </div>
                    </a>
    </div>


 <div class="col-md-2 mb-4">
         <a  class="register-link" href="scrap_report.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fas fa-recycle"></i>
                                <h6>Scrap Report</h6>
                            </div>
                        </div>
                    </a>
    </div>


    <div class="col-md-2 mb-4">
         <a  class="register-link" href="global_count_report.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fas fa-calculator"></i>
                                <h6>Global Count Report</h6>
                            </div>
                        </div>
                    </a>
    </div>


    
         <div class="col-md-2 mb-4">
         <a  class="register-link" href="pi_report.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fa-location-pin"></i>
                                <h6>PI Report</h6>
                            </div>
                        </div>
                    </a>
    </div>

   <!-- <div class="col-md-2 mb-4">
         <a  class="register-link" href="pi_report.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fa-location-pin"></i>
                                <h6>PI Report</h6>
                            </div>
                        </div>
                    </a>
    </div> -->

    
         <div class="col-md-2 mb-4">
         <a  class="register-link" href="key_movement_report.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fa-key"></i>
                                <h6>Key Movement Report</h6>
                            </div>
                        </div>
                    </a>
    </div>
    

    
         <div class="col-md-2 mb-4">
         <a  class="register-link" href="fmcg_price_mismatch_report.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fa-balance-scale-left"></i>
                                <h6>FMCG Price Mismatch </h6>
                            </div>
                        </div>
                    </a>
    </div>



</div>






</div>
</main>




<?php include '../includes/footer.php';?>


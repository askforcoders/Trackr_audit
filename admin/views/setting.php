<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
<title>TrackR - Setting</title>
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
        <h1 class="pageHeading h2">Setting</h1>
    </div>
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
         <a  class="register-link" href="employee_management.php">
                        <div class="register-box">
                            <div>
                                <i class="fa-solid fa-user-gear"></i>
                                <h6>Employee Management</h6>
                            </div>
                        </div>
                    </a>
    </div>


    <div class="col-md-2 mb-4">
         <a  class="register-link" href="pi_setting.php">
                        <div class="register-box">
                            <div>
                                  <i class="fa-solid fa-project-diagram"></i>
                                <h6>PI Management</h6>
                            </div>
                        </div>
                    </a>
    </div>



        <div class="col-md-2 mb-4">
         <a  class="register-link" href="store_new.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fa-store"></i>
                                <h6>Store Management</h6>
                            </div>
                        </div>
                    </a>
    </div>


    
        <div class="col-md-2 mb-4">
         <a  class="register-link" href="user_management.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fa-users-gear"></i>
                                <h6>User Management</h6>
                            </div>
                        </div>
                    </a>
    </div>



     <div class="col-md-2 mb-4">
         <a  class="register-link" href="login_history.php">
                        <div class="register-box">
                            <div>
                                   <i class="fa-solid fa-user-lock"></i>
                                <h6>Login Management</h6>
                            </div>
                        </div>
                    </a>
    </div>


       <div class="col-md-2 mb-4">
         <a  class="register-link" href="register_toggle.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fa-sliders"></i>
                                <h6>Register Toggle</h6>
                            </div>
                        </div>
                    </a>
    </div>

    <div class="col-md-2 mb-4">
         <a  class="register-link" href="tracker_toggle.php">
                        <div class="register-box">
                            <div>
                                 <i class="fa-solid fa-sliders"></i>
                                <h6>Tracker Toggle</h6>
                            </div>
                        </div>
                    </a>
    </div>

         <div class="col-md-2 mb-4">
         <a  class="register-link" href="operational_dashboard_creation.php">
                        <div class="register-box">
                            <div>
                                 <i class="fas fa-chart-line"></i>
                                <h6>Operation Dashboard</h6>
                            </div>
                        </div>
                    </a>
    </div>


     <div class="col-md-2 mb-4">
         <a  class="register-link" href="fmcg_price_mismatch_division_department_controll_setting.php">
                        <div class="register-box">
                            <div>
                                 <i class="fas fa-balance-scale-left"></i>
                                <h6>FMCG Price Mismatch</h6>
                            </div>
                        </div>
                    </a>
    </div>

   <div class="col-md-2 mb-4">
         <a  class="register-link" href="department.php">
                        <div class="register-box">
                            <div>
                                 <i class="fas fa-building"></i>
                                <h6>All Department</h6>
                            </div>
                        </div>
                    </a>
    </div>

    
                 <!-- <div class="col-md-2 mb-4">
                    <a class="register-link" href="festive_checklist.php">
                        <div class="register-box">
                            <div>
                                <i class="fas fa-check-square"></i>
                                <h6>Festive Checklist</h6>
                            </div>
                        </div>
                    </a>
                </div> -->

                   <div class="col-md-2 mb-4">
                    <a class="register-link" href="festive_question_bank_set.php">
                        <div class="register-box">
                            <div>
                                <i class="fas fa-check-square"></i>
                                <h6>Festive Checklist</h6>
                            </div>
                        </div>
                    </a>
                </div>


</div>






</div>
</main>




<?php include '../includes/footer.php';?>


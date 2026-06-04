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
    <?php 
    
    include '../includes/navbar.php'; 
    
    
    ?>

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

<body style="background-color: #fff !important;">

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">




    <div class="container-fluid">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeadingx h2">DASHBOARD <b> Audit</b></h1>

            <?php echo $user_category;?>
        </div>



    </main>




    <?php include '../includes/footer.php';?>
<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Exchange</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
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
            <h1 class="pageHeading h2">Exchange Register</h1>
        </div>
                










        <ul class="nav nav-tabs nav-justified">
  <li class="nav-item">
    <a class="nav-link active" data-toggle="tab" href="#home">Create Data</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#menu1">Existing data</a>
  </li>
 
</ul>

<div class="tab-content">
  <div class="tab-pane container-fluid active" id="home">
    <br>
    <form method="POST" action="../controllers/power_add.php"> 
    


  </div>
  <div class="tab-pane container-fluid fade" id="menu1">
    <br> 
    <?php

    ?>
  </div>

</div>




















            </main>
 

            <?php
include '../includes/footer.php';
?>
  
  
  
<!--   
  
  generate a core php without oop type form submit code for the above form and database creation code for the above form , add a coloumn in the db table named "user_id", it will not be entered through the form but will be add in the php code, the 'created_at' coloumn in the db must be DATETIME
  
  -->
  
<!--   
  
  
  generate html table by fetching data from the table "   generator_records"  having coloumn "id 	generator_date 	store_opening_time 	gen_opening_meter_reading 	gen_closing_meter_reading 	user_id 	created_at 	" using core php without oop, add a line in the php code [$user_id=$row["user_id"]; $user_name=singleRowFromTable($conn, "SELECT * FROM users WHERE id='$user_id'", "first_name");] and instead of  row['user_id'] in the table row show $user_name
   -->
  
  
  
  
   generate a core php without oop type form submit code for the above form and database creation code for the above form , add a coloumn in the db table named "user_id", it will not be entered through the form but will be add in the php code, the 'created_at' coloumn in the db must be DATETIME, generate html table by fetching data from the above table using core php without oop, add a line in the php code [$user_id=$row["user_id"]; $user_name=singleRowFromTable($conn, "SELECT * FROM users WHERE id='$user_id'", "first_name");] and instead of  row['user_id'] in the table row show $user_name
  
  
  





   this is the json of mysql database tables of the data entry forms i have created for my php html web application. i wand to generate a dashboard for the admin panel for each and every register. use php to connect the chart.js chart to each and every register. the dashboard will be vericaly scrolled to show all the charts, user bootstrap 4, 2 charts should be shown in each row. give entire code with php files no placeholder for codes shall be there,wrap a bootstrap card around every chart and write the name of the chart on the box
  
  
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
    
    <style>
    .chart-container {
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }
    
/*    #sidebarMenu {*/
/*    min-height: 100vh;*/
/*}*/




@media (max-width: 768px) {
    #sidebarMenu {
        position: fixed;
        left: -250px;
        width: 250px;
        top: 0;
        height: 100vh;
        transition: 0.3s;
        z-index: 1000;
    }

    #sidebarMenu.active {
        left: 0;
    }
}
    </style>












</head>

<body style="background-color: #fff !important;">
<?php 
    include '../includes/navbar.php'; ?>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">





        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            
              <!-- ✅ ADD BUTTON HERE -->
    <!--<button id="toggleSidebar"  class="btn btn-primary d-md-none" type="button" data-toggle="collapse" data-target="#sidebarMenu">-->
    <!--    ☰ -->
    <!--</button>-->
    
    
    <button class="menu-toggle" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>

            <h1 class="pageHeadingx h2">DASHBOARD <b> Audit</b></h1>
        </div>

    <div class="container-fluid">

    </main>




    <?php include '../includes/footer.php';?>
    
    
   <script>
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("toggleSidebar").addEventListener("click", function () {
        document.getElementById("sidebarMenu").classList.toggle("active");
    });
});


function toggleSidebar() {
    document.querySelector(".sidebar").classList.toggle("active");
}


</script>
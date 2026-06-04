<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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
            <h1 class="pageHeadingx h2">DASHBOARD <b> <?php echo $attstr;?></b></h1>
        </div>

















        <style>
  .running-message {
    width: 100%;
    overflow: hidden;
    white-space: nowrap;
    background: linear-gradient(45deg,rgb(230, 175, 46, 0.2),rgb(61, 52, 139, 0.2), rgba(255,255,0,0.2));

    color:#3d3d3d;
    font-weight: bold;
    font-size: 20px;
    padding: 10px 0;
    position: relative;
    border-radius: 10px;
    /* box-shadow: 5px 5px 15px rgba(77, 0, 0, 0.3); */

  }

  .running-message span {
    display: inline-block;
    padding-left: 100%;
    animation: scroll-text 10s linear infinite;
  }

  @keyframes scroll-text {
    0% {
      transform: translateX(0);
    }
    100% {
      transform: translateX(-100%);
    }
  }
</style>



<div class="running-message">
  <!-- <span>Congratulation !!! VMart has crossed 500 stores.</span> -->
  <span>Congratulation !!! VMart has reached the milestone of 500 Stores.</span>
</div>
</div>
  


<style>
    .regB {
        position: relative;
        /* background-color: #FFF; */
        background: linear-gradient(135deg, rgba(230, 175, 46, 0.2), rgba(61, 52, 139, 0.2), rgba(230, 175, 46, 0.2));
        border-radius: 10px;
        text-align: center;
        /* box-shadow: 5px 5px 15px rgba(77, 0, 0, 0.1); */
        padding: 20px;
        border: 1px solid transparent;
        transition: all 0.5s ease;
        overflow: hidden;
    }

    .regB img {
        width: 100%;
        transition: transform 0.5s ease;
        display: block;
    }






    /* Overlay Layer */
    .regB::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(45deg, rgba(230, 175, 46, 0.2), rgba(61, 52, 139, 0.2), rgba(255,255,0,0.2));
        opacity: 0;
        transition: opacity 0.5s ease;
        pointer-events: none; /* Allows clicks to pass through */
    }

    /* .regB:hover::after {
        opacity: 0.5;
    } */

    .regB:hover img {
        transform: scale(1.1);
    }

    .regBText {
        font-weight: 700;
        color: #3d3d3d;
        transition: all 0.5s ease;
    }

    .regB img {
    max-height: 90px;  /* You can adjust 120px as per your requirement */
    width: auto;
    margin: 0 auto;
    display: block;
}



</style>



<style>
                    .carback {
                        background-color: #91171f;
                        color: white;
                    }
                    .limelight-regular {
                        font-family: "Limelight", serif;
                        font-weight: 400;
                        font-style: normal;
                    }
                </style>



        <div class="container-fluid mt-4">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <a href="all_register.php" class="text-dark text-decoration-none">
                        <div class="regB" style="">
                            <div>
                                <img src="../img/allregisters.svg" />
                                <h6 class="regBText">All Register</h6>
                            </div>
                        </div>
                    </a>
                </div>





                <div class="col-md-3 mb-3">
                    <a href="page1.php" onclick="loadModal(2);" data-toggle="modal" data-target="#modal2"
                        class="text-dark text-decoration-none">


                        <div class="regB">
                            <div>
                            <img src="../img/trackers.svg" />
                                <h6 class="regBText">All Trackers</h6>
                            </div>
                        </div>


                    </a>
                </div>







                <div class="col-md-3 mb-3">
                    <a href="page1.php" onclick="loadModal(3);" data-toggle="modal" data-target="#modal3"
                        class="text-dark text-decoration-none">


                        <div class="regB">
                            <div>
                            <img src="../img/festivechecklist.svg" />
                                <h6 class="regBText">Festive Checklist</h6>
                            </div>
                        </div>


                    </a>
                </div>











                <div class="col-md-3 mb-3">
                    <a href="page1.php" onclick="loadModal(4);" data-toggle="modal" data-target="#modal4"
                        class="text-dark text-decoration-none">


                        <div class="regB">
                            <div>
                            <img src="../img/tenc.svg" />
                                <h6 class="regBText">SOP 10 commandments</h6>
                            </div>
                        </div>


                    </a>
                </div>













                <div class="col-md-3 mb-3">
                    <a href="page1.php" onclick="loadModal(5);" data-toggle="modal" data-target="#modal5"
                        class="text-dark text-decoration-none">


                        <div class="regB">
                            <div>
                            <img src="../img/escalation.svg" />
                                <h6 class="regBText">Escalation Matrix</h6>
                            </div>
                        </div>


                    </a>
                </div>





































































                

                <div class="col-md-3 mb-3">
                    <a href="page1.php" data-toggle="modal" data-target="#modal6"
                        class="text-dark text-decoration-none">


                        <div class="regB">
                            <div>
                            <img src="../img/allP2.svg" />
                                <h6 class="regBText">All Portals Library</h6>
                            </div>
                        </div>


                    </a>
                </div>


                <style>
.logo {
  width: 120px;
  height: auto;
  /* filter: grayscale(100%) brightness(90%) contrast(120%); */
}
</style>




<style>
    .register-box2 {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 150px;
        background-color:#fff;
        color: white;
        border-radius: 10px;
        border: 1px solid black;
        text-align: center;
        margin-bottom: 20px;
        transition: transform 0.2s;
    }

    .register-box2:hover {
        transform: scale(1.05);
    }

    .register-box2 i {
        font-size: 30px;
        margin-bottom: 10px;
    }

    .register-link {
        text-decoration: none !important;
        color: white;
    }

    .register-box2 h4 {
        margin-top: 10px;
    }


    </style>



<style>
    .modal-fullscreen {
        width: 100%;
        max-width: 100%;
        height: 100%;
        margin: 0;
    }
    .modal-fullscreen .modal-content {
        height: 100%;
        border: none;
        border-radius: 0;
    }
</style>



                <div class="modal fade" id="modal6" tabindex="-1" role="dialog" aria-labelledby="modalLabel6"
                    aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-fullscreen modal-dialog-centered" role="document">
                        <div class="modal-content">
                        <!-- style="background-color:#91171f;" -->

                        <div class="modal-header">
        <h3 class="modal-title"><b>All Portal Tracker</b></h3>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>


                            <div class="modal-body" >
                                <div class="row">


                                  

                                    <div class="col-md-2 mb-3">
                                        <a href="https://vmart.peoplestrong.com/altLogin.jsf" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image6.png" height="40" class="img logo" alt="Cinque Terre"> 
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    


                                    
                                    <div class="col-md-2 mb-3">
                                        <a href="https://vmart.wooqer.com/" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                  <img src="../img/portal_logo/image10.png" height="40" class="img logo" alt="Cinque Terre"> 
                                                    <!-- <h6>Wooqer</h6> -->
                                                </div>
                                            </div>
                                        </a>
                                    </div>


                                    
                                    <div class="col-md-2 mb-3">
                                        <a href="https://consumerhelpline.gov.in/company/index.php" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                 <img src="../img/portal_logo/image4.png" height="40" class="img logo" alt="Cinque Terre"> 
                                                    <!-- <h6>Ingram-Nch</h6> -->
                                                </div>
                                            </div>
                                        </a>
                                    </div>




                                    <div class="col-md-2 mb-3">
                                        <a href="http://10.0.0.55:8000/" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                     <img src="../img/portal_logo/image7.png" height="40" class="img logo" alt="Cinque Terre"> 
                                                    <!-- <h6>Tableu</h6> -->
                                                </div>
                                            </div>
                                        </a>
                                    </div>








                                    <div class="col-md-2 mb-3">
                                        <a href="https://fams.vmart.co.in/webfamslive" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image11.png" height="40" class="img logo" alt="Cinque Terre"> 
                                                    <!-- <h6>FAMS</h6> -->
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    


                                    
                                    <div class="col-md-2 mb-3">
                                        <a href="https://stores.vmartretail.com/dcc/login" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image2.png" height="40" class="img logo" alt="Cinque Terre"> 
                                                    <!-- <h6>Google Reviews</h6> -->
                                                </div>
                                            </div>
                                        </a>
                                    </div>


                                    
                                    <div class="col-md-2 mb-3">
                                        <a href="http://vsr.vmart.co.in/rt/Login.aspx" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image8.png" height="40" class="img logo" alt="Cinque Terre"> 
                                                    <!-- <h6>RT Login</h6> -->
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-md-2 mb-3">
                                        <a href="https://tsg.totalsolutions.in/auth/index.asp#login" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image12.png" height="40" class="img logo" alt="Cinque Terre"> 
                                                    <!-- <h6>Mystery Shopper</h6> -->
                                                </div>
                                            </div>
                                        </a>
                                    </div>










                                    <div class="col-md-2 mb-3">
                                        <a href="https://dashboard.karnival.in/#/login" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image3.png" height="40" class="img logo" alt="Cinque Terre"> 
                                                    <!-- <h6>Karnival</h6> -->
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    


                                    
                                    <div class="col-md-2 mb-3">
                                        <a href="http://vsr.vmart.co.in/vsr/login.aspx" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image9.png" height="40" class="img logo" alt="Cinque Terre"> 
                                                    <!-- <h6>Store Requirement Portal</h6> -->
                                                </div>
                                            </div>
                                        </a>
                                    </div>




                                    <div class="col-md-2 mb-3">
                                        <a href="https://app.powerbi.com/groups/me/reports/b66df281-be4d-43cd-bc4f-a836a82e77d2/03c3b25e4300b79260a6?experience=power-bi&clientSideAuth=0" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image5.png" height="40" class="img logo" alt="Cinque Terre"> 
                                                    <!-- <h6>NPS Dashboard</h6> -->
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- <div class="col-md-2 mb-3">
                                        <a href="https://tinyurl.com/ycyux7rt" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image5.png" height="40" class="img logo" alt="Cinque Terre"> 
                                                 
                                                </div>
                                            </div>
                                        </a>
                                    </div> -->




                                    
                                    <div class="col-md-2 mb-3">
                                        <a href="https://limeroad.kapturecrm.com" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image1.png" height="40" class="img logo" alt="Cinque Terre"> 
                                                    <!-- <h6>Kapture</h6> -->
                                                </div>
                                            </div>
                                        </a>
                                    </div>



                                    <div class="col-md-2 mb-3">
                                        <a href="https://login.teamleaseregtech.com/Login" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image_13.png" height="40" class="img logo" alt="Cinque Terre"> 
                                                </div>
                                            </div>
                                        </a>
                                    </div>



                                    <div class="col-md-2 mb-3">
                                        <a href="https://hrms.vmart.co.in/" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image_15.JPG" height="40" class="img logo" alt="Cinque Terre"> 
                                                    <!-- <h6>Kapture</h6> -->
                                                </div>
                                            </div>
                                        </a>
                                    </div>


                                    <div class="col-md-2 mb-3">
                                        <a href="https://vcloud.vmart.co.in/Account/Login?ReturnUrl=%2F" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image_14.JPG" height="40" class="img logo" alt="Cinque Terre"> 
                                                    <!-- <h6>Kapture</h6> -->
                                                </div>
                                            </div>
                                        </a>
                                    </div>




<!--                                     
                                    <div class="col-md-2 mb-3">
                                        <a href="https://vcloud.vmart.co.in/Account/Login?ReturnUrl=%2F" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image_14.JPG" height="40" class="img logo" alt="Cinque Terre"> 
                                                </div>
                                            </div>
                                        </a>
                                    </div> -->




                                    
                                    <div class="col-md-2 mb-3">
                                        <a href="https://app.browntape.com/users/login" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image_16.JPG" height="40" class="img logo" alt="Cinque Terre"> 
                                                </div>
                                            </div>
                                        </a>
                                    </div>


                                    <div class="col-md-2 mb-3">
                                        <a href="https://alpha.fretron.com/auth" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image_17.JPG" height="40" class="img logo" alt="Cinque Terre"> 
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- <div class="col-md-2 mb-3">
                                        <a href="https://limeroad.kapturecrm.com" target="_blank" class="text-dark text-decoration-none">
                                            <div class="register-box2">
                                                <div>
                                                <img src="../img/portal_logo/image1.png" height="40" class="img logo" alt="Cinque Terre">  -->
                                                    <!-- <h6>Kapture</h6> -->
                                                <!-- </div>
                                            </div>
                                        </a>
                                    </div> -->





                                </div>
                            </div>
                        </div>
                    </div>
                </div>













































































                <div class="col-md-3 mb-3">
                    <a href="operational_dashboard.php" class="text-dark text-decoration-none">

                        
                        <div class="regB">
                            <div>
                               <img src="../img/opDash.svg" />
                                <h6 class="regBText">Operation  Dashboard</h6>
                            </div>
                        </div>


                    </a>
                </div>


<!-- <div class="col-md-3 mb-3"> 
    <a href="javascript:void(0);" class="text-dark text-decoration-none disabled-link">
        <div class="regB">
            <div>
                <img src="../img/opDash.svg" />
                <h6 class="regBText">Operation Dashboard</h6>
            </div>
        </div>
    </a>
</div> -->

<script>
    document.querySelector('.disabled-link').addEventListener('click', function(e) {
        e.preventDefault(); // Prevent any default action
        alert('This page is currently under development and will be available soon. We appreciate your patience.');
    });
</script>





























                <div class="col-md-3 mb-3">
                    <a href="page1.php" onclick="loadModal(8);" data-toggle="modal" data-target="#modal8"
                        class="text-dark text-decoration-none">


                        <div class="regB">
                            <div>
                            <img src="../img/store.svg" />
                                <h6 class="regBText">All Stores Contacts</h6>
                            </div>
                        </div>


                    </a>
                </div>

































                <div class="col-md-3 mb-3">
                    <a href="page1.php" onclick="loadModal(10);" data-toggle="modal" data-target="#modal9"
                        class="text-dark text-decoration-none">


                        <div class="regB">
                            <div>
                            <img src="../img/retailComm.svg"/>
                                <h6  class="regBText">Retail Communications</h6>
                            </div>
                        </div>


                    </a>
                </div>




                <div class="col-md-3 mb-3">
                    <a href="page1.php" onclick="loadModal(11);" data-toggle="modal" data-target="#modal9"
                        class="text-dark text-decoration-none">


                        <div class="regB" >
                            <div>
                            <img src="../img/coming.svg" />
                                <h6  class="regBText">Coming

                                    Soon</h6>
                            </div>
                        </div>


                    </a>
                </div>




                <div class="col-md-3 mb-3">
                    <a href="page1.php" onclick="loadModal(12);" data-toggle="modal" data-target="#modal9"
                        class="text-dark text-decoration-none">


                        <div class="regB">
                            <div>
                            <img src="../img/coming.svg" />
                                <h6  class="regBText">Coming

                                    Soon</h6>
                            </div>
                        </div>


                    </a>
                </div>






                <div class="col-md-3 mb-3">
                    <a href="page1.php" onclick="loadModal(13);" data-toggle="modal" data-target="#modal9"
                        class="text-dark text-decoration-none">


                        <div class="regB">
                            <div>
                            <img src="../img/coming.svg" />
                                <h6  class="regBText">Coming

                                    Soon</h6>
                            </div>
                        </div>


                    </a>
                </div>










            </div>
        </div>

























































































































































    </main>


    <?php
for ($i = 1; $i <= 13; $i++) {
    // if ($i == 2) continue; // Skip modal2, you already have it
    ?>

    <div class="modal fade" id="modal<?= $i ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel<?= $i ?>" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">

    <div class="modal-content">
    <div class="modal-header">
        <h3 class="modal-title"><b>Track-r</b></h3>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body" id="modal-content-<?= $i ?>">
        <div class="text-center p-5 text-muted">Coming Soon...</div>
    </div>
</div>
    </div>
</div>
<?php } ?>
    <script>
function loadModal(modalId) {
    const contentId = '#modal-content-' + modalId;

    $(contentId).html('<div class="text-center p-4 text-muted">Loading...</div>');

    $.ajax({
        url: 'load_modal_content.php', // Same page
        method: 'POST',
        data: { modal_id: modalId },
        success: function(response) {
            console.log("Hello");
            $(contentId).empty();
            $(contentId).html(response);
            console.log(response);
        },
        error: function() {
            $(contentId).html('<div class="text-danger p-4">Failed to load content.</div>');
        }
    });
}

</script>

    <?php include '../includes/footer.php';?>


    <?php
if (isset($conn)) {
    $conn->close();
}
?>
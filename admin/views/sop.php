<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - SOP</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> -->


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
            <h1 class="pageHeading h2">SOPs in Vernacular Languages</h1>
        </div>
                

<style>

.metamorphous-regular {
  font-family: "Metamorphous", serif;
  font-weight: 400;
  font-style: normal;
}

.limelight-regular {
  font-family: "Limelight", serif;
  font-weight: 400;
  font-style: normal;
}

.carback{
  background-color:#91171f;
  color:white;
}

a{
  color:inherit;
  text-decoration:none;
}

a:hover{
  color:inherit;
  text-decoration:none;
}

</style>




         <!-- <link href="https://fonts.googleapis.com/css2?family=Metamorphous&display=swap" rel="stylesheet"> -->
        <link href="https://fonts.googleapis.com/css2?family=Limelight&display=swap" rel="stylesheet">

        <div class="container mt-5">
        <div class="row">
            <?php 
            $languages = ["Hindi", "Odiya", "Kannada", "English", "Tamil", "Bengali", "Telugu", "Malayalam", "Assamese"];
            foreach ($languages as $lang) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card text-center shadow-sm" style="cursor:pointer;" onclick="loadFiles('<?php echo $lang; ?>')">
                        <div class="card-body carback">
                            <h3 class="card-title limelight-regular pt-2 "><b><?php echo $lang; ?></b></h3>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div> 




    <!-- <div class="container mt-5">
        <div class="row">
            <?php 
            $languages = [
                "Hindi" => "fa-language",
                "Odiya" => "fa-book",
                "Kannada" => "fa-font",
                "English" => "fa-globe",
                "Tamil" => "fa-align-left",
                "Bengali" => "fa-file-alt",
                "Telugu" => "fa-file-text",
                "Malayalam" => "fa-file-word",
                "Assamese" => "fa-scroll"
            ];
            foreach ($languages as $lang => $icon) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card text-center shadow-sm" style="cursor:pointer;" onclick="loadFiles('<?php echo $lang; ?>')">
                        <div class="card-body">
                            <i class="fa <?php echo $icon; ?> fa-2x mb-2"></i>
                            <h5 class="card-title"><?php echo $lang; ?></h5>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div> -->


    <!-- Modal -->
    <!-- <div class="modal fade" id="pdfModal" tabindex="-1" role="dialog" aria-labelledby="pdfModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfModalLabel">PDF Files</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <ul id="fileList" class="list-group"></ul>
                </div>
            </div>
        </div>
    </div> -->

    <div class="modal fade" id="pdfModal" tabindex="-1" role="dialog" aria-labelledby="pdfModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content" style='background-color:#450b0f; color:#fff; padding: 20px;'>
                <!-- <div class="modal-header">
                     <h5 class="modal-title" id="pdfModalLabel" style="text-align:center;">SOP Files</h5> 
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div> -->
                <div class="modal-body" >
                    <div class="row" id="fileList"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function loadFiles(language) {

          console.log(language);
            $.ajax({
                url: '../controllers/ajax/ajax_fetch_sop_files.php',
                type: 'POST',
                data: { language: language },
                success: function(response) {
                  console.log(response);
                    $('#fileList').html(response);
                    $('#pdfModalLabel').text(" SOPs in "+language+" language.");
                    $('#pdfModal').modal('show');
                }
            });
        }
    </script>
















            </main>
 

            <?php
include '../includes/footer.php';
?>
  
  
  
<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Escalation Matrix</title>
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
            <h1 class="pageHeading h2">Escalation Matrix</h1>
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
          
                <!-- <div class="col-md-4 mb-4">
                    <div class="card text-center shadow-sm" style="cursor:pointer;">
                        <div class="card-body carback">
                            <h3 class="card-title limelight-regular pt-2 "><b></b></h3>
                        </div>
                    </div>
                </div> -->
          
       
<!-- 
<table>
    <tr>
        <th>#</th>
        <th>File Name</th>
        <th>File Type</th>
        <th>Size (KB)</th>
        <th>Last Modified</th>
    </tr> -->

    <?php
    // Set the directory path
    $dir = "../pdfs/escalation_matrix_pdfs";  // Change this to your target folder

    // Check if directory exists
    if (is_dir($dir)) {
        // Open directory
        $files = scandir($dir);
        $count = 1;

        foreach ($files as $file) {
            // Skip '.' and '..'
            if ($file !== "." && $file !== ".." && $file !== "index.php") {
                $filePath = $dir . "/" . $file;
                $fileType = filetype($filePath);
                $fileSize = round(filesize($filePath) / 1024, 2); // Convert bytes to KB
                $lastModified = date("F d Y H:i:s", filemtime($filePath));

                // echo "<tr>
                //         <td>{$count}</td>
                //         <td><a href='{$filePath}' target='_blank'>{$file}</a></td>
                //         <td>{$fileType}</td>
                //         <td>{$fileSize}</td>
                //         <td>{$lastModified}</td>
                //       </tr>";

                echo '<div class="col-md-4 mb-4">
        <div class="card text-center shadow-sm" style="cursor:pointer;">
            <div class="card-body carback">
                <h5 class="card-title limelight-regular pt-2">
                    <a href="' . $dir . '/' . rawurlencode($file) . '" target="_blank">'
                        . htmlspecialchars(pathinfo($file, PATHINFO_FILENAME)) . // Remove .pdf
                    '</a>
                </h5>
            </div>
        </div>
    </div>';

    

        
        


                $count++;
            }
        }
    // } else {
    //     echo "<tr><td >Directory not found!</td></tr>";
    }
    ?>
<!-- </table> -->






</div>
    </div> 






            </main>
 

            <?php
include '../includes/footer.php';
?>
  
  
  
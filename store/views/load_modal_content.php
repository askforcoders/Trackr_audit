<?php
include '../includes/check.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modal_id'])) {
    $modal_id = intval($_POST['modal_id']);

    switch ($modal_id) {


        case 8: // Load all store contacts
            $sql = "SELECT id, store_name,region,`zone`, store_mobile_number, store_mail_id FROM stores WHERE `status` = 1 ORDER BY `store_name` ASC";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) > 0) {
                ?>
                <h4>?? All Stores Contact List</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm" id="storeTable">
                        <thead class="thead-dark">
                            <tr>
                                <th>#</th>
                                <th>Store Name</th>
                                <th>Region</th>
                                <th>Zone</th>
                                <th>Contact NO</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $c = 1;
                            while ($row = mysqli_fetch_assoc($result)) { ?>
                                <tr>
                                    <td><?= $c++; ?></td>
                                    <td><?= htmlspecialchars($row['store_name']); ?></td>
                                    <td><?= htmlspecialchars($row['region']); ?></td>
                                    <td><?= htmlspecialchars($row['zone']); ?></td>
                                    <td><?= htmlspecialchars($row['store_mobile_number']); ?></td>
                                    <td><?= htmlspecialchars($row['store_mail_id']); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <script>
                $(document).ready(function () {
                    $('#storeTable').DataTable({
                        pageLength: 10,
                        lengthChange: false
                    });
                });
                </script>
                <?php
            } else {
                echo "<p class='text-danger'>No stores found.</p>";
            }
            exit;

        case 4: // SOP 10 Commandments
            ?>
            <h4 class="mb-4">?? SOP 10 Commandments</h4>
            <div class="container">
                <div class="row">
                    <?php 
                    $languages = ["Hindi", "Odiya", "Kannada", "English", "Tamil", "Bengali", "Telugu", "Malayalam", "Assamese"];
                    foreach ($languages as $lang) { ?>
                        <div class="col-md-4 mb-4">
                            <div class="card text-center shadow-sm" style="cursor:pointer;" onclick="loadFiles('<?php echo $lang; ?>')">
                                <div class="card-body" style="background-color:#91171f; color:#fff;">
                                    <h3 class="card-title" style="font-family: 'Limelight', serif;"><b><?php echo $lang; ?></b></h3>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <!-- PDF Modal -->
            <div class="modal fade" id="pdfModal" tabindex="-1" role="dialog" aria-labelledby="pdfModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content" style='background-color:#450b0f; color:#fff; padding: 20px;'>
                        <div class="modal-body">
                            <div class="row" id="fileList"></div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                function loadFiles(language) {
                    $.ajax({
                        url: '../controllers/ajax/ajax_fetch_sop_files.php',
                        type: 'POST',
                        data: { language: language },
                        success: function(response) {
                            $('#fileList').html(response);
                            $('#pdfModal').modal('show');
                        }
                    });
                }
            </script>
            <?php
            exit;
            case 5: // Escalation Matrix
                $dir = "../pdfs/escalation_matrix_pdfs";
            
                ?>
                <h4 class="mb-4">?? Escalation Matrix PDFs</h4>
                <div class="container">
                    <div class="row">
                        <?php
                        if (is_dir($dir)) {
                            $files = scandir($dir);
                            $count = 1;
            
                            foreach ($files as $file) {
                                if ($file !== "." && $file !== ".." && $file !== "index.php") {
                                    $filePath = $dir . "/" . $file;
            
                                    echo '<div class="col-md-4 mb-4">
                                        <div class="card text-center shadow-sm" style="cursor:pointer;">
                                            <div class="card-body carback">
                                                <h5 class="card-title limelight-regular pt-2">
                                                    <a href="' . $filePath . '" target="_blank">'
                                                        . htmlspecialchars(pathinfo($file, PATHINFO_FILENAME)) .
                                                    '</a>
                                                </h5>
                                            </div>
                                        </div>
                                    </div>';
                                    $count++;
                                }
                            }
                        } else {
                            echo "<div class='col-12'><p class='text-danger'>Directory not found!</p></div>";
                        }
                        ?>
                    </div>
                </div>
            
                <link href="https://fonts.googleapis.com/css2?family=Limelight&display=swap" rel="stylesheet">
                <style>
                    .carback {
                        background-color: #91171f;
                        color: #ffff;
                    }
                    .limelight-regular {
                        font-family: "Limelight", serif;
                        font-weight: 400;
                        font-style: normal;
                    }
                    a{
                        color:#fff;
                    }
                </style>
                <?php
                 exit;
                case 2: // Show Image
                    // $imagePath = "../img/design_7.jpg";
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

<?php
            $sql = "SELECT register_name, file_name, icon FROM registers WHERE status = '1'  AND register_category = '2' ORDER BY id ASC";
            $result = $conn->query($sql);

            $count = 0;
            echo '<div class="row">';

            while ($row = $result->fetch_assoc()) {
                if ($count % 4 === 0 && $count !== 0) {
                    echo '</div><div class="row">';
                }

                $link = $row['file_name'];
                $title = $row['register_name'];
                $icon = !empty($row['icon']) ? $row['icon'] : 'fas fa-check-circle'; // Default icon if none

                ?>
                <div class="col-md-3 mb-3">
                    <a href="<?= $link ?>" class="register-link">
                        <div class="register-box">
                            <div>
                                <i class="<?= $icon ?>"></i>
                                <h6><?= htmlspecialchars($title) ?></h6>
                            </div>
                        </div>
                    </a>
                </div>
                <?php
                $count++;
            }
            echo '</div>';
            ?>



<!-- <div class="row">
      <div class="col-md-4 mb-4">
                    <a href="fmcg_de_tracker.php" class="register-link" >
                        <div class="register-box">
                            <div>
                                <i class="fas fa-shopping-cart"></i>
                                <h6>FMCG D&E Tracker</h6>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4 mb-4">
                    <a href="non_apps_dd_tracker.php" class="register-link" >
                        <div class="register-box">
                            <div>
                                <i class="fas fa-archive"></i>
                                <h6>Non-Apps D&D Tracker</h6>
                            </div>
                        </div>
                    </a>
                </div>


                <div class="col-md-4 mb-4">
                    <a href="snap_up_dd_tracker.php" class="register-link" >
                        <div class="register-box">
                            <div>
                                <i class="fas fa-magic"></i>
                                <h6>SnapUp D&D Tracker</h6>
                            </div>
                        </div>
                    </a>
                </div>



                
                 <div class="col-md-4 mb-4">
                    <a href="tracker_for_beauty_dd_tester.php" class="register-link" >
                        <div class="register-box">
                            <div>
                                <i class="fas fa-palette"></i>
                                <h6>Tracker for Beauty D&D / TESTER</h6>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4 mb-4">
                    <a href="all_tracker_tso_dd.php" class="register-link" >
                        <div class="register-box">
                            <div>
                                <i class="fas fa-box-open"></i>
                                <h6>TSO D&D</h6>
                            </div>
                        </div>
                    </a>
                </div>




                  <div class="col-md-4 mb-4">
                    <a href="store_incident_log_tracker.php" class="register-link" >
                        <div class="register-box">
                            <div>
                                <i class="fas fa-user-tie"></i>
                                <h6>Store Incident Log Tracker</h6>
                            </div>
                        </div>
                    </a>
                </div>


                 <div class="col-md-4 mb-4">
                    <a href="jwellery_hair_accessories_dd.php" class="register-link" >
                        <div class="register-box">
                            <div>
                                <i class="fa-solid fa-gem"></i>
                                <h6>Jwellery & Hair Accessories D&D Register</h6>
                            </div>
                        </div>
                    </a>
                </div>



                
                  <div class="col-md-4 mb-4">
                    <a href="unloading_payment_tracker.php" class="register-link" >
                        <div class="register-box">
                            <div>
                                <i class="fas fa-truck-loading"></i>
                                <h6>Unloading Payment Tracker</h6>
                            </div>
                        </div>
                    </a>
                </div>


                 <div class="col-md-4 mb-4">
                    <a href="canteen_fooding_tracker.php" class="register-link" >
                        <div class="register-box">
                            <div>
                                <i class="fa-solid fa-gem"></i>

                                <i class="fas fa-utensils"></i>  
                                <h6>Canteen Fooding Tracker</h6>
                            </div>
                        </div>
                    </a>
                </div>



 </div> -->



















                    <!-- <h4 class="mb-4"> All Tracker</h4> -->
                    <!-- <div class="text-center">
                        <img src="<?= $imagePath; ?>" alt="Escalation Matrix" class="img-fluid" style="max-width: 80%; border: 3px solid #91171f; border-radius: 10px; box-shadow: 2px 2px 12px rgba(0,0,0,0.2);">
                    </div> -->
                    <?php
                    exit;
                    case 7: // Show Image for Case 7
                        $imagePath = "../img/design_6.jpg"; // Change the path as per your image location
                        ?>



<style>
     .dashboard-container {
            border: 2px solid darkred;
            border-radius: 10px;
            padding: 05px 5px;
            /* margin: 05px auto; */
            max-width: 1100px;
            background-color: white;
        }

       
         /* body {
      margin: 0;
      background:#fffbfb;
      font-family: 'Segoe UI', sans-serif;
      padding: 50px 0;
    } */

    .scroll-wrapper {
      position: relative;
      height: 540px;
      margin: 0 auto;
    }

    .scroll-section {
      overflow-x: scroll;
      overflow-y: hidden;
      padding: 40px 0;
      height: 100%;
      user-select: none;
      cursor: grab;
      scroll-behavior: smooth;
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    .scroll-section::-webkit-scrollbar {
      display: none;
    }

    .card-track {
      display: flex;
      gap: 30px;
      padding: 10px 30px;
      width: max-content;
    }

    .report-card {
      flex: 0 0 auto;
      width: 280px;
      height: 460px;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 6px 18px rgba(255, 64, 64, 0.1);
      text-align: center;
      padding: 40px 20px;
      transition: box-shadow 0.2s;
    }

    .report-card:hover {
      box-shadow: 0 12px 28px rgba(116, 29, 29, 0.1);
    }

    .report-card img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      /* background: #ccc; */
      margin-bottom: 20px;
    }

    .report-card h4 {
      font-size: 26px;
      margin-bottom: 12px;
    }

    .report-card p {
      font-size: 16px;
      color: #555;
      margin-bottom: 8px;
    }

    .gradient-left,
    .gradient-right {
      position: absolute;
      top: 0;
      bottom: 0;
      width: 100px;
      z-index: 10;
      pointer-events: none;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 40px;
      font-weight: bold;
      color: #666;
    }

    .gradient-left {
      left: 0;
      background: linear-gradient(to right,#fffbfb, rgba(245,248,251,0));
    }

    .gradient-right {
      right: 0;
      background: linear-gradient(to left, #fffbfb, rgba(245,248,251,0));
    }


/* 
        .month-img {
            width: 100px;
            height: 100px;
            margin: 3px 0;
            position: relative;
            border: 3px solid lightblue;
            border-radius: 5px;
            z-index: 10;
        }

        .ytd-img {
            width: 220px;
            max-width: 100%;
            position: relative;
        }

        @media (max-width: 768px) {
            .month-img {
                width: 90px;
                margin: 8px;
            }

            .ytd-img {
                width: 150px;
            }
        } */
</style>
 <div class="container dashboard-container text-center">
<?php
  echo "<h4 align='center' style='color:#CD5D67'><b>Operation Dashboard</b></h4>";


$dummyData = [
  ["month" => "April - 2025", "percentage" => "90%", "summary" => "Sales exceeded forecast.", "link" => "https://docs.google.com/spreadsheets/d/1XJAAmhIZbrZ8Wpft4PLDjeM2HgiTpx2qAU-EgloEkPo/edit?usp=sharing"],
  ["month" => "May - 2025", "percentage" => "75%", "summary" => "Stable growth recorded.", "link" => "https://docs.google.com/spreadsheets/d/16cgJPKAQCvzHQAeEzZ4VWo50eFRRrKQVGoFxUDmhjsQ/edit?usp=sharing"],
  ["month" => "June - 2025", "percentage" => "65%", "summary" => "Minor dip in revenue.", "link" => "https://docs.google.com/spreadsheets/d/1_OFJhOm3Z_nWQf7-0KJ8odezVb8Xf5I8s9FotcIdrhE/edit?usp=sharing"],
  ["month" => "July - 2025", "percentage" => "80%", "summary" => "Recovery and steady rise.", "link" => "https://docs.google.com/spreadsheets/d/1DoMzXXJomH1fcXz_8JJXIoAwXygPvZZB5iRaEFia20M/edit?usp=sharing"],
  ["month" => "August - 2025", "percentage" => "50%", "summary" => "Holiday impact observed.", "link" => "https://docs.google.com/spreadsheets/d/16cgJPKAQCvzHQAeEzZ4VWo50eFRRrKQVGoFxUDmhjsQ/edit?usp=sharing"],
  ["month" => "September - 2025", "percentage" => "70%", "summary" => "Back on track.", "link" => "https://docs.google.com/spreadsheets/d/1IfuHzkzI9IaTYljazhhmPHubejqq1kz6OrzRoIjObs4/edit?usp=sharing"],
  ["month" => "October - 2025", "percentage" => "85%", "summary" => "Festive season boost.", "link" => "https://docs.google.com/spreadsheets/d/1S0iT0YW-k5v7im8MFBHGiP4AeDLwSTSVdKLSkJTg_fc/edit?usp=sharing"],
  ["month" => "November - 2025", "percentage" => "95%", "summary" => "Highest conversion rate.", "link" => "https://docs.google.com/spreadsheets/d/17gxaCB_EKkUznkNfNOJKP1uItO4gMBnaukBkJ5SAGBA/edit?usp=sharing"],
  ["month" => "December - 2025", "percentage" => "60%", "summary" => "Year-end inventory.", "link" => "https://docs.google.com/spreadsheets/d/1l9W8H00TxD-TZLlTLzmVMBM94vDesCP3W_MlXp-hk44/edit?usp=sharing"],
  ["month" => "January - 2026", "percentage" => "88%", "summary" => "New year momentum.", "link" => "https://docs.google.com/spreadsheets/d/1Tvbq5QuWQ4UqWshAOIcDKVDCw_4wh1_OFPAKiRJDQ2M/edit?usp=sharing"],
  ["month" => "February - 2026", "percentage" => "78%", "summary" => "Short month impact.", "link" => "https://docs.google.com/spreadsheets/d/1JzGAbo0_vsrquglXSt-wSQ5PVN-QRhQE7bT5P123kow/edit?usp=sharing"],
  ["month" => "March - 2026", "percentage" => "92%", "summary" => "Strong Q4 finish.", "link" => "https://docs.google.com/spreadsheets/d/1wL9Zf-XcHgQf_pi1VurcPpf9hxnpbgcDcHGSPE9KGvI/edit?usp=sharing"]
];
?>


<div class="row">
    <div class="col-12 scroll-wrapper">
      <div class="gradient-left"><</div>
      <div class="gradient-right">></div>

      <div class="scroll-section" id="scrollSection">
        <div class="card-track" id="cardTrack">
          <?php foreach ($dummyData as $item): ?>

  <a href="<?= htmlspecialchars($item['link']) ?>" target="_blank" class="text-dark text-decoration-none">
    <div class="report-card">
      <img src="../img/statistics.png" />
      <h4><b><?= htmlspecialchars($item['percentage']) ?></b></h4>
      <p><b><?= htmlspecialchars($item['month']) ?></b></p>
      <p><?= htmlspecialchars($item['summary']) ?></p>
    </div>
  </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

<script>
(function () {
const scrollContainer = document.getElementById("scrollSection");
let isDown = false;
let startX, scrollLeft;
let scrollSpeed = 0;

scrollContainer.addEventListener("mousedown", (e) => {
  isDown = true;
  startX = e.pageX - scrollContainer.offsetLeft;
  scrollLeft = scrollContainer.scrollLeft;
});

scrollContainer.addEventListener("mouseup", () => isDown = false);
scrollContainer.addEventListener("mouseleave", () => {
  isDown = false;
  scrollSpeed = 0;
});

scrollContainer.addEventListener("mousemove", (e) => {
  if (!isDown) {
    const bounds = scrollContainer.getBoundingClientRect();
    const x = e.clientX - bounds.left;
    const width = bounds.width;
    scrollSpeed = (x < width * 0.25) ? -30 : (x > width * 0.75) ? 30 : 0;
    return;
  }
  const x = e.pageX - scrollContainer.offsetLeft;
  const walk = (x - startX) * 1.5;
  scrollContainer.scrollLeft = scrollLeft - walk;
});

scrollContainer.addEventListener("touchstart", (e) => {
  startX = e.touches[0].pageX;
  scrollLeft = scrollContainer.scrollLeft;
});

scrollContainer.addEventListener("touchmove", (e) => {
  const x = e.touches[0].pageX;
  const walk = (x - startX) * 1.5;
  scrollContainer.scrollLeft = scrollLeft - walk;
});

function autoScrollLoop() {
  if (!isDown && scrollSpeed !== 0) {
    scrollContainer.scrollLeft += scrollSpeed;
  }
  requestAnimationFrame(autoScrollLoop);
}
autoScrollLoop();

})();
</script>


 <!-- <div class="row">
                    <div class="col-md-4 d-flex flex-column  justify-content-between">
                        <a href="https://docs.google.com/spreadsheets/d/1XJAAmhIZbrZ8Wpft4PLDjeM2HgiTpx2qAU-EgloEkPo/edit?usp=sharing"
                            target="_blank">
                            <img src="../img/operational_dashboard/Apr-25.JPG" alt="Apr" class="month-img"
                                style="margin-left:-180px"></a>

                        <a href="https://docs.google.com/spreadsheets/d/16cgJPKAQCvzHQAeEzZ4VWo50eFRRrKQVGoFxUDmhjsQ/edit?usp=sharing
" target="_blank">
                            <img src="../img/operational_dashboard/May-25.JPG" alt="May" class="month-img "
                                style="margin-left:-20px"></a>

                        <a href="https://docs.google.com/spreadsheets/d/1_OFJhOm3Z_nWQf7-0KJ8odezVb8Xf5I8s9FotcIdrhE/edit?usp=sharing
" target="_blank">
                            <img src="../img/operational_dashboard/Jun-25.JPG" alt="Jun" class="month-img "
                                style="margin-left:140px"></a>
                        <a href="https://docs.google.com/spreadsheets/d/1DoMzXXJomH1fcXz_8JJXIoAwXygPvZZB5iRaEFia20M/edit?usp=sharing
" target="_blank">
                            <img src="../img/operational_dashboard/Jul-25.JPG" alt="Jul" class="month-img "
                                style="margin-left:270px"></a>



                        <a href="https://docs.google.com/spreadsheets/d/16cgJPKAQCvzHQAeEzZ4VWo50eFRRrKQVGoFxUDmhjsQ/edit?usp=sharing
" target="_blank">
                            <img src="../img/operational_dashboard/Aug-25.JPG" alt="Aug" class="month-img "
                                style="margin-left:350px">
                        </a>

                        <a href="https://docs.google.com/spreadsheets/d/1IfuHzkzI9IaTYljazhhmPHubejqq1kz6OrzRoIjObs4/edit?usp=sharing
" target="_blank">
                            <img src="../img/operational_dashboard/Sep-25.JPG" alt="Sep" class="month-img"
                                style="margin-left:430px">
                        </a>
                    </div>














                
                    <div class="col-md-4 d-flex align-items-center justify-content-center">
                        
                        <a href="https://docs.google.com/spreadsheets/d/1Dx6Iyvja7fieZ-qx91knAWw6N16Z-QVqKEKzMxxgyvs/edit?usp=sharing"
                            target="_blank">

                            <img src="../img/operational_dashboard/YTD 25-26.JPG" alt="YTD" class="ytd-img"
                                style="margin-top:-450px">
                        </a>
                    </div>











                    <div class="col-md-4 d-flex flex-column align-items-start justify-content-between">
                        <a href="https://docs.google.com/spreadsheets/d/1wL9Zf-XcHgQf_pi1VurcPpf9hxnpbgcDcHGSPE9KGvI/edit?usp=sharing
" target="_blank">
                            <img src="../img/operational_dashboard/Mar-26.JPG" alt="Mar" class="month-img "
                                style="margin-left:220px"></a>

                        <a href="https://docs.google.com/spreadsheets/d/1JzGAbo0_vsrquglXSt-wSQ5PVN-QRhQE7bT5P123kow/edit?usp=sharing
" target="_blank">
                            <img src="../img/operational_dashboard/Feb-26.JPG" alt="Feb" class="month-img "
                                style="margin-left:160px"> </a>
                        <a href="https://docs.google.com/spreadsheets/d/1Tvbq5QuWQ4UqWshAOIcDKVDCw_4wh1_OFPAKiRJDQ2M/edit?usp=sharing
" target="_blank">
                            <img src="../img/operational_dashboard/Jan-26.JPG" alt="Jan" class="month-img"
                                style="margin-left:80px"></a>
                        <a href="https://docs.google.com/spreadsheets/d/1l9W8H00TxD-TZLlTLzmVMBM94vDesCP3W_MlXp-hk44/edit?usp=sharing
" target="_blank">
                            <img src="../img/operational_dashboard/Dec-25.JPG" alt="Dec" class="month-img "
                                style="margin-left:0px"></a>
                        <a href="https://docs.google.com/spreadsheets/d/17gxaCB_EKkUznkNfNOJKP1uItO4gMBnaukBkJ5SAGBA/edit?usp=sharing
" target="_blank">
                            <img src="../img/operational_dashboard/Nov-25 (1).JPG" alt="Nov" class="month-img"
                                style="margin-left:-80px"></a>
                        <a href="https://docs.google.com/spreadsheets/d/1S0iT0YW-k5v7im8MFBHGiP4AeDLwSTSVdKLSkJTg_fc/edit?usp=sharing
" target="_blank">
                            <img src="../img/operational_dashboard/Oct-25.JPG" alt="Oct" class="month-img"
                                style="margin-left:-190px">
                        </a>
                    </div>
                </div> -->
</div>

<!-- mycode end -->


















                        <!-- <h4 class="mb-4"> Design Image Preview</h4> -->
                        <!-- <div class="text-center">
                            <img src="<?= $imagePath; ?>" alt="Design Image" class="img-fluid" style="max-width: 80%; border: 3px solid #91171f; border-radius: 10px; box-shadow: 2px 2px 12px rgba(0,0,0,0.2);">
                        </div> -->
                        <?php
                        exit;
                        case 3: // Show Image for Case 3
                            $imagePath = "../img/design_8.jpg"; // Change the path if your image name/location is different
                            ?>
                            <!-- <h4 class="mb-4"> Design Image Preview</h4> -->
                            <!-- <div class="text-center">
                                <img src="<?= $imagePath; ?>" alt="Design Image" class="img-fluid" style="max-width: 80%; border: 3px solid #91171f; border-radius: 10px; box-shadow: 2px 2px 12px rgba(0,0,0,0.2);">
                            </div> -->

<style>
                    
                        .register-box {
                            width: 0;
                            height: 0;
                            border-left: 110px solid transparent;
                            border-right: 110px solid transparent;
                            border-bottom: 120px solid #91171f;
                            position: relative;
                            margin: 20px auto;
                            transition: transform 0.2s;
                            border-radius: 12px; /* This now works */
                            
                        }


                        .register-box .inner {
                            position: absolute;
                            top: 0;
                            left: -130px;
                            width: 270px;
                            height: 150px;
                            animation: bounce 2s infinite ease-in-out;
                            /* background-color: rgba(145, 23, 31, 0.9); Optional: to show the shape */
                        }

                        .register-box:hover .inner {
                            transform: scale(1.05);
                        }

                        .inner>div {
                            position: relative;
                            top: 55%;
                            left: 50%;
                            transform: translate(-50%, -60%);
                            color: white;
                            text-align: center;
                            width: 120px;
                        }

                        .inner i {
                            font-size: 30px;
                        }

                        .inner h6 {
                            margin-top: 6px;
                            font-size: 14px;
                        }

                        .register-link {
                            text-decoration: none !important;
                            color: white;
                        }

                        @keyframes bounce {

                            0%,
                            100% {
                                transform: translateY(0);
                            }

                            50% {
                                transform: translateY(-8px);
                            }
                        }

                        /* .inner { */
    /* border-radius: 10px; */
    /* background-color: rgba(255, 255, 255, 0.05); Optional glass effect */
/* } */
                    </style>


                    <?php
                    $sql = "SELECT id,register_name, file_name, icon FROM registers WHERE status = '1'  AND register_category = '3' ORDER BY id ASC";
                    $result = $conn->query($sql);

                    $count = 0;
                    echo '<div class="row">';

                    while ($row = $result->fetch_assoc()) {
                        if ($count % 4 === 0 && $count !== 0) {
                            echo '</div><div class="row">';
                        }

                        $id = $row['id'];
                        // $link = $row['file_name'];
                        $title = $row['register_name'];
                        $icon = !empty($row['icon']) ? $row['icon'] : 'fas fa-check-circle'; // Default icon if none
        
                        ?>


                        <div class="col-md-3 mb-4">
                            <a href="festive_checklist_for_store.php?festive_category=<?php echo $id;?>" class="register-link">
                                <div class="triangle-container">
                                    <div class="register-box">
                                        <div class="inner">
                                            <div>
                                                <i class="<?= $icon ?>"></i>
                                                <h6><?= html_entity_decode($title) ?></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>


                        <?php
                        $count++;
                    }
                    echo '</div>';
                    ?>









                            <?php
                            exit;
        default:
            echo "<div class='text-muted text-center p-5'>Coming Soon</div>";
            exit;
    }
}
?>

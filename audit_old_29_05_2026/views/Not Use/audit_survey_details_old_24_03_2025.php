<?php
include '../includes/check.php';
include '../includes/functions.php';
include '../includes/header.php';
include '../includes/navbar.php';

$audit_id = isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id']) : 0;

// Get list of all audits for left sidebar
$sql_list = "SELECT a.id, a.audit_id 
             FROM audit_servey a
             ORDER BY a.id DESC";
$result_list = mysqli_query($conn, $sql_list);

// If an audit is selected, fetch its details
$detail = null;
if ($audit_id > 0) {
  $sql_detail = "SELECT a.*, s.store_name, d.name AS dept_name
                   FROM audit_servey a
                   LEFT JOIN stores s ON s.id = a.store_id
                   LEFT JOIN departments d ON d.id = a.dept_id
                   WHERE a.id = $audit_id";
  $result_detail = mysqli_query($conn, $sql_detail);
  $detail = mysqli_fetch_assoc($result_detail);
}
?>
<style>
  main {
    overflow-y: auto;
    height: 100vh;
  }

  html,
  body {
    overflow: hidden;
    height: 100%;
  }

  .list-group-item.maroon {
    background-color: #fff;
    color: #000;
    border: 1px solid #ddd;
  }

  .list-group-item.maroon.active {
    background-color: #91171f !important;
    color: #fff !important;
    border-color: #6b161d;
  }

  .list-group-item.maroon:hover {
    background-color: #f8f8f8;
    color: #000;
  }

  .sidebar-scroll {
    max-height: 80vh;
    /* adjust as needed */
    overflow-y: auto;
    padding-right: 10px;
  }

  ul.breadcrumb {
    padding: 10px 16px;
    list-style: none;
    background-color: transparent;
  }

  ul.breadcrumb li {
    display: inline;
    font-size: 25px;
    /* background-color: #eee; */
    background-color: transparent;
  }

  ul.breadcrumb li+li:before {
    padding: 8px;
    color: black;
    content: "/\00a0";
  }

  ul.breadcrumb li a {
    color: #6b161d;
    text-decoration: none !important;
  }

  ul.breadcrumb li a:hover {
    color: #6b161d;
    text-decoration: underline;
  }
</style>

<body>
  <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
    <div
      class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
      <!-- <h1 class="pageHeading h2">Audit Survey</h1> -->
      <ul class="breadcrumb">
        <li><a href="audit_store_view.php">Audit Survey</a></li>
        <li>Audit Survey Details</li>

      </ul>
    </div>
    <div class="row">
      <div class="col-md-2 sidebar-scroll">
        <div class="mb-3">
          <input type="text" id="auditSearch" class="form-control" placeholder="Search Audit ID or Departments...">
        </div>

        <div class="list-group" id="auditList">
          <?php
          $sql_list = "
           SELECT 
          a.id, 
          a.audit_id,
          d.name AS dept_name
          FROM audit_servey a
          LEFT JOIN departments d ON d.id = a.dept_id WHERE a.status='1'
          ORDER BY a.id DESC";

          $result_list = mysqli_query($conn, $sql_list);
          if (mysqli_num_rows($result_list) > 0) {
            while ($row = mysqli_fetch_assoc($result_list)) {
              $active = ($row['id'] == $audit_id) ? 'active' : '';
              //  $text = "{$row['audit_id']} <small>{$row['dept_name']}</small>";
              $text = "
      <div class='justify-content-between'>
        <span>{$row['audit_id']}</span> <br>
        <span><small>{$row['dept_name']}</small></span>
      </div>";

              echo "<a href='audit_survey_details.php?id={$row['id']}' 
              class='list-group-item maroon list-group-item-action {$active}'>
              {$text}</a>";

             
            }
          } else {
            echo "<div class='list-group-item'>No audits found.</div>";
          }
          ?>
        </div>
      </div>

      <!-- RIGHT PANEL -->
      <div class="col-md-10 sidebar-scroll">
      
          
           <?php if ($detail) { ?>
          <div class="card">
            <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color: #91171f;">
              <div>
              <p> Audit Details For <?php echo $detail['audit_id']; ?></p></div>
<div><?php
               $statusBadge = getAuditStatusBadge($detail['status']);
               echo $statusBadge;
?></div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6"><strong>Store &nbsp &nbsp &nbsp &nbsp  &nbsp &nbsp &nbsp  &nbsp &nbsp&nbsp : &nbsp </strong> <?php echo $detail['store_name']; ?></div>
                <div class="col-md-6"><strong>Auditor  &nbsp &nbsp &nbsp &nbsp &nbsp:&nbsp</strong> <?php echo $detail['auditor_id']; ?></div>
              </div>
              <div class="row">
                <div class="col-md-6"><strong>Department  &nbsp &nbsp &nbsp &nbsp: &nbsp</strong> <?php echo $detail['dept_name']; ?></div>
                <div class="col-md-6"><strong>Audit Date  &nbsp &nbsp :&nbsp</strong>
                  <?php echo date('d M Y', strtotime($detail['audit_date'])); ?></div>
                  
                  
                <div class="col-md-6"><strong>Team Members &nbsp  : &nbsp</strong> <?php echo $detail['team_member_name']; ?>
              
              </div>
              </div>
            </div>
          </div>
          
          
          
          
          
          <br>
          <div class="row">
            <?php
            $c = 1;
            $questions_sql = "SELECT d.*, q.key_activity, q.maximum_marks, q.audit_parameter
                  FROM audit_servey_details d
                  JOIN questions_audit q ON q.id = d.question_id
                  WHERE d.audit_survey_id = $audit_id";
            $questions_res = mysqli_query($conn, $questions_sql);

            if (mysqli_num_rows($questions_res) > 0) {
              while ($q = mysqli_fetch_assoc($questions_res)) {
                // $files = json_decode($q['file_name'], true);
                // $files = "../uploads/".explode(",", $q['file_name']);

                $files = !empty($q['file_name']) ? explode(",", $q['file_name']) : [];





                ?>

                <div class="col-md-12 ">
                  <div class="card shadow">

                    <div class="card-header form-group row">
                      <div class="col-md-4">
                        <strong>Question <?= $c ?> &nbsp&nbsp: </strong> <?= htmlspecialchars($q['key_activity']) ?>&nbsp?
                      </div>
                      
                      <div class="col-md-4">
                        <p><strong> Repetitive Observations &nbsp&nbsp:&nbsp&nbsp</strong>
                          <?= htmlspecialchars($q['repetitive_observation']) ?></p>
                      </div>
                      
                      <div class="col-md-4">
                        <p><strong>Observation &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp &nbsp: &nbsp&nbsp</strong><?= htmlspecialchars($q['observation']) ?></p>
                      </div>
                      
                      
                      
                      
                      
                      <div class="col-md-4">
                        <p><strong>Max Marks &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp:</strong>&nbsp&nbsp<?= htmlspecialchars($q['maximum_marks']) ?>
                      </div>

                      
                      <div class="col-md-4">
                        <p><strong>Marks &nbsp&nbsp &nbsp&nbsp &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp:</strong>&nbsp&nbsp <?= htmlspecialchars($q['marks']) ?>
                      </div>
                      <div class="col-md-4">
                        <p><strong>HO Dependency &nbsp&nbsp :</strong>&nbsp&nbsp<?= htmlspecialchars($q['ho_dependency']) ?></p>
                      </div>
                      <div class="col-md-4">
                        <p><strong>Operational Remark :</strong> <br> <?= htmlspecialchars($q['remark']) ?></p>
                      </div>
                      
                      <div class="col-md-4">
                        <p><strong>SM Remark  &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp:</strong> <br> <?= htmlspecialchars($q['sm_remark']) ?></p>
                      </div>
                      
                      
                      
                      
                      <div class="col-md-4">
                        <p><strong>Files &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp:</strong><br>
                          <?php
                                          if (!empty($files)) {
    foreach ($files as $file) {
        $filePath = "../uploads/" . $file;  // ✅ correct folder
        $fileExt = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            echo "<a href='$filePath' target='_blank'>
                     <img src='$filePath' class='img-thumbnail mb-2' style='height:50px; width:100px;'>
                  </a> ";
        } else {
            echo "<a href='$filePath' target='_blank'>
                     <i class='fas fa-file-alt fa-3x text-muted mb-2 d-block'></i>
                  </a>";
        }
    }
} else {
    echo "<small style='color:red;'><b>No File</b></small>";
}
                          ?>

                      </div>

                    </div>

                  </div>
                  <br>
                </div>
                <?php
                $c++;
              }
            }
            ?>
          </div>
          
          
          
          
          
          
          
          
          
          
          
          
          
          
        <?php } else { ?>
          <div class="alert alert-info">Please select an audit to view details.</div>
        <?php } ?>
      </div>
    </div>
  </main>

  <script>
    $(document).ready(function () {
      $("#auditSearch").on("keyup", function () {
        var value = $(this).val().toLowerCase();
        $("#auditList a").filter(function () {
          var text = $(this).text().toLowerCase();
          $(this).toggle(text.indexOf(value) > -1);
        });
      });
    });
  </script>
  <?php include '../includes/footer.php'; ?>
</body>
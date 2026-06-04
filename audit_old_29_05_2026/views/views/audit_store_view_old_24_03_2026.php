<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
  <title>TrackR - Audit</title>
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

  <style>
    .card-header {
      background-color: #007bff;
      color: white;
    }

    .question-block {
      margin-bottom: 20px;
    }

    .nav-tabs .nav-item {
      flex: 1 1 50%;
      text-align: center;
    }

    /* Remove number input arrows */
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    input[type="number"] {
      -moz-appearance: textfield;
    }

      .btn-theme {background-color:#91171f;color:#fff;}
    .btn-theme:hover {background-color:#721019;color:#fff;}
  </style>

</head>

<body>

  <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
    <div
      class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
      <h1 class="pageHeading h2">Audit Survey</h1>
            
               <?php if ($_SESSION['user_category'] === 'Auditor'): ?><a href="audit_store.php"><button type="button" class="btn btn-theme">+ Audit Survey Form</button></a>
                 <?php endif; ?>
    </div>

   

        <div class="table-responsive">
          <table id="auditTable" class="table table-bordered table-striped">
            <thead>
              <tr>

        <th>#</th>
          <th>Audit NO</th>
          <th>Store</th>
          <th>Audit Date</th>
          <th>Department</th>
          <?php if (strtolower($_SESSION['user_category']) === 'audit admin'): ?>
              <th>Auditor Name</th>
              <th>Team Member</th>
            <?php endif; ?>
            
          <th>Created On</th>
          <th>Status</th>
          <th>Audit</th>
          <?php if (strtolower($_SESSION['user_category']) !== 'audit admin'): ?>
              <th>Action</th>
            <?php endif; ?>


              </tr>
            </thead>
            <tbody>
        
            </tbody>
          </table>
        </div>
    
      <script>


$('#auditTable').DataTable({
    "processing": true,
    "serverSide": true,
    "ajax": {
      "url": "../controllers/ajax/ajax_fetch_audit_table.php",
      "type": "POST",
      "error": function(xhr, error, thrown) {
          console.log("Error: ", xhr.responseText);
          alert("Error loading data: " + xhr.responseText);
      }
    },
    "columns": [
      { "data": "id" },
      { "data": "audit_id" },
      { "data": "store_name" },
      { "data": "audit_date" },
      { "data": "dept_name" },
      <?php if (strtolower($_SESSION['user_category']) ==='audit admin'): ?>
            { "data": "auditor_name" },
            { "data": "team_member_name"},
            <?php endif; ?>
      { "data": "row_created_on" },
      { "data": "status" },
      { "data": "actions" },
       <?php if (strtolower($_SESSION['user_category']) !== 'audit admin'): ?>
            { "data": "delete" }
        <?php endif; ?>
    ],
      "pageLength": 10,
    "lengthMenu": [[10, 20, 50, -1], [10, 20, 50, "All"]],
    "order": [[0, "desc"]]   // ✅ Default sort: first column (ID) descending

});


</script>





  </main>


  <?php
  include '../includes/footer.php';
  ?>
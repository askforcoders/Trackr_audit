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

    .btn-theme {
      background-color: #91171f;
      color: #fff;
    }

    .btn-theme:hover {
      background-color: #721019;
      color: #fff;
    }
    
    .pageHeading {
    margin: 0;
}







/*#auditTable {*/
/*    font-size: 13px;*/
/*}*/

/*#auditTable th {*/
/*    font-size: 13px;*/
/*    white-space: nowrap;*/
/*}*/

/*#auditTable td {*/
/*    padding: 6px 8px;*/
/*    vertical-align: middle;*/
/*}*/

  @media (max-width: 768px) {
      
      #auditTable {
    font-size: 13px;
}

#auditTable th {
    font-size: 13px;
    white-space: nowrap;
}

#auditTable td {
    padding: 6px 8px;
    vertical-align: middle;
}
  }


  </style>

</head>

<body>

  <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
<!--    <div-->
<!--      class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">-->
<!--         <button class="menu-toggle" onclick="toggleSidebar()">-->
<!--    <i class="fas fa-bars"></i>-->
<!--</button>-->
<!--      <h1 class="pageHeading h2">Audit Survey</h1>-->

<!--      <?php if ($_SESSION['user_category'] === 'Auditor'): ?><a href="audit_store.php"><button type="button"-->
<!--            class="btn btn-theme btn-sm">+ Audit Form</button></a>-->
<!--      <?php endif; ?>-->
<!--    </div>-->





<div class="d-flex justify-content-between align-items-center flex-wrap pt-3 pb-2 mb-3 border-bottom">

    <!-- ✅ LEFT SIDE -->
    <div class="d-flex align-items-center">

        <button class="menu-toggle mr-2" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>

        <h1 class="pageHeading h2 mb-0">Audit Survey</h1>

    </div>

    <!-- ✅ RIGHT SIDE -->
    <div>
        <?php if ($_SESSION['user_category'] === 'Auditor'): ?>
            <a href="audit_store.php">
                <button type="button" class="btn btn-theme btn-sm">
                    + Audit Form
                </button>
            </a>
        <?php endif; ?>
    </div>

</div>




    <!--<div class="table-responsive">-->
      <table id="auditTable" class="table table-sm" width="100%">
        <thead>
          <tr>

            <th>#</th>
            <th>Audit NO</th>
            <th>Store</th>
            <th>Audit Date</th>
            <!-- <th>Department</th> -->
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
    <!--</div>-->

    <script>


      $('#auditTable').DataTable({
        "processing": true,
        "serverSide": true,
        "lengthChange": false,
        "ajax": {
          "url": "../controllers/ajax/ajax_fetch_audit_table.php",
          "type": "POST",
          "data": {
            user_category: "<?php echo $_SESSION['user_category']; ?>",
            employee_code: "<?php echo $employee_code; ?>"
          },
          "error": function (xhr, error, thrown) {
            console.log("Error: ", xhr.responseText);
            alert("Error loading data: " + xhr.responseText);
          }
        },
        "columns": [
          { "data": "id" },
          { "data": "audit_id" },
          { "data": "store_name" },
          { "data": "audit_date" },
          // { "data": "dept_name" },
          <?php if (strtolower($_SESSION['user_category']) === 'audit admin'): ?>
            { "data": "auditor_name" },
            { "data": "team_member_name" },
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
        "order": [[0, "desc"]],
        "language": {
          "info": "Showing _START_ to _END_ of _TOTAL_ entries",
          "infoEmpty": "Showing 0 to 0 of 0 entries",
          "infoFiltered": "" // This removes the "(filtered from _MAX_ total entries)" part
        }
      });

      $(document).on('click', '.delete_survey', function () {
        let delete_id = $(this).data('id');
        console.log(delete_id);
        Swal.fire({
          title: 'Are you sure?',
          text: "Do you want to Delete this survey?",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#91171f',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Yes, delete it!',
          cancelButtonText: 'Cancel'
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: '../controllers/audit_survey_details_delete.php',
              type: 'POST',
              data: { id: delete_id },
              dataType: 'json', // Important: Expect JSON response
              success: function (response) {
                let r = typeof response === 'string' ? JSON.parse(response) : response;
                if (r.ok || r.success) {
                  Swal.fire({
                    title: 'Success!',
                    text: 'Survey deleted successfully',
                    icon: 'success',
                    confirmButtonColor: '#91171f',
                    timer: 1500,
                    showConfirmButton: true
                  }).then(() => {
                    $('#auditTable').DataTable().ajax.reload(null, false); // false = keep current page
                  });
                } else {
                  Swal.fire("Error", r.error || "Could not delete survey", "error");
                }
              },
              error: function (xhr, status, error) {
                console.error("Delete error:", xhr.responseText);
                Swal.fire("Error", "Server error occurred: " + error, "error");
              }
            });
          }
        });
      });
      
      
      
      function toggleSidebar() {
    document.querySelector(".sidebar").classList.toggle("active");
}
    </script>
  </main>


  <?php
  include '../includes/footer.php';
  ?>
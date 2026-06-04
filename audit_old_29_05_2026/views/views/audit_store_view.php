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



  <style>
    /* table */
    #auditTable {
      font-size: 18px;
    }



    /* ===== COMMON BUTTON ===== */
    .btn-theme {
      background-color: #91171f;
      color: #fff;
    }

    .btn-theme:hover {
      background-color: #721019;
      color: #fff;

    }

    /* ===== HEADING ===== */
    .pageHeading {
      font-size: 25px !important;
      font-weight: 600;
      white-space: nowrap;
      /* 🔥 important */

    }

    /* ===== DATATABLE GLOBAL ===== */

    /* compact table */
    .table-sm th,
    .table-sm td {
      white-space: nowrap;
    }

    /* search right */
    .dataTables_filter {
      text-align: right !important;
      margin-bottom: 2px !important;
    }

    /* hide "Search" label */
    /*.dataTables_filter label {*/
    /*    font-size: 0;*/
    /*}*/

    /* search input */
    /*.dataTables_filter input {*/
    /*    width: 140px !important;*/
    /*    height: 30px;*/
    /*    font-size: 13px;*/
    /*    padding: 4px 6px;*/
    /*}*/

    /* pagination right */
    /*.dataTables_wrapper .pagination {*/
    /*    justify-content: flex-end !important;*/
    /*}*/

    /* ===== MOBILE RESPONSIVE ===== */
    @media (max-width: 768px) {

      /* main {
        padding-left: 5px !important;
        padding-right: 5px !important;
    } */

      .pageHeading {
        font-size: 20px !important;
      }

      .menu-toggle {
        font-size: 14px;
        line-height: 1.5px;

      }

      .btn-theme {
        font-size: 12px;
        padding: 4px 8px;
      }

      /* table */
      #auditTable {
        font-size: 12px;
        min-width: 700px;
      }

      #auditTable th,
      #auditTable td {
        padding: 5px 6px;
        white-space: nowrap;
      }

      /* search */
      .dataTables_filter input {
        width: 110px !important;
        height: 25px;
        font-size: 12px;
      }

      /* pagination */
      .dataTables_paginate .page-link {
        padding: 4px 6px;
        font-size: 11px;
      }












      /* ===== ALL BUTTONS SMALL ===== */
      .btn,
      .btn-theme {
        font-size: 12px !important;
        padding: 4px 8px !important;
        line-height: 1.2;
        border-radius: 4px;
      }

      /* extra small buttons (if needed) */
      .btn-sm {
        font-size: 11px !important;
        padding: 3px 6px !important;
      }

      /* icon buttons */
      .btn i {
        font-size: 12px;
      }



      .dataTables_wrapper .top {
        flex-direction: row;
        /* keep in same row */
        justify-content: space-between;
      }

      .dataTables_info {
        font-size: 12px;
      }

      .dataTables_filter input {
        width: 110px !important;
        height: 25px;
        font-size: 12px;
      }

      /* ===== ALIGN PAGINATION RIGHT ===== */
      /*.dataTables_paginate {*/
      /*    float: right !important;*/
      /*    text-align: right !important;*/
      /*    margin-top: 5px;*/
      /*}*/



      /*.dataTables_wrapper .top {*/
      /*        flex-direction: column;*/
      /*        align-items: flex-start;*/
      /*        font-size: 12px;*/
      /*    }*/
    }
  </style>

</head>

<body>
  <?php include '../includes/navbar.php'; ?>
  <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4" style="margin-bottom:100px;">
    <div class="sticky-filters" id="sticky_filters">
      <div class="d-flex justify-content-between flex-nowrap align-items-center  pt-3 pb-2 mb-3 border-bottom">

        <!-- ✅ LEFT SIDE -->
        <div class="d-flex align-items-center">

          <button class="menu-toggle" onclick="toggleSidebar(event)">
            <i class="fas fa-bars"></i>
          </button>

          <h1 class="pageHeading mb-0">Audit Survey</h1>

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
      
    </div>

    <div class="table-responsive">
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
    </div>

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
        dom: '<"top d-flex justify-content-between align-items-center"i f>rt<"bottom d-flex justify-content-between align-items-center"lp><"clear">',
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








    </script>
  </main>


  <?php
  include '../includes/footer.php';
  ?>
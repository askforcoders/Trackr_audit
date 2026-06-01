<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Auditor Servey Assignment Panel</title>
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

        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2"> Auditor Servey Assignment Panel</h1>
        </div>


      
<?php
// fetch data
$sql = "SELECT * FROM audit_schedule ORDER BY created_on DESC";
$result = mysqli_query($conn, $sql);
?>
<div class="row">
    <div class="col-md-12">
        <button class="btn btn-primary mb-3" id="createBtn" style="float:right">+ Auditor Servey Assignment Creation</button>
        </div>
</div>


<table id="auditTable" class="table table-striped table-bordered table-sm" width="100%">
    <thead>
        <tr>
            <th>#</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Auditor</th>
            <th>Departments</th>
            <th>Created On</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
</table>




                <script>
                   $(document).ready(function () {
    $('#auditTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "../controllers/audit_servey_setting_full_controller.php",
            type: "POST",
            data: { action: "view" }
        },
        columns: [
            { data: 0 },
            { data: 1 },
            { data: 2 },
            { data: 3 },
            { data: 4 },
            { data: 5 },
            { data: 6 },
            { data: 7 }
        ]
    });
});










$(document).ready(function () {
    // Enable select2 for departments
    $('#department_id').select2({ width: "100%", placeholder: "Select Departments" });

    // CREATE button
    $(document).on("click", "#createBtn", function () {
        $("#auditForm")[0].reset();
        $("#formAction").val("insert");
        $("#audit_id").val("");
        $("#modalTitle").text("Create Audit Schedule");
        $("#department_id").val(null).trigger("change");
        $("#auditModal").modal("show");
    });

    // EDIT button
    $(document).on("click", ".editBtn", function () {
        $("#formAction").val("update");
        $("#audit_id").val($(this).data("id"));
        $("#modalTitle").text("Edit Audit Schedule");

        // fill fields from data- attributes
        $("#start_date_input").val($(this).data("start_date"));
        $("#end_date_input").val($(this).data("end_date"));
        $("#auditor_id").val($(this).data("auditor_id"));
        $("#status").val($(this).data("status"));

        let departments = $(this).data("department_id").toString().split(",");
        $("#department_id").val(departments).trigger("change");

        $("#auditModal").modal("show");
    });

    // SAVE button (AJAX + Swal)
    $("#saveBtn").on("click", function () {
        $.ajax({
            url: "../controllers/audit_servey_setting_full_controller.php",
            type: "POST",
            data: $("#auditForm").serialize(),
            success: function (response) {
                if (response.trim() === "success") {
                      $("#auditModal").modal("hide");
                    $("#auditTable").DataTable().ajax.reload();
                    Swal.fire({
                        icon: "success",
                        title: "Saved!",
                        text: "Audit schedule has been saved successfully.",
                        showConfirmButton: false,
                        timer: 1500
                    });
                  
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: response
                    });
                }
            }
        });
    });

// Soft Delete (Toggle Status) with SweetAlert2
$(document).on("click", ".deleteBtn", function () {
    let id = $(this).data("id");

    Swal.fire({
        title: "Are you sure?",
        text: "This record will be marked as DELETED and may not be used further!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#6b161d",
        cancelButtonColor: "#777777",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../controllers/audit_servey_setting_full_controller.php",
                { action: "delete", id: id },
                function (response) {
                    if (response.trim() === "success") {
                        Swal.fire({
                            icon: "success",
                            title: "Deleted!",
                            text: "The record has been marked inactive.",
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            $("#auditTable").DataTable().ajax.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: response
                        });
                    }
                }
            );
        }
    });
});




});



                </script>


            </div>
            <!--// for tab-content  -->
        </div>

        <div class='modal' id="auditModal">
            <div class='modal-dialog modal-lg'>
                <div class='modal-content'>
                    <div class='modal-header'>
                        <h4 class='modal-title'>Audit Schedule</h4>
                        <button type='button' class='close' data-dismiss='modal'>&times;</button>
                    </div>
                    <div class='modal-body'>
                        <form id="auditForm">
<input type="hidden" name="id" id="audit_id">
          <input type="hidden" name="action" id="formAction" value="insert">

                  <div class="form-group row">
                    <div class="col-md-4">  <label for="start_date_input">Start Date</label></div>
              <div class="col-md-8">
              
                <div class="input-group date" id="start_date" data-target-input="nearest">
                  <input type="text" id="start_date_input" name="start_date" class="form-control datetimepicker-input"
                    data-target="#from_date" required />
                  <div class="input-group-append" data-target="#start_date" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                  </div>
                </div>
              </div>
 </div>
  <div class="form-group row">
                    <div class="col-md-4">
                <label for="end_date_input">End Date</label>
                </div>
                 <div class="col-md-8">
                <div class="input-group date" id="end_date" data-target-input="nearest">
                  <input type="text" id="end_date_input" name="end_date" class="form-control datetimepicker-input"
                    data-target="#to_date" required />
                  <div class="input-group-append" data-target="#end_date" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                  </div>
                </div>
              </div>
            </div>

                    <script>
                        $(function () {
                          $('#start_date').datetimepicker({
        format: 'YYYY-MM-DD',
        minDate: moment().startOf('day'),
        icons: {
          time: 'fa fa-clock', date: 'fa fa-calendar',
          up: 'fa fa-arrow-up', down: 'fa fa-arrow-down',
          previous: 'fa fa-chevron-left', next: 'fa fa-chevron-right',
          today: 'fa fa-sun', clear: 'fa fa-trash', close: 'fa fa-times'
        }
      });

      $('#end_date').datetimepicker({
        format: 'YYYY-MM-DD',
        minDate: moment().startOf('day'),
        icons: {
          time: 'fa fa-clock', date: 'fa fa-calendar',
          up: 'fa fa-arrow-up', down: 'fa fa-arrow-down',
          previous: 'fa fa-chevron-left', next: 'fa fa-chevron-right',
          today: 'fa fa-sun', clear: 'fa fa-trash', close: 'fa fa-times'
        }
      });

      // Default Start Date = today
      $('#start_date').datetimepicker('date', moment());

      // Sync Main Dates
      $('#start_date').on('change.datetimepicker', function (e) {
        if (!e.date) return;
        $('#end_date').datetimepicker('minDate', e.date);
        const currentEnd = $('#end_date').datetimepicker('date');
        if (!currentEnd || currentEnd.isBefore(e.date)) {
          $('#end_date').datetimepicker('date', e.date.clone());
        }
      });

      $('#end_date').on('change.datetimepicker', function (e) {
        const s = $('#start_date').datetimepicker('date');
        if (e.date && s && e.date.isBefore(s)) {
          alert('End Date must be equal to or later than Start Date.');
          $('#end_date').datetimepicker('date', s.clone());
        }
      });
    });
                    </script>
                    <!-- Auditor -->
                    <div class='row mt-3'>
                        <div class='col-md-4'>
                            <label for='auditor_id'>Auditor</label>
                        </div>
                        <div class='col-md-8'>
                            <select class='form-control' name='auditor_id' id='auditor_id' required>
                                <option value=''>Select Auditor</option>
                                <?php
                                $sql = 'SELECT employee_code, name FROM `employee_code` WHERE `status`="1" AND `user_category_id` ="14"';
                                $result = mysqli_query($conn, $sql);
                                while ($row = mysqli_fetch_array($result)) {
                                    echo '<option value="'.$row['employee_code'].'">'.$row['name'].'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- Departments (Multiple) -->
                    <div class='row mt-3'>
                        <div class='col-md-4'>
                            <label for='department_id'>Departments</label>
                        </div>
                        <div class='col-md-8'>
                            <select multiple class='form-control' name='department_id[]' id='department_id' required>
                                <?php
                                $sql = 'SELECT id, name FROM departments WHERE `status`="1"';
                                $result = mysqli_query($conn, $sql);
                                while ($row = mysqli_fetch_array($result)) {
                                    echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
                                }
                                ?>
                            </select>
                            <small class='text-muted'>You can select multiple department</small>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class='row mt-3'>
                        <div class='col-md-4'>
                            <label for='status'>Status</label>
                        </div>
                        <div class='col-md-8'>
                            <select name='status' id='status' class='form-control'>
                                <option value='1'>Active</option>
                                <option value='2'>Inactive</option>
                            </select>
                        </div>
                    </div>

                
                </form>

                    </div>
                    <!-- Modal footer -->
                    <div class='modal-footer'>
                        <button type='button' class='btn btn-primary' id="saveBtn">Save</button>
                        <button type='button' class='btn btn-danger' data-dismiss='modal'>Close</button>
                    </div>

                </div>
            </div>
        </div>
        </div>
     
</main>
    <?php
    include '../includes/footer.php';
    ?>
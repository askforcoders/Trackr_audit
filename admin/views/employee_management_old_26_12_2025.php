<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

ob_start();
include '../includes/check.php';
$category_arr = [];




?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Employee Management</title>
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

    input[type="text"],
    input[type="date"],
    input[type="number"],
    select {
        padding: 10px;
        /* width: 300px; Fixed width for consistency */
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 4px;
        height: 45px;
        /* Fixed height to ensure consistent size */
        box-sizing: border-box;
        /* Ensures padding doesn't affect size */
    }

    .error {
        color: red;
        font-size: 14px;
        margin-top: 5px;
    }

    .digit-info {
        font-size: 14px;
        color: #555;
        margin-top: 5px;
    }

    .custom-download-btn {
    background-color: #91171F;
    color: #fff;
    border: 1px solid #91171F;
  }

  .custom-download-btn:hover {
    background-color: #7c121a;
    border-color: #7c121a;
    color: #fff;
  }

  .custom-download-btn i {
    color: #fff;
  }
    </style>


</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Employee Management</h1>
        </div>

<div class="container-fluid">
  <ul class="nav nav-tabs nav-justified" id="employeeTabs" role="tablist">
    <li class="nav-item">
      <a class="nav-link " id="form-tab" data-toggle="tab" href="#form" role="tab">Add Employee</a>
    </li>
    <li class="nav-item">
      <a class="nav-link active" id="table-tab" data-toggle="tab" href="#table" role="tab">View Employees</a>
    </li>
    
      <li class="nav-item">
      <a class="nav-link" id="table-tab" data-toggle="tab" href="#employeeRights" role="tab">View Employees Rights</a>
    </li>
    
    
  </ul>
<br>
  <div class="tab-content" id="employeeTabsContent">
    <!-- Form Tab -->
    <div class="tab-pane fade show fade pt-4" id="form" role="tabpanel">

    <div class="card">    
    <div class="card-body">   
            <!-- Format preview -->
            <h5 align="center"><b><u>Upload Employee List (Excel)</u></b></h5>



            <!-- Responsive row with red text left and button right -->
<div class="row align-items-center mb-3">
  <!-- Left side: Instructional Text -->
  <div class="col-md-6 col-12 mb-2 mb-md-0">
    <p class="mb-0" style="color: red;">
      Excel Format (Headers must match exactly)**
    </p>
  </div>

  <!-- Right side: Download Button -->
  <div class="col-md-6 col-12 text-md-right text-left">
    <a href="../trigger/generate_employee_format_excel.csv" class="btn btn-sm custom-download-btn" download>
      <i class="fas fa-download mr-1"></i> Download Sample Excel Format
    </a>
  </div>
</div>




  <div class="bg-light border p-2 rounded">
    <code>employee_code | name | designation | category | status</code>
  </div> 
<!-- </div> -->
<hr>
   
            <!-- Upload form -->
<!-- <form action="../controllers/import_employee_management.php" method="post" enctype="multipart/form-data"> -->
<form id="csvUploadForm" enctype="multipart/form-data">
<div class="form-group row align-items-center">
  <label for="employee_excel" class="col-md-3 col-form-label">Choose Excel File (.csv):</label>
  
  <div class="col-md-5">
    <input type="file" name="employee_excel" class="form-control" accept=".csv,.CSV" required>
  </div>
  
  <div class="col-md-2">
    <button type="submit" class="btn btn-block" style="background-color: #91171F;color:white">Upload</button>
  </div>

</div>
</form>
<!-- Message placeholder -->
<div id="uploadResult" class="mt-3"></div>
</div>
        </div>
    <!-- <hr> -->




<!-- /////////////////////////////////////////////////////////////////////////////////////////// -->

<br><hr><br>

<button type="button" class="btn btn-block" style="background-color: #91171F; color:#fff;" data-toggle="modal" data-target="#myModal">
    Click Here to Create Singel Employee
  </button>

 <!-- The Modal -->
 <div class="modal" id="myModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
      
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Employee Creation Form</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">
          
<form action="../controllers/insert_employee.php" method="post"  id="employeeForm" autocomplete="off">

<div class="form-row">
  <div class="form-group col-md-2"></div><div class="form-group col-md-2">
    <label for="employee_code">Employee Code</label>
  </div>
  <div class="form-group col-md-5">
    <input type="text" class="form-control" name="employee_code" id="employee_code" placeholder="Enter Employee Code" required>
    <small id="code_status" class="text-danger"></small>
  </div>
</div>

<div class="form-row">
  <div class="form-group col-md-2"></div><div class="form-group col-md-2">
    <label for="name">Name</label>
  </div>
  <div class="form-group col-md-5">
    <input type="text" class="form-control" name="name" id="name" placeholder="Enter Employee Name" required>
  </div>
</div>

<div class="form-row">
  <div class="form-group col-md-2"></div><div class="form-group col-md-2">
    <label for="designation">Designation</label>
  </div>
  <div class="form-group col-md-5">
    <input type="text" class="form-control" name="designation" id="designation" placeholder="Enter Employee Designation" required>
  </div>
</div>

<div class="form-row">
  
  <div class="form-group col-md-2"></div>
  <div class="form-group col-md-2">
    <label for="category">Category</label>
  </div>
  <div class="form-group col-md-5">

    <select class="form-control" name="category" id="category" required>

      <?php

 $sql = "SELECT DISTINCT category FROM employee_code WHERE category != '' ORDER BY category ASC";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $category = htmlspecialchars($row['category']);
        echo "<option value=\"$category\">$category</option>";
    }

?>
 </select>

  </div>
</div>



<div class="form-row">
  <div class="form-group col-md-2"></div><div class="form-group col-md-2"></div>
  <div class="form-group col-md-5">
    <button type="submit" class="btn btn-primary btn-block" id="submitBtn"  style="background-color: #CD5D67; color:#fff;"disabled>Submit</button>
  </div>
</div>
</form>
        </div>
        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
        
      </div>
    </div>
  </div>






<script>
  $(document).ready(function() {

// By default disable submit button
$('#submitBtn').prop('disabled', true);

$('#employee_code').on('keyup', function() {
  var employee_code = $(this).val();

  if (employee_code != '') {
    $.ajax({
      url: "../../store/controllers/ajax/ajax_validate_emp_code.php",
      type: 'GET',
      data: {employee_code: employee_code},
      success: function(response) {
        if (response == 1) {
          $('#code_status').text('Employee Code Already Exists!');
          $('#submitBtn').prop('disabled', true);
        } else {
          $('#code_status').text('');
          $('#submitBtn').prop('disabled', false);
        }
      }
    });
  } else {
    $('#code_status').text('');
    $('#submitBtn').prop('disabled', true);
  }
});

});
</script>


    </div>

    <!-- Table Tab -->
    <div class="tab-pane active" id="table" role="tabpanel">
      <!-- <small class="text-mute">ASM, ASM/MT, ASM-FMCG, and Store Manager are verifiers; others are submitters</small> -->

      <div class="text-center mt-3">
  <small class="text-muted font-italic" style="font-size: 0.9rem;">
    ASM, ASM/MT, ASM-FMCG, and Store Manager are <strong>verifiers</strong>; others are <strong>submitters</strong>
  </small>
</div>


 
      <table id="employeeTable" class="table table-sm table-bordered table-striped" style="width:100%">
        <thead>
          <tr>
            <th>#</th>
            <th>Employee Code</th>
            <th>Name</th>
            <th>Designation</th>
            <th>Category</th>
            <th>Created On</th>
            <th>Status</th>
            <th>Inactive On</th>
            <th>Edit</th>
            <th>Action</th>
          </tr>
        </thead>
      </table>


<div class="modal fade" id="editEmployeeModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <form id="editEmployeeForm" autocomplete="off">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Edit Employee</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                  </div>
                  <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="form-group">
                      <label>Employee Code</label>
                      <input type="text" name="employee_code" id="edit_employee_code" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                      <label>Name</label>
                      <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                      <label>Designation</label>
                      <input type="text" name="designation" id="edit_designation" class="form-control" required>
                    </div>
                    <div class="form-group">
                      <label>Category</label>
                      <!-- <input type="text" name="category" id="edit_category" class="form-control">  -->
                      <select class="form-control" name="category" id="edit_category" required>

                        <?php
                        $sql = "SELECT DISTINCT category FROM employee_code WHERE category != '' ORDER BY category ASC";
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                          $category = htmlspecialchars($row['category']);
                          echo "<option value=\"$category\">$category</option>";
                        }

                        ?>
                      </select>

                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="submit" class="btn" style="background-color:#91171f; color: white;">Update</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                  </div>
                </div>
              </form>
            </div>
          </div>






<script>
    $(document).on('click', '.editBtn', function () {
          $('#edit_id').val($(this).data('id'));
          $('#edit_employee_code').val($(this).data('code'));
          $('#edit_name').val($(this).data('name'));
          $('#edit_designation').val($(this).data('designation'));
          $('#edit_category').val($(this).data('category'));
          $('#editEmployeeModal').modal('show');
        });
     
        $('#editEmployeeForm').on('submit', function (e) {
          e.preventDefault();
          var formData = new FormData(this);
          $.ajax({
            url: '../controllers/employee_management_update.php',
            type: 'POST',
            data: formData,
            contentType: false, // Needed for FormData
            processData: false, // Needed for FormData
            success: function (response) {
              console.log('Server response:', response);
              alert('Employee update successfully!');
              $('#editEmployeeForm')[0].reset(); // Reset the form
              $('#editEmployeeModal').modal('hide');
              $('#employeeTable').DataTable().ajax.reload(null, false); // false = stay on same page
            },

            error: function (xhr, status, error) {
              console.error('AJAX Error:', error);
              alert('Something went wrong. Please try again.');
            }
          });
        });
</script>



    </div>
    
    
    
    
        <div class="tab-pane fade fade" id="employeeRights" role="tabpanel">

<?php
     $sql = "SELECT * FROM access_matrix ORDER BY designation ASC";
$res = mysqli_query($conn, $sql);

function icon($v) {
    return $v == 1
        ? "<span style='color:green;font-size:18px;'>✔</span>"
        : "<span style='color:red;font-size:18px;'>✘</span>";
}
?>


  <!-- Edit Selected Button -->
          <center>  <button id="editSelectedBtn" class="btn btn-primary mt-2" disabled>
                Edit Selected (Max 10)
            </button></center>

            <table id="accessTable" class="table table-bordered table-striped table-sm">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="selectAll"></th>
                        <th>#</th>
                        <th>Designation</th>
                        <th>View</th>
                        <th>Edit</th>
                        <th>Verify</th>
                        <th>Insert</th>
                        <th>Delete</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $i=1; while ($row = mysqli_fetch_assoc($res)) { ?>
                        <tr>

                            <td>
                                <input type="checkbox" class="selectRow"
                                       value="<?= $row['id'] ?>">
                            </td>

                            <td><?= $i++ ?></td>

                            <td data-designation="<?= $row['designation'] ?>">
                                <?= $row['designation'] ?>
                            </td>

                            <td data-view="<?= $row['view'] ?>"><?= icon($row['view']) ?></td>
                            <td data-edit="<?= $row['edit'] ?>"><?= icon($row['edit']) ?></td>
                            <td data-verify="<?= $row['verify'] ?>"><?= icon($row['verify']) ?></td>
                            <td data-insert="<?= $row['insert'] ?>"><?= icon($row['insert']) ?></td>
                            <td data-delete="<?= $row['delete'] ?>"><?= icon($row['delete']) ?></td>

                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
        
        
        
  </div>


<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Selected</h5>
                <button type="button" class="close" data-dismiss="modal">×</button>
            </div>

            <form id="editForm">
                <div class="modal-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead >
                                <tr>
                                  <th>#</th>
                                    <th>Designation</th>
                                    <th>View</th>
                                    <th>Edit</th>
                                    <th>Verify</th>
                                    <th>Insert</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody id="selectedItems"></tbody>
                        </table>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-block btn-sm" style="background-color:#91171f; color: white;" type="submit">Update</button>
                </div>

            </form>

        </div>
    </div>
</div>


<script>
$(document).ready(function() {

    var table = $('#accessTable').DataTable({
        pageLength: 10
    });

    let maxSelect = 10;

    // Checkbox change
    $(document).on("change", ".selectRow", function () {

        let count = $(".selectRow:checked").length;

        if (count > maxSelect) {
            $(this).prop("checked", false);
            alert("❗ Maximum 10 rows allowed.");
            return;
        }

        $("#editSelectedBtn").prop("disabled", count === 0);
    });

    // Select all
    $("#selectAll").on("change", function() {
        $(".selectRow").prop("checked", $(this).prop("checked")).trigger("change");
    });

    // OPEN MODAL
    $("#editSelectedBtn").click(function () {

        let html = "";
 let sl = 1;   // <-- SERIAL NUMBER COUNTER
        $(".selectRow:checked").each(function () {

            let id = $(this).val();
            let row = $(this).closest("tr");

            let designation = row.find("td[data-designation]").data("designation");

            let v   = row.find("td[data-view]").data("view");
            let ed  = row.find("td[data-edit]").data("edit");
            let vr  = row.find("td[data-verify]").data("verify");
            let ins = row.find("td[data-insert]").data("insert");
            let del = row.find("td[data-delete]").data("delete");

            html += `
                <tr>
<td><b>${sl}</b></td>   <!-- SERIAL NUMBER -->
                    <td>
                        ${designation}
                        <input type="hidden" name="id[]" value="${id}">
                    </td>

                    <td>
                        <select class="form-control form-control-sm" name="view[]">
                            <option value="1" ${v==1?'selected':''}>Yes</option>
                            <option value="0" ${v==0?'selected':''}>No</option>
                        </select>
                    </td>

                    <td>
                        <select class="form-control form-control-sm" name="edit[]">
                            <option value="1" ${ed==1?'selected':''}>Yes</option>
                            <option value="0" ${ed==0?'selected':''}>No</option>
                        </select>
                    </td>

                    <td>
                        <select class="form-control form-control-sm" name="verify[]">
                            <option value="1" ${vr==1?'selected':''}>Yes</option>
                            <option value="0" ${vr==0?'selected':''}>No</option>
                        </select>
                    </td>

                    <td>
                        <select class="form-control form-control-sm" name="insert[]">
                            <option value="1" ${ins==1?'selected':''}>Yes</option>
                            <option value="0" ${ins==0?'selected':''}>No</option>
                        </select>
                    </td>

                    <td>
                        <select class="form-control form-control-sm" name="delete[]">
                            <option value="1" ${del==1?'selected':''}>Yes</option>
                            <option value="0" ${del==0?'selected':''}>No</option>
                        </select>
                    </td>

                </tr>
            `;

            sl++; // increment serial number
        });

        $("#selectedItems").html(html);
        $("#editModal").modal("show");
    });

    // // AJAX UPDATE
    // $("#editForm").on("submit", function(e) {
    //     e.preventDefault();

    //     $.ajax({
    //         url: "../controllers/access_matrix_employee_management_update.php",
    //         type: "POST",
    //         data: $(this).serialize(),
    //         success: function(resp) {
    //         alert(resp);

    //             $("#editModal").modal("hide");
    //             alert("Updated successfully!");

    //             location.reload();
    //         }
    //     });
    // });





    // AJAX UPDATE
$("#editForm").on("submit", function(e) {
    e.preventDefault();

    Swal.fire({
        title: "Are you sure?",
        text: "Do you want to update this record?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#91171f",
        cancelButtonColor: "#9FA6B2",
        confirmButtonText: "Yes, Update"
    }).then((result) => {

        if (result.isConfirmed) {

            // Show loading
            Swal.fire({
                title: "Updating...",
                text: "Please wait",
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "../controllers/access_matrix_employee_management_update.php",
                type: "POST",
                data: $("#editForm").serialize(),
                success: function(resp) {

                    // Backend returns 1 = success
                    if ($.trim(resp) == "1") {

                        Swal.fire({
                            icon: "success",
                            title: "Updated Successfully!",
                            text: "Record has been updated.",
                            confirmButtonText: "OK",
                            confirmButtonColor: "#91171f"
                        }).then(() => {
                            $("#editModal").modal("hide");
                            location.reload();
                        });

                    } else {

                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "Something went wrong: " + resp
                        });

                    }
                }
            });

        }

    });

});


});
</script>

<script>

$(document).ready(function () {
  let employeeTable = $('#employeeTable').DataTable({
    processing: true,
    serverSide: true,
    pageLength: 500,
    lengthMenu: [
      [500, 700, 1000, -1],
      [500, 700, 1000, "All"]
    ],
    // ajax: '../controllers/ajax/ajax_employee_server_data.php',
        ajax: '../controllers/ajax/ajax_all_employee_server_data.php',
//     columns: [
//         {
//     data: null,
//     render: function (data, type, row, meta) {
//       return meta.row + meta.settings._iDisplayStart + 1;
//     },
//     orderable: false
//   },
//   { data: null },
//       { data: 'employee_code' },
//       { data: 'name' },
//       { data: 'designation' },
//       { data: 'category' },
//       { data: 'row_created_on' },
//       { data: 'status' },
//       { data: 'inactive_date_time' },
//       { data: 'edit' },
//       { data: 'action' }
//     ],

columns: [
  {
    data: null,
    render: function (data, type, row, meta) {
      return meta.row + meta.settings._iDisplayStart + 1;
    },
    orderable: false
  },
  { data: 'employee_code' },
  { data: 'name' },
  { data: 'designation' },
  { data: 'category' },
  { data: 'row_created_on' },
  { data: 'status' },
  { data: 'inactive_date_time' },
  { data: 'edit' },
  { data: 'action' }
],

    scrollY: "400px",
    scrollCollapse: true,
    scrollX: true,
    fixedHeader: true
  });

  // ?? Fix for tabs  readjust column widths
  $('a[data-toggle="tab"]').on('shown.bs.tab', function () {
    employeeTable.columns.adjust().draw();
  });
});


  $('#csvUploadForm').on('submit', function(e) {
    e.preventDefault();

    var formData = new FormData(this);

    $.ajax({
      url: '../controllers/import_employee_management.php',  // ?? Your CSV handling PHP file
      type: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      beforeSend: function() {
        $('#uploadResult').html('<div class="text-info">Uploading...</div>');
      },
      success: function(response) {
        $('#uploadResult').html(response); // Show PHP response
        $('#csvUploadForm')[0].reset();   // Reset form
      },
      error: function(xhr, status, error) {
        $('#uploadResult').html('<div class="alert alert-danger">Upload failed: ' + error + '</div>');
      }
    });
  });



   //change status ajax call 
              $(document).on('click', '.statusBtn', function () {
                        var id = $(this).data('id');
                        var currentStatus = $(this).data('status');
                        var action = (currentStatus == 1) ? "Inactivate" : "Activate";

                        Swal.fire({
                            title: 'Are you sure?',
                            text: "Do you want to " + action + " this record?",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#CD5D67',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Yes, ' + action + ' it!',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: '../controllers/employee_management_status.php',
                                    type: 'POST',
                                    data: { id: id, status: currentStatus },
                                    success: function (response) {
                                        Swal.fire({
                                            title: 'Success!',
                                            text: response,
                                            icon: 'success',
                                            confirmButtonColor: '#CD5D67'
                                        }).then(() => {
                                            // location.reload();
                                            $('#employeeTable').DataTable().ajax.reload(null, false);
                                        });
                                    },
                                    error: function () {
                                        Swal.fire('Error!', 'There was a problem updating the status.', 'error');
                                    }
                                });
                            }
                        });
                    });
                    
                    
                    
                    
</script>
</body>
</html>

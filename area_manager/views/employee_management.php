
<?php
ob_start();
include '../includes/check.php';


$category_arr = [];

$sql = "SELECT DISTINCT category FROM employee_code WHERE category != '' ORDER BY category ASC";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
    $category_arr[] = $row['category'];
}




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
      <a class="nav-link active" id="form-tab" data-toggle="tab" href="#form" role="tab">Add Employee</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" id="table-tab" data-toggle="tab" href="#table" role="tab">View Employees</a>
    </li>
  </ul>
<br>
<div class="tab-content" id="employeeTabsContent">
    <!-- Form Tab -->
    <div class="tab-pane fade show active pt-4" id="form" role="tabpanel">

<form action="../controllers/insert_employee.php" method="post"  id="employeeForm">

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
    
    <div class="form-group col-md-2"></div><div class="form-group col-md-2">
      <label for="category"><br>Category</label>
    </div>
    <div class="form-group col-md-5">

    <small class="text-info">Category should be in this format only :</small>
    <small class="text-danger">
      <?php echo implode(' | ', $category_arr); ?>
    </small><br>
      <input type="text" class="form-control" name="category" id="category"  placeholder="Enter Employee Category" required>
   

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

    <!-- Table Tab -->
    <div class="tab-pane fade" id="table" role="tabpanel">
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
          </tr>
        </thead>
      </table>
    </div>
  </div>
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
    ajax: '../../admin/controllers/ajax/ajax_employee_server_data.php',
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
      { data: 'inactive_date_time' }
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
</body>
</html>

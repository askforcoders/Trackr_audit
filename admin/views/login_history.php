<?php
ob_start();
include '../includes/check.php';


?>

<!doctype html>
<html lang="en">

<head>
  <title>TrackR - Login History</title>
  <?php include '../includes/functions.php'; ?>
  <?php include '../includes/header.php'; ?>
  <?php include '../includes/navbar.php'; ?>
 <style>

    #alterationTable_wrapper .btn-success {
      float: right;
  
    }


    #alterationTable_filter input {
    display: none !important;
  }
  .low-pf {
    color: #d9534f !important; /* Bootstrap 'danger' red */
    font-weight: bold;
}

.unusual-pf {
    color: #f0ad4e !important; /* Bootstrap 'warning' orange */
    font-weight: bold;
}

.no-data {
    color: #6c757d !important; /* Bootstrap 'secondary' grey */
    font-weight: bold;
}


  </style>

</head>

<body>
  <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
      <h1 class="pageHeading h2">Login History (Area Manager) </h1>
    </div>
    
    <div class="card"><div class="card-header">

<!-- Search Form -->
<form id="filterForm">
        <div class="row">
            <div class="col-md-4">

        <div class="form-group">
    <label>From Date:</label>
    <div class="input-group date" id="fromDatePicker" data-target-input="nearest">
        <input type="text" class="form-control datetimepicker-input" id="fromDate" name="fromDate" data-target="#fromDatePicker" required/>
        <div class="input-group-append" data-target="#fromDatePicker" data-toggle="datetimepicker">
            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
        </div>
    </div>
</div>


        </div>
            <div class="col-md-4">
     
<div class="form-group">
    <label>To Date:</label>
    <div class="input-group date" id="toDatePicker" data-target-input="nearest">
        <input type="text" class="form-control datetimepicker-input" id="toDate" name="toDate" data-target="#toDatePicker" required/>
        <div class="input-group-append" data-target="#toDatePicker" data-toggle="datetimepicker">
            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
        </div>
    </div>
</div>


        </div>

        <div class="col-md-2">
        <label>Filter</label>
        <button type="submit" class="btn btn-primary btn-block"> Filter</button>
    </div>
        
       
    </form>


</div>

</div></div>
<br>
<p id="dateLimitNotice" align="center"></p>

<iframe id="download_iframe" style="display: none;"></iframe>
 <!-- Report Table -->
 <table id="loginHistoryTable" class="table table-bordered table-striped table-sm">
        <thead>
            <tr>
                <th>#</th>
                <th>Login Date & Time</th>
                <th>Name</th>
                <th>Designation</th>
                <th>Email</th>
                <th>Mobile No</th>
               
            </tr>
        </thead>
    </table>

    <div id="reportTable"></div>
  </main>

  <script>
$(function () {
    var today = moment();

    $('#fromDatePicker').datetimepicker({
        format: 'DD-MM-YYYY',
        maxDate: today,
        defaultDate: today
    });

    $('#toDatePicker').datetimepicker({
        format: 'DD-MM-YYYY',
        maxDate: today,
        useCurrent: false
    });

    $("#fromDatePicker").on("change.datetimepicker", function (e) {
        if (e.date) {
            var fromDate = e.date;
            var maxDate = fromDate.clone().add(7, 'days');
            if (maxDate.isAfter(today)) {
                maxDate = today;
            }
            $('#toDatePicker').datetimepicker('minDate', fromDate);
            $('#toDatePicker').datetimepicker('maxDate', maxDate);
            $('#toDatePicker').datetimepicker('date', fromDate);
        } else {
            $('#toDatePicker').datetimepicker('minDate', false);
            $('#toDatePicker').datetimepicker('maxDate', today);
        }
    });



    $('#fromDatePicker').datetimepicker('date', today);
    $('#toDatePicker').datetimepicker('date', today);

    var table = $('#loginHistoryTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '../controllers/ajax/login_history_ajax.php',
            type: 'POST',
            data: function (d) {
                d.fromDate = $('#fromDate').val();
                d.toDate = $('#toDate').val();
            }
        },
        columns: [
            { data: 'id' },
            { data: 'row_created_on'},
            { data: 'name' },
            { data: 'designation' },
            { data: 'email' },
            { data: 'mobile_no' }
     
        ],
        order: [[1, 'desc']]
    });

    $('#filterForm').on('submit', function (e) {
        e.preventDefault();
        table.ajax.reload();
    });

});
</script>
  <?php include '../includes/footer.php'; ?>
</body>

</html>

<?php
ob_start();
include '../includes/check.php';
// Enable error reporting for debugging
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Store</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>
  
    <style>
 
 #storeTable {
    white-space: nowrap;
}

.dataTables_wrapper .dataTables_scrollBody {
    border-bottom: none;
}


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



        /* Remove number input arrows */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }

        /* Style for error indication */
        .error {
            border: 2px solid red;
            background-color: #ffe6e6;
        }




    </style>


<style>
/* Fix Select2 height to match Bootstrap 4 form-control */
.select2-container .select2-selection--single {
    height: 38px !important;  /* Match Bootstrap 4 input height */
    padding: 6px 12px;
    border: 1px solid #ced4da;
    border-radius: 4px;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 24px; /* vertical centering */
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px; /* align arrow height */
    right: 10px;
}
</style>



</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Store  Details</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">Existing Stores</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">+New Store </a>
            </li>
        
        </ul>

        <div class="tab-content">











            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD  ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


 

            <div class="tab-pane container-fluid active" id="home">
                <br>

                <div class="card">
                    <div class="card-header">

                    <div class="row align-items-center">
    <div class="col-md-6">
        <h5><b>Filter</b></h5>
    </div>
    <div class="col-md-6 text-right">
        <button id="exportCsv" class="btn btn-sm" style="background-color: #CD5D67; color:#fff;font-weight:bold">Export Store List CSV</button>
    </div>
</div>
</div>

<div class="card-body">

<form id="filterForm">
        <div class="row">
         
          

        <div class="col-md-4">
        <!-- Dynamic Region Dropdown -->
        <label>Region:</label>
        <select id="region" name="region" class="form-control" class="form-control">
            <option value="">All</option>
        </select>
        </div>

        
        <div class="col-md-4">
        <!-- Dynamic Zone Dropdown -->
        <label>Zone </label>
        <select id="zone" name="zone" class="form-control" class="form-control">
            <option value="">All</option>
        </select>
        </div>


            <div class="col-md-4">
        <label>Store Name </label>
        <select id="storeName" name="storeName" placeholder="Enter store name" class="form-control"></select>
        </div>
      
  
       
    </form>

    <br>
</div></div></div><br>
<div>
<table id="storeTable" class="table table-bordered table-sm nowrap" width="100%">
            <thead>
                <tr>
                    <th>#</th>
      <th>Store Name</th>
      <!-- <th>Site Code</th> -->
      <th>Region</th>
      <th>Zone</th>
      <th>Email</th>
      <th>Mobile</th>
      <th>Username</th>
      <th>Password</th>
      <th>Status</th> 
      <th>Action</th>
                </tr>
            </thead>
            <tbody>
                
            </tbody>
        </table>


        <!-- Footer Scrollbar (always at bottom) -->
<div id="tableScrollFooter" style="overflow-x: auto; height: 20px; position: fixed; bottom: 0; left: 0; right: 0; z-index: 999; background: #fff; border-top: 1px solid #ccc;">
  <div style="height: 1px;" id="tableScrollMirrorInner"></div>
</div>

</div>
        <?php
$zoneQuery = "SELECT DISTINCT zone FROM `stores` WHERE `status`='1' AND zone!=''";
$zoneResult = mysqli_query($conn, $zoneQuery);
$zones = [];
while ($zoneRow = mysqli_fetch_assoc($zoneResult)) {
    $zones[] = $zoneRow['zone'];
}
?>
<!-- Edit Modal -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Store</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">

 <form action="../controllers/edit_store.php" method="POST" id="edit_store_form">

    <input type="hidden" name="id" id="edit_id">

    <div class="form-group row">
         <label class="col-md-1 col-form-label"></label>
          <label class="col-md-2 col-form-label">Store Name</label>
        <div class="col-md-6">
            <input type="text" name="store_name" id="edit_store_name" class="form-control">
        </div>
    </div>

    <div class="form-group row">
         <label class="col-md-1 col-form-label"></label> 
         <label class="col-md-2 col-form-label">Site Code</label>
        <div class="col-md-6">
            <input type="text" name="site_code" id="edit_site_code" class="form-control">
        </div>
    </div>

    <div class="form-group row">
         <label class="col-md-1 col-form-label"></label> 
         <label class="col-md-2 col-form-label">Address</label>
        <div class="col-md-6">
            <input type="text" name="address" id="edit_address" class="form-control">
        </div>
    </div>

    <div class="form-group row">
         <label class="col-md-1 col-form-label"></label> 
         <label class="col-md-2 col-form-label">Pincode</label>
        <div class="col-md-6">
            <input type="text" name="pincode" id="edit_pincode" class="form-control">
        </div>
    </div>

    <div class="form-group row">
         <label class="col-md-1 col-form-label"></label> 
         <label class="col-md-2 col-form-label">Region</label>
        <div class="col-md-6">
            <input type="text" name="region" id="edit_region" class="form-control">
        </div>
    </div>

    <div class="form-group row">
         <label class="col-md-1 col-form-label"></label> 
         <label class="col-md-2 col-form-label">Zone</label>
        <div class="col-md-6">
            <select name="zone" id="edit_zone" class="form-control">
                <?php foreach ($zones as $zone): ?>
                    <option value="<?= htmlspecialchars($zone) ?>"><?= htmlspecialchars($zone) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="form-group row">
         <label class="col-md-1 col-form-label"></label> 
         <label class="col-md-2 col-form-label">Email</label>
        <div class="col-md-6">
            <input type="email" name="store_mail_id" id="edit_store_mail_id" class="form-control">
        </div>
    </div>

    <div class="form-group row">
         <label class="col-md-1 col-form-label"></label>
          <label class="col-md-2 col-form-label">Mobile</label>
        <div class="col-md-6">
            <input type="text" name="store_mobile_number" id="edit_store_mobile_number" class="form-control">
        </div>
    </div>

    <div class="form-group row">
         <label class="col-md-1 col-form-label"></label> 
         <label class="col-md-2 col-form-label">Username</label>
        <div class="col-md-6">
            <input type="text" name="username" id="edit_username" class="form-control">
        </div>
    </div>

    <div class="form-group row">
         <label class="col-md-1 col-form-label"></label> 
         <label class="col-md-2 col-form-label">Password</label>
        <div class="col-md-6">
            <input type="text" name="password" id="edit_password" class="form-control">
        </div>
    </div>

    <div class="form-group row">
   
        <div class="col-md-6 offset-md-3">
            <button type="submit" class="btn btn-block" style="background-color: #CD5D67; color:#fff;">Update</button>
        </div>
    </div>
</form>




            </div>
        </div>
    </div>
</div>

<script>

$(document).ready(function() {
    loadRegions();
    loadZonesAndStores();
    loadStores();
    $('#region').change(function () {
    let selectedRegion = $(this).val();
    $('#zone').empty().append('<option value="">All</option>'); // Reset zone dropdown
    $('#storeName').empty().append('<option value="">All</option>'); // Reset store dropdown
    loadZonesAndStores(selectedRegion, '');

   
});

$('#region').select2({
  selectOnClose: true
});

$('#zone').select2({
  selectOnClose: true
});

$('#storeName').select2({
  selectOnClose: true
});


// When zone is selected, load stores dynamically
$('#zone').change(function () {
    let selectedRegion = $('#region').val(); // Get selected region
    let selectedZone = $(this).val();
    $('#storeName').empty().append('<option value="">All</option>'); // Reset store dropdown
    loadStores(selectedRegion, selectedZone);
});



var table = $('#storeTable').DataTable({
    processing: true,
    serverSide: true,
    scrollX: true,
    scrollY: '550px',          // ? scrollable table body
    scrollCollapse: true,
    paging: true,
    pageLength: 200,
    lengthChange: true,       // show length dropdown
    responsive: false,
      
        ajax: {
            url: '../controllers/ajax/fetch_store_list.php',
            type: 'POST',
            data: function (d) {
                d.region = $('#region').val();
                d.zone = $('#zone').val();
                d.store_name = $('#storeName').val();
            }
        }
    });

    $('#region, #zone, #storeName').on('change keyup', function () {
        table.draw();
    });


    });

  



function loadRegions() {
    $.ajax({
        url: 'fetch_regions_zones.php',
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            let regionDropdown = $('#region');
            regionDropdown.empty().append('<option value="">All</option>');
            $.each(data.regions, function (index, value) {
                regionDropdown.append('<option value="' + value + '">' + value + '</option>');
            });
        },
        error: function (xhr, status, error) {
            console.error("Error fetching regions:", error);
        }
    });
}

function loadZonesAndStores(region, zone) {
    $.ajax({
        url: 'fetch_regions_zones.php',
        type: 'GET',
        data: { region: region, zone: zone }, // Pass selected region & zone
        dataType: 'json',
        success: function (data) {
            let zoneDropdown = $('#zone');
            zoneDropdown.empty().append('<option value="">All</option>');
            $.each(data.zones, function (index, value) {
                zoneDropdown.append('<option value="' + value + '">' + value + '</option>');
            });

            let storeDropdown = $('#storeName');
            storeDropdown.empty().append('<option value="">All</option>');
            $.each(data.stores, function (index, store) {
                storeDropdown.append('<option value="' + store.id + '">' + store.name + '</option>');
            });
        },
        error: function (xhr, status, error) {
            console.error("Error fetching zones and stores:", error);
        }
    });
}


function loadStores(region, zone) {
    $.ajax({
        url: 'fetch_regions_zones.php',
        type: 'GET',
        data: { region: region, zone: zone }, // Pass selected region & zone
        dataType: 'json',
        success: function (data) {
            let storeDropdown = $('#storeName');
            storeDropdown.empty().append('<option value="">All</option>');
            $.each(data.stores, function (index, store) {
                storeDropdown.append('<option value="' + store.id + '">' + store.name + '</option>');
            });
        },
        error: function (xhr, status, error) {
            console.error("Error fetching stores:", error);
        }
    });
}


    $(document).on("click", ".editBtn", function() {
        let btn = $(this);
        $("#edit_id").val(btn.data("id"));
        $("#edit_store_name").val(btn.data("store_name"));
        $("#edit_site_code").val(btn.data("site_code"));
        $("#edit_address").val(btn.data("address"));
        $("#edit_pincode").val(btn.data("pincode"));
        $("#edit_region").val(btn.data("region"));
        $("#edit_store_mail_id").val(btn.data("store_mail_id"));
        $("#edit_store_mobile_number").val(btn.data("store_mobile_number"));
        $("#edit_username").val(btn.data("username"));
        $("#edit_password").val(btn.data("password"));

        // Pre-select the existing zone in dropdown
        let currentZone = btn.data("zone");
        $("#edit_zone").val(currentZone);

        $("#editModal").modal("show");
    });




    $('#edit_store_form').on('submit', function (e) {
    e.preventDefault();
    $.ajax({
        url: $(this).attr('action'),
        type: 'POST',
        data: $(this).serialize(),
        success: function (response) {
            $('#editModal').modal('hide'); // Close modal
            $('#storeTable').DataTable().ajax.reload(null, false); // false = retain current page/filter
            Swal.fire('Success', 'Store updated successfully', 'success');
        },
        error: function () {
            Swal.fire('Error', 'Something went wrong while updating', 'error');
        }
    });
});


$('#exportCsv').on('click', function () {
    let region = $('#region').val();
    let zone = $('#zone').val();
    let store_id = $('#storeName').val(); // Note: this is actually store ID

    // Build query string
    let query = `?region=${encodeURIComponent(region)}&zone=${encodeURIComponent(zone)}&store_id=${encodeURIComponent(store_id)}`;

    // Trigger file download
    window.location.href = 'export_store_csv.php' + query;
});

















$(document).on('click', '.changeStatusBtn', function () {
    var storeId = $(this).data('id');
    var newStatus = $(this).data('status');
    var actionText = (newStatus == '0') ? 'Inactive' : 'Active'; // Dynamic Text

    Swal.fire({
        title: 'Are you sure?',
        text: "Are you sure you want to " + actionText + " this store?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#91171f',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, ' + actionText + ' it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '../controllers/ajax/change_store_status.php',
                type: 'POST',
                data: { id: storeId, status: newStatus },
                success: function (response) {
                    Swal.fire('Updated!', 'Store status has been changed to ' + actionText + '.', 'success');
                    $('#storeTable').DataTable().ajax.reload(null, false); // Reload table without resetting paging
                },
                error: function () {
                    Swal.fire('Error!', 'Unable to change status.', 'error');
                }
            });
        }
    });
});
</script>



               </div>
      





































































            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////PENDING-DATA//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->






            <div class="tab-pane container-fluid fade" id="menu2">
                <br>
                <form action="../controllers/add_store.php" method="POST">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Store Name</label>
                            <input type="text" name="store_name" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Site Code</label>
                            <input type="text" name="site_code" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Address</label>
                            <input type="text" name="address" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Pincode</label>
                            <input type="text" name="pincode" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Region</label>
                            <input type="text" name="region" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Zone</label>

                            <select name="zone" id="edit_zone" class="form-control">
                                <option value="">Select</option>
                            <?php foreach ($zones as $zone): ?>
                                <option value="<?= htmlspecialchars($zone) ?>"><?= htmlspecialchars($zone) ?></option>
                            <?php endforeach; ?>
                        </select>



                            <!-- <input type="text" name="zone" class="form-control" required> -->
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Email</label>
                            <input type="email" name="store_mail_id" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Mobile</label>
                            <input type="text" name="store_mobile_number" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" style="background-color: #CD5D67; color:#fff;" class="btn btn-block">Add Store</button>
                </form>

            </div>






            
































































































































        </div>
    </main>










    <?php include '../includes/footer.php'; ?>
</body>
</html>

















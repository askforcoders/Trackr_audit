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

        .modal-fullscreen {
            width: 100%;
            max-width: 100%;
            margin: 0;
        }

        .modal-fullscreen .modal-content {
            height: 100vh;
            /* optional, makes modal full height too */
            border-radius: 0;
        }

        .modal-fullscreen .modal-content {
            height: 100vh;
            overflow-y: auto;
        }
    </style>


    <style>
        /* Fix Select2 height to match Bootstrap 4 form-control */
        .select2-container .select2-selection--single {
            height: 38px !important;
            /* Match Bootstrap 4 input height */
            padding: 6px 12px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 24px;
            /* vertical centering */
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
            /* align arrow height */
            right: 10px;
        }
    </style>



</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Store Details</h1>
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
                                <button id="exportCsv" class="btn btn-sm"
                                    style="background-color: #CD5D67; color:#fff;font-weight:bold">Export Store List
                                    CSV</button>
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
                                    <select id="storeName" name="storeName" placeholder="Enter store name"
                                        class="form-control"></select>
                                </div>



                        </form>

                        <br>
                    </div>
                </div>
            </div><br>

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
                            <th>Address</th>
                            <th>Pincode</th>
                            <th>Store Type</th>
                            <th>DOO</th>
                            <th>Area</th>
                            <th>Store Grade </th>
                            <th>Latitude</th>
                            <th>Longitude</th>
                            <th>Districts</th>
                            <th>City</th>
                            <th>State</th>
                            <th>Tier</th>
                            <th>Store Nature</th>
                            <th>Type</th>
                            <!-- <th>Store Mail ID</th>
                            <th>Store Mobile Number</th> -->
                            <th>RM</th>
                            <th>RM Mail ID</th>
                            <th>RM Mobile Number</th>
                            <th>ROM</th>
                            <th>ROM Mail ID</th>
                            <th>ROM Mobile Number</th>
                            <th>ZBH Name</th>
                            <th>ZBH Mail</th>
                            <th>ZBH Mobile Number</th>
                            <th>ZCOE Name</th>
                            <th>ZCOE Mail</th>
                            <th>ZCOE Mobile Number</th>
                            <th>ZHR Name</th>
                            <th>ZHR Mail</th>
                            <th>ZHR Mobile No</th>
                            <th>Zonal Maintenance Name</th>
                            <th>Zonal Maintenance Mail</th>
                            <th>Zonal Maintenance No</th>
                            <th>HO Maintenance Name</th>
                            <th>HO Maintenance Email</th>
                            <th>HO Maintenance No</th>
                            <th>Zonal Security Support Name</th>
                            <th>Zonal Security Support Email</th>
                            <th>Zonal Security Support Number</th>
                            <th>HO Security Support Name</th>
                            <th>HO Security Support Email</th>
                            <th>HO Security Support Number</th>
                            <th>Zonal Marketing Support Name</th>
                            <th>Zonal Marketing Support Email</th>
                            <th>Zonal Marketing Support Number</th>
                            <th>L1 HO Marketing Support Name</th>
                            <th>L1 HO Marketing Support Email</th>
                            <th>L1 HO Marketing Support Number</th>
                            <th>L2 HO Marketing Support Name</th>
                            <th>L2 HO Marketing Support Email</th>
                            <th>L2 HO Marketing Support Number</th>
                            <th>Zonal Accountant Name</th>
                            <th>Zonal Accountant Email</th>
                            <th>Zonal Accountant Number</th>
                            <th>HO Account Support Name</th>
                            <th>HO Account Support Email</th>
                            <th>HO Account Support Number</th>
                            <th>Region VM Name</th>
                            <th>Region VM Email</th>
                            <th>Region VM Number</th>
                            <th>Zonal IT Support Name</th>
                            <th>Zonal IT Support Email</th>
                            <th>Zonal IT Support Number</th>

                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>


                <!-- Footer Scrollbar (always at bottom) -->
                <div id="tableScrollFooter"
                    style="overflow-x: auto; height: 20px; position: fixed; bottom: 0; left: 0; right: 0; z-index: 999; background: #fff; border-top: 1px solid #ccc;">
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
            <!-- </div> -->


            <!-- Edit Modal -->
            <!-- <div class="modal fade" id="editModal">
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
</div> -->

            <div class="modal fade" id="editModal">
                <div class="modal-dialog modal-fullscreen">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Edit Store</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>

                        <div class="modal-body">
                            <form action="../controllers/edit_store.php" method="POST" id="edit_store_form"
                                autocomplete="off">
                                <input type="hidden" name="id" id="edit_id" />

                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>Store Name</label>
                                        <input type="text" name="store_name" id="edit_store_name"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Site Code</label>
                                        <input type="text" name="site_code" id="edit_site_code" class="form-control" />
                                    </div>
                                    <!-- <div class="col-md-3">
                                    <label>Username</label>
                                    <input type="text" name="username" id="edit_username" class="form-control">
                                </div>

                                <div class="col-md-3">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div> -->
                                    <div class="col-md-3">
                                        <label>Address</label>
                                        <input type="text" name="address" id="edit_address" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Pincode</label>
                                        <input type="text" name="pincode" id="edit_pincode" class="form-control" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>Zone</label>
                                        <select name="zone" id="edit_zone" class="form-control">
                                            <?php foreach ($zones as $zone): ?>
                                                <option value="<?= htmlspecialchars($zone) ?>">
                                                    <?= htmlspecialchars($zone) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Region</label>
                                        <input type="text" name="region" id="edit_region" class="form-control" />
                                    </div>
                                    <div class="col-md-3">
                                        <label>Store Type</label>
                                        <input type="text" name="store_type" id="edit_store_type"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Date of Opening (DOO)</label>
                                        <input type="text" name="doo" id="edit_doo" class="form-control" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>Area</label>
                                        <input type="text" name="area" id="edit_area" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Store Grade </label>
                                        <input type="text" name="store_grade_23_24" id="edit_store_grade_23_24"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Latitude</label>
                                        <input type="text" name="latitude" id="edit_latitude" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Longitude</label>
                                        <input type="text" name="longitude" id="edit_longitude" class="form-control" />
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>Districts</label>
                                        <input type="text" name="districts" id="edit_districts" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>City</label>
                                        <input type="text" name="city" id="edit_city" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>State</label>
                                        <input type="text" name="state" id="edit_state" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Tier</label>
                                        <input type="text" name="tier" id="edit_tier" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>Store Nature</label>
                                        <input type="text" name="store_nature" id="edit_store_nature"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Type</label>
                                        <input type="text" name="type" id="edit_type" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Store Mail ID</label>
                                        <input type="text" name="store_mail_id" id="edit_store_mail_id"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Store Mobile Number</label>
                                        <input type="text" name="store_mobile_number" id="edit_store_mobile_number"
                                            class="form-control" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>RM</label>
                                        <input type="text" name="rm" id="edit_rm" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>RM Mail ID</label>
                                        <input type="text" name="rm_mail_id" id="edit_rm_mail_id"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>RM Mobile Number</label>
                                        <input type="text" name="rm_mobile_number" id="edit_rm_mobile_number"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>ROM</label>
                                        <input type="text" name="rom" id="edit_rom" class="form-control" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>ROM Mail ID</label>
                                        <input type="text" name="rom_mail_id" id="edit_rom_mail_id"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>ROM Mobile Number</label>
                                        <input type="text" name="rom_mobile_number" id="edit_rom_mobile_number"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>ZBH Name</label>
                                        <input type="text" name="zbh_name" id="edit_zbh_name" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>ZBH Mail</label>
                                        <input type="text" name="zbh_mail" id="edit_zbh_mail" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>ZBH Mobile No</label>
                                        <input type="text" name="zbh_mob_no" id="edit_zbh_mob_no"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>ZCOE Name</label>
                                        <input type="text" name="zcoe_name" id="edit_zcoe_name" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>ZCOE Mail</label>
                                        <input type="text" name="zcoe_mail" id="edit_zcoe_mail" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>ZCOE Mobile No</label>
                                        <input type="text" name="zcoe_mob_no" id="edit_zcoe_mob_no"
                                            class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>ZHR Name</label>
                                        <input type="text" name="zhr_name" id="edit_zhr_name" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>ZHR Mail</label>
                                        <input type="text" name="zhr_mail" id="edit_zhr_mail" class="form-control" />
                                    </div>



                                    <div class="col-md-3">
                                        <label>ZHR Mobile No</label>
                                        <input type="text" name="zhr_mob_no" id="edit_zhr_mob_no"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Zonal Maintenance Name</label>
                                        <input type="text" name="zonal_maintenance_name"
                                            id="edit_zonal_maintenance_name" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>Zonal Maintenance Email</label>
                                        <input type="text" name="zonal_maintenance_email"
                                            id="edit_zonal_maintenance_email" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Zonal Maintenance No</label>
                                        <input type="text" name="zonal_maintenance_no" id="edit_zonal_maintenance_no"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>HO Maintenance Name</label>
                                        <input type="text" name="ho_maintenance_name" id="edit_ho_maintenance_name"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>HO Maintenance Email</label>
                                        <input type="text" name="ho_maintenance_email" id="edit_ho_maintenance_email"
                                            class="form-control" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>HO Maintenance No</label>
                                        <input type="text" name="ho_maintenance_no" id="edit_ho_maintenance_no"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Zonal Security Support Name</label>
                                        <input type="text" name="zonal_security_support_name"
                                            id="edit_zonal_security_support_name" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Zonal Security Support Email</label>
                                        <input type="text" name="zonal_security_support_email_id"
                                            id="edit_zonal_security_support_email_id" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Zonal Security Support Number</label>
                                        <input type="text" name="zonal_security_support_number"
                                            id="edit_zonal_security_support_number" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>HO Security Support Name</label>
                                        <input type="text" name="ho_security_support_name"
                                            id="edit_ho_security_support_name" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>HO Security Support Email</label>
                                        <input type="text" name="ho_security_support_email_id"
                                            id="edit_ho_security_support_email_id" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>HO Security Support Number</label>
                                        <input type="text" name="ho_security_support_number"
                                            id="edit_ho_security_support_number" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Zonal Marketing Support Name</label>
                                        <input type="text" name="zonal_marketing_support_name"
                                            id="edit_zonal_marketing_support_name" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>Zonal Marketing Support Email</label>
                                        <input type="text" name="zonal_marketing_support_email_id"
                                            id="edit_zonal_marketing_support_email_id" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Zonal Marketing Support Number</label>
                                        <input type="text" name="zonal_marketing_support_number"
                                            id="edit_zonal_marketing_support_number" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>L1 HO Marketing Support Name</label>
                                        <input type="text" name="l1_ho_marketing_support_name"
                                            id="edit_l1_ho_marketing_support_name" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>L1 HO Marketing Support Email</label>
                                        <input type="text" name="l1_ho_marketing_support_email_id"
                                            id="edit_l1_ho_marketing_support_email_id" class="form-control" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>L1 HO Marketing Support Number</label>
                                        <input type="text" name="l1_ho_marketing_support_number"
                                            id="edit_l1_ho_marketing_support_number" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>L2 HO Marketing Support Name</label>
                                        <input type="text" name="l2_ho_marketing_support_name"
                                            id="edit_l2_ho_marketing_support_name" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>L2 HO Marketing Support Email</label>
                                        <input type="text" name="l2_ho_marketing_support_email_id"
                                            id="edit_l2_ho_marketing_support_email_id" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>L2 HO Marketing Support Number</label>
                                        <input type="text" name="l2_ho_marketing_support_number"
                                            id="edit_l2_ho_marketing_support_number" class="form-control" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>Zonal Accountant Name</label>
                                        <input type="text" name="zonal_accountant_name" id="edit_zonal_accountant_name"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Zonal Accountant Email</label>
                                        <input type="text" name="zonal_accountant_email"
                                            id="edit_zonal_accountant_email" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Zonal Accountant Number</label>
                                        <input type="text" name="zonal_accountant_number"
                                            id="edit_zonal_accountant_number" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>HO Account Support Name</label>
                                        <input type="text" name="ho_account_support_name"
                                            id="edit_ho_account_support_name" class="form-control" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>HO Account Support Email</label>
                                        <input type="text" name="ho_account_support_email_id"
                                            id="edit_ho_account_support_email_id" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>HO Account Support Number</label>
                                        <input type="text" name="ho_account_support_number"
                                            id="edit_ho_account_support_number" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Region VM Name</label>
                                        <input type="text" name="region_vm_name" id="edit_region_vm_name"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Region VM Email</label>
                                        <input type="text" name="region_vm_email_id" id="edit_region_vm_email_id"
                                            class="form-control" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label>Region VM Number</label>
                                        <input type="text" name="region_vm_number" id="edit_region_vm_number"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Zonal IT Support Name</label>
                                        <input type="text" name="zonal_it_support_name" id="edit_zonal_it_support_name"
                                            class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Zonal IT Support Email</label>
                                        <input type="text" name="zonal_it_support_email"
                                            id="edit_zonal_it_support_email" class="form-control" />
                                    </div>

                                    <div class="col-md-3">
                                        <label>Zonal IT Support Number</label>
                                        <input type="text" name="zonal_it_support_number"
                                            id="edit_zonal_it_support_number" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary btn-block">Update</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <script>

                $(document).ready(function () {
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

                $(document).on("click", ".editBtn", function () {
                    let btn = $(this);

                    $("#edit_id").val(btn.data("id"));
                    $("#edit_store_name").val(btn.data("store_name"));
                    $("#edit_site_code").val(btn.data("site_code"));
                    $("#edit_address").val(btn.data("address"));
                    $("#edit_pincode").val(btn.data("pincode"));
                    $("#edit_region").val(btn.data("region"));
                    $("#edit_zone").val(btn.data("zone"));
                    $("#edit_store_type").val(btn.data("store_type"));
                    $("#edit_doo").val(btn.data("doo"));
                    $("#edit_area").val(btn.data("area"));
                    $("#edit_store_grade_23_24").val(btn.data("store_grade_23_24"));
                    $("#edit_latitude").val(btn.data("latitude"));
                    $("#edit_longitude").val(btn.data("longitude"));
                    $("#edit_districts").val(btn.data("districts"));
                    $("#edit_city").val(btn.data("city"));
                    $("#edit_state").val(btn.data("state"));
                    $("#edit_tier").val(btn.data("tier"));
                    $("#edit_store_nature").val(btn.data("store_nature"));
                    $("#edit_type").val(btn.data("type"));
                    $("#edit_store_mail_id").val(btn.data("store_mail_id"));
                    $("#edit_store_mobile_number").val(btn.data("store_mobile_number"));
                    $("#edit_rm").val(btn.data("rm"));
                    $("#edit_rm_mail_id").val(btn.data("rm_mail_id"));
                    $("#edit_rm_mobile_number").val(btn.data("rm_mobile_number"));
                    $("#edit_rom").val(btn.data("rom"));
                    $("#edit_rom_mail_id").val(btn.data("rom_mail_id"));
                    $("#edit_rom_mobile_number").val(btn.data("rom_mobile_number"));
                    $("#edit_zbh_name").val(btn.data("zbh_name"));
                    $("#edit_zbh_mail").val(btn.data("zbh_mail"));
                    $("#edit_zbh_mob_no").val(btn.data("zbh_mob_no"));
                    $("#edit_zcoe_name").val(btn.data("zcoe_name"));
                    $("#edit_zcoe_mail").val(btn.data("zcoe_mail"));
                    $("#edit_zcoe_mob_no").val(btn.data("zcoe_mob_no"));
                    $("#edit_zhr_name").val(btn.data("zhr_name"));
                    $("#edit_zhr_mail").val(btn.data("zhr_mail"));
                    $("#edit_zhr_mob_no").val(btn.data("zhr_mob_no"));
                    $("#edit_zonal_maintenance_name").val(btn.data("zonal_maintenance_name"));
                    $("#edit_zonal_maintenance_email").val(btn.data("zonal_maintenance_email"));
                    $("#edit_zonal_maintenance_no").val(btn.data("zonal_maintenance_no"));
                    $("#edit_ho_maintenance_name").val(btn.data("ho_maintenance_name"));
                    $("#edit_ho_maintenance_email").val(btn.data("ho_maintenance_email"));
                    $("#edit_ho_maintenance_no").val(btn.data("ho_maintenance_no"));
                    $("#edit_zonal_security_support_name").val(btn.data("zonal_security_support_name"));
                    $("#edit_zonal_security_support_email_id").val(btn.data("zonal_security_support_email_id"));
                    $("#edit_zonal_security_support_number").val(btn.data("zonal_security_support_number"));
                    $("#edit_ho_security_support_name").val(btn.data("ho_security_support_name"));
                    $("#edit_ho_security_support_email_id").val(btn.data("ho_security_support_email_id"));
                    $("#edit_ho_security_support_number").val(btn.data("ho_security_support_number"));
                    $("#edit_zonal_marketing_support_name").val(btn.data("zonal_marketing_support_name"));
                    $("#edit_zonal_marketing_support_email_id").val(btn.data("zonal_marketing_support_email_id"));
                    $("#edit_zonal_marketing_support_number").val(btn.data("zonal_marketing_support_number"));
                    $("#edit_l1_ho_marketing_support_name").val(btn.data("l1_ho_marketing_support_name"));
                    $("#edit_l1_ho_marketing_support_email_id").val(btn.data("l1_ho_marketing_support_email_id"));
                    $("#edit_l1_ho_marketing_support_number").val(btn.data("l1_ho_marketing_support_number"));
                    $("#edit_l2_ho_marketing_support_name").val(btn.data("l2_ho_marketing_support_name"));
                    $("#edit_l2_ho_marketing_support_email_id").val(btn.data("l2_ho_marketing_support_email_id"));
                    $("#edit_l2_ho_marketing_support_number").val(btn.data("l2_ho_marketing_support_number"));
                    $("#edit_zonal_accountant_name").val(btn.data("zonal_accountant_name"));
                    $("#edit_zonal_accountant_email").val(btn.data("zonal_accountant_email"));
                    $("#edit_zonal_accountant_number").val(btn.data("zonal_accountant_number"));
                    $("#edit_ho_account_support_name").val(btn.data("ho_account_support_name"));
                    $("#edit_ho_account_support_email_id").val(btn.data("ho_account_support_email_id"));
                    $("#edit_ho_account_support_number").val(btn.data("ho_account_support_number"));
                    $("#edit_region_vm_name").val(btn.data("region_vm_name"));
                    $("#edit_region_vm_email_id").val(btn.data("region_vm_email_id"));
                    $("#edit_region_vm_number").val(btn.data("region_vm_number"));
                    $("#edit_zonal_it_support_name").val(btn.data("zonal_it_support_name"));
                    $("#edit_zonal_it_support_email").val(btn.data("zonal_it_support_email"));
                    $("#edit_zonal_it_support_number").val(btn.data("zonal_it_support_number"));
                    $("#edit_row_created_on").val(btn.data("row_created_on"));
                    $("#edit_active_date_time").val(btn.data("active_date_time"));
                    $("#edit_inactive_date_time").val(btn.data("inactive_date_time"));
                    // $("#edit_status").val(btn.data("status"));

                    $("#editModal").modal("show");
                });

                let currentZone = btn.data("zone");
                $("#edit_zone").val(currentZone);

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

                // $(document).on('click', '.changeStatusBtn', function () {
                //     // console.log("hellooooo sir");
                //     alert("Button clicked!");
                //     var storeId = $(this).data('id');
                //     var newStatus = $(this).data('status');
                //     var actionText = (newStatus == '0') ? 'Inactive' : 'Active'; // Dynamic Text


                //     Swal.fire({
                //         title: 'Are you sure?',
                //         text: "Are you sure you want to " + actionText + " this store?",
                //         icon: 'warning',
                //         showCancelButton: true,
                //         confirmButtonColor: '#91171f',
                //         cancelButtonColor: '#d33',
                //         confirmButtonText: 'Yes, ' + actionText + ' it!',
                //         cancelButtonText: 'Cancel'
                //     }).then((result) => {
                //         if (result.isConfirmed) {
                //             $.ajax({
                //                 url: '../controllers/ajax/change_store_status.php',
                //                 type: 'POST',
                //                 data: { id: storeId, status: newStatus },
                //                 success: function (response) {
                //                     Swal.fire('Updated!', 'Store status has been changed to ' + actionText + '.', 'success');
                //                     $('#storeTable').DataTable().ajax.reload(null, false); // Reload table without resetting paging
                //                 },
                //                 error: function () {
                //                     Swal.fire('Error!', 'Unable to change status.', 'error');
                //                 }
                //             });
                //         }
                //     });
                // });


            </script>

            <script>
                $(document).on('click', '.changeStatusBtn', function () {
                    var storeId = $(this).data('id');
                    var newStatus = $(this).data('status');
                    var username = $(this).data('username');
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
                                data: { id: storeId, status: newStatus,username:username },
                                success: function (response) {

                                    // alert(response);
                                    console.log(response);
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
            <!-- <form action="../controllers/add_store.php" method="POST">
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

                <div class="form-group col-md-6">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Region</label>
                            <input type="text" name="region" class="form-control" required>
                        </div>

                        <label>Zone</label>
                        <select name="zone" id="edit_zone" class="form-control">
                            <option value="">Select</option>
                           
                        </select> -->



            <!-- <input type="text" name="zone" class="form-control" required> -->
            <!-- </div>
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
                <button type="submit" style="background-color: #CD5D67; color:#fff;" class="btn btn-block">Add
                    Store</button>
            </form> -->

            <form action="../controllers/add_store.php" method="POST" autocomplete="off" id="store_add_new_user">
                <!-- <div class="form-row"> -->
                <div class="card">
                    <div class="card-header">
                        <h4 align="center"><b>New Store Creation</b></h4>
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-md-3">
                                <label class="text-danger">Store Name **</label>
                                <input type="text" name="store_name" id="store_name" class="form-control" required />
                            </div>

                            <div class="col-md-3">
                                <label>Site Code</label>
                                <input type="text" name="site_code" id="edit_site_code" class="form-control" />
                            </div>
                            <div class="col-md-3">
                                <label class="text-danger">Username **</label>
                                <input type="text" name="username" class="form-control" placeholder="Email.." required>
                            </div>
                            <div class="col-md-3">
                                <label class="text-danger">Password **</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group row">

                            <div class="col-md-3">
                                <label>Address</label>
                                <input type="text" name="address" id="address" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Pincode</label>
                                <input type="text" name="pincode" id="pincode" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label class="text-danger">Zone **</label>
                                <select name="zone" id="zone" class="form-control" required>
                                    <?php foreach ($zones as $zone): ?>
                                        <option value="<?= htmlspecialchars($zone) ?>">
                                            <?= htmlspecialchars($zone) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="text-danger">Region **</label>
                                <input type="text" name="region" id="region" class="form-control" required />
                            </div>
                        </div>

                        <div class="form-group row">

                            <div class="col-md-3">
                                <label>Store Type</label>
                                <input type="text" name="store_type" id="store_type" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Date of Opening (DOO)</label>
                                <input type="text" name="doo" id="doo" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Area</label>
                                <input type="text" name="area" id="area" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Store Grade</label>
                                <input type="text" name="store_grade_23_24" id="store_grade_23_24"
                                    class="form-control" />
                            </div>
                        </div>


                        <div class="form-group row">
                            <div class="col-md-3">
                                <label>Latitude</label>
                                <input type="text" name="latitude" id="latitude" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Longitude</label>
                                <input type="text" name="longitude" id="longitude" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Districts</label>
                                <input type="text" name="districts" id="districts" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>City</label>
                                <input type="text" name="city" id="city" class="form-control" />
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-3">
                                <label>State</label>
                                <input type="text" name="state" id="state" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Tier</label>
                                <input type="text" name="tier" id="tier" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Store Nature</label>
                                <input type="text" name="store_nature" id="store_nature" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Type</label>
                                <input type="text" name="type" id="type" class="form-control" />
                            </div>
                        </div>

                        <div class="form-group row">

                            <div class="col-md-3">
                                <label class="text-danger">Store Mail ID **</label>
                                <input type="text" name="store_mail_id" id="store_mail_id" class="form-control"
                                    required />
                            </div>

                            <div class="col-md-3">
                                <label>Store Mobile Number</label>
                                <input type="text" name="store_mobile_number" id="store_mobile_number"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>RM</label>
                                <input type="text" name="rm" id="rm" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label class="text-danger">RM Mail ID **</label>
                                <input type="text" name="rm_mail_id" id="rm_mail_id" class="form-control" required />
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-3">
                                <label>RM Mobile Number</label>
                                <input type="text" name="rm_mobile_number" id="rm_mobile_number" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>ROM</label>
                                <input type="text" name="rom" id="rom" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>ROM Mail ID</label>
                                <input type="text" name="rom_mail_id" id="rom_mail_id" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>ROM Mobile Number</label>
                                <input type="text" name="rom_mobile_number" id="rom_mobile_number"
                                    class="form-control" />
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-3">
                                <label>ZBH Name</label>
                                <input type="text" name="zbh_name" id="zbh_name" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>ZBH Mail</label>
                                <input type="text" name="zbh_mail" id="zbh_mail" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>ZBH Mobile No</label>
                                <input type="text" name="zbh_mob_no" id="zbh_mob_no" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>ZCOE Name</label>
                                <input type="text" name="zcoe_name" id="zcoe_name" class="form-control" />
                            </div>
                        </div>
                        <div class="form-group row">

                            <div class="col-md-3">
                                <label>ZCOE Mail</label>
                                <input type="text" name="zcoe_mail" id="zcoe_mail" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>ZCOE Mobile No</label>
                                <input type="text" name="zcoe_mob_no" id="zcoe_mob_no" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>ZHR Name</label>
                                <input type="text" name="zhr_name" id="zhr_name" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>ZHR Mail</label>
                                <input type="text" name="zhr_mail" id="zhr_mail" class="form-control" />
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-3">
                                <label>ZHR Mobile No</label>
                                <input type="text" name="zhr_mob_no" id="zhr_mob_no" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Zonal Maintenance Name</label>
                                <input type="text" name="zonal_maintenance_name" id="zonal_maintenance_name"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Zonal Maintenance Email</label>
                                <input type="text" name="zonal_maintenance_email" id="zonal_maintenance_email"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Zonal Maintenance No</label>
                                <input type="text" name="zonal_maintenance_no" id="zonal_maintenance_no"
                                    class="form-control" />
                            </div>
                        </div>

                        <div class="form-group row">

                            <div class="col-md-3">
                                <label>HO Maintenance Name</label>
                                <input type="text" name="ho_maintenance_name" id="ho_maintenance_name"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>HO Maintenance Email</label>
                                <input type="text" name="ho_maintenance_email" id="ho_maintenance_email"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>HO Maintenance No</label>
                                <input type="text" name="ho_maintenance_no" id="ho_maintenance_no"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Zonal Security Support Name</label>
                                <input type="text" name="zonal_security_support_name" id="zonal_security_support_name"
                                    class="form-control" />
                            </div>
                        </div>
                        <div class="form-group row">

                            <div class="col-md-3">
                                <label>Zonal Security Support Email</label>
                                <input type="text" name="zonal_security_support_email_id"
                                    id="zonal_security_support_email_id" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Zonal Security Support Number</label>
                                <input type="text" name="zonal_security_support_number"
                                    id="zonal_security_support_number" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>HO Security Support Name</label>
                                <input type="text" name="ho_security_support_name" id="ho_security_support_name"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>HO Security Support Email</label>
                                <input type="text" name="ho_security_support_email_id" id="ho_security_support_email_id"
                                    class="form-control" />
                            </div>
                        </div>
                        <div class="form-group row">


                            <div class="col-md-3">
                                <label>HO Security Support Number</label>
                                <input type="text" name="ho_security_support_number" id="ho_security_support_number"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Zonal Marketing Support Name</label>
                                <input type="text" name="zonal_marketing_support_name" id="zonal_marketing_support_name"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Zonal Marketing Support Email</label>
                                <input type="text" name="zonal_marketing_support_email_id"
                                    id="zonal_marketing_support_email_id" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Zonal Marketing Support Number</label>
                                <input type="text" name="zonal_marketing_support_number"
                                    id="zonal_marketing_support_number" class="form-control" />
                            </div>
                        </div>

                        <div class="form-group row">


                            <div class="col-md-3">
                                <label>L1 HO Marketing Support Name</label>
                                <input type="text" name="l1_ho_marketing_support_name" id="l1_ho_marketing_support_name"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>L1 HO Marketing Support Email</label>
                                <input type="text" name="l1_ho_marketing_support_email_id"
                                    id="l1_ho_marketing_support_email_id" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>L1 HO Marketing Support Number</label>
                                <input type="text" name="l1_ho_marketing_support_number"
                                    id="l1_ho_marketing_support_number" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>L2 HO Marketing Support Name</label>
                                <input type="text" name="l2_ho_marketing_support_name" id="l2_ho_marketing_support_name"
                                    class="form-control" />
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-3">
                                <label>L2 HO Marketing Support Email</label>
                                <input type="text" name="l2_ho_marketing_support_email_id"
                                    id="l2_ho_marketing_support_email_id" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>L2 HO Marketing Support Number</label>
                                <input type="text" name="l2_ho_marketing_support_number"
                                    id="l2_ho_marketing_support_number" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Zonal Accountant Name</label>
                                <input type="text" name="zonal_accountant_name" id="zonal_accountant_name"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Zonal Accountant Email</label>
                                <input type="text" name="zonal_accountant_email" id="zonal_accountant_email"
                                    class="form-control" />
                            </div>
                        </div>

                        <div class="form-group row">


                            <div class="col-md-3">
                                <label>Zonal Accountant Number</label>
                                <input type="text" name="zonal_accountant_number" id="zonal_accountant_number"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>HO Account Support Name</label>
                                <input type="text" name="ho_account_support_name" id="ho_account_support_name"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>HO Account Support Email</label>
                                <input type="text" name="ho_account_support_email_id" id="ho_account_support_email_id"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>HO Account Support Number</label>
                                <input type="text" name="ho_account_support_number" id="ho_account_support_number"
                                    class="form-control" />
                            </div>
                        </div>

                        <div class="form-group row">

                            <div class="col-md-3">
                                <label>Region VM Name</label>
                                <input type="text" name="region_vm_name" id="region_vm_name" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Region VM Email</label>
                                <input type="text" name="region_vm_email_id" id="region_vm_email_id"
                                    class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Region VM Number</label>
                                <input type="text" name="region_vm_number" id="region_vm_number" class="form-control" />
                            </div>

                            <div class="col-md-3">
                                <label>Zonal IT Support Name</label>
                                <input type="text" name="zonal_it_support_name" id="zonal_it_support_name"
                                    class="form-control" />
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-4">
                                <label>Zonal IT Support Email</label>
                                <input type="text" name="zonal_it_support_email" id="zonal_it_support_email"
                                    class="form-control" />
                            </div>

                            <div class="col-md-4">
                                <label>Zonal IT Support Number</label>
                                <input type="text" name="zonal_it_support_number" id="zonal_it_support_number"
                                    class="form-control" />
                            </div>
                            <div class="col-md-4">
                                <label>Status</label>
                                    <select class="form-control" for="status" name="status" id="status">
                                        <option value="1">Active</option>
                                        <option value="0">In Active</option>
                                    </select>
                            </div>

                           
                        </div>
                        <div class="form-group row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary btn-block">Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        </div>
    </main>

    <?php include '../includes/footer.php'; ?>
</body>

<script>
    document.getElementById("store_add_new_user").addEventListener("submit", function (event) {
        // Show a confirmation dialog
        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");

        // Prevent form submission if the user clicks "Cancel"
        if (!userConfirmed) {
            event.preventDefault(); // Stop form submission
        }
    });
</script>

</html>
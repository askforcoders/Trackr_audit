<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Store</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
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


 <!-- Bootstrap 4 CSS -->
 <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"> -->

<!-- DataTables Bootstrap 4 CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css">

<!-- jQuery & DataTables Scripts -->
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>


            <div class="tab-pane container-fluid active" id="home">
                <br>

                <table id="storeTable" class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Store Name</th>
                    <th>Site Code</th>
                    <th>Address</th>
                    <th>Pincode</th>
                    <th>Region</th>
                    <th>Zone</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT s.*, su.username, su.password FROM stores s LEFT JOIN store_user su ON s.id = su.store_id AND su.user_category_id='3'";
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['store_name']}</td>
                        <td>{$row['site_code']}</td>
                        <td>{$row['address']}</td>
                        <td>{$row['pincode']}</td>
                        <td>{$row['region']}</td>
                        <td>{$row['zone']}</td>
                        <td>{$row['store_mail_id']}</td>
                        <td>{$row['store_mobile_number']}</td>
                        <td>{$row['username']}</td>
                        <td>{$row['password']}</td>
                        <td>
                            <button class='btn btn-secondary btn-block editBtn' 
                                data-id='{$row['id']}' 
                                data-store_name='{$row['store_name']}' 
                                data-site_code='{$row['site_code']}' 
                                data-address='{$row['address']}'
                                data-pincode='{$row['pincode']}' 
                                data-region='{$row['region']}' 
                                data-zone='{$row['zone']}' 
                                data-store_mail_id='{$row['store_mail_id']}'
                                data-store_mobile_number='{$row['store_mobile_number']}' 
                                data-username='{$row['username']}'
                                data-password='{$row['password']}'>
                                Edit
                            </button>
                          
                        </td>
                    </tr>";
                }
                ?>

<!-- <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</a> -->
            </tbody>
        </table>

        <?php
$zoneQuery = "SELECT DISTINCT zone FROM stores";
$zoneResult = mysqli_query($conn, $zoneQuery);
$zones = [];
while ($zoneRow = mysqli_fetch_assoc($zoneResult)) {
    $zones[] = $zoneRow['zone'];
}
?>
<!-- Edit Modal -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Store</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form action="../controllers/edit_store.php" method="POST">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="form-group">
                        <label>Store Name</label>
                        <input type="text" name="store_name" id="edit_store_name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Site Code</label>
                        <input type="text" name="site_code" id="edit_site_code" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" id="edit_address" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Pincode</label>
                        <input type="text" name="pincode" id="edit_pincode" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Region</label>
                        <input type="text" name="region" id="edit_region" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Zone</label>
                        <select name="zone" id="edit_zone" class="form-control">
                            <?php foreach ($zones as $zone): ?>
                                <option value="<?= htmlspecialchars($zone) ?>"><?= htmlspecialchars($zone) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="store_mail_id" id="edit_store_mail_id" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Mobile</label>
                        <input type="text" name="store_mobile_number" id="edit_store_mobile_number" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" id="edit_username" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="text" name="password" id="edit_password" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-block" style="background-color: #CD5D67; color:#fff;">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>

$(document).ready(function() {
        $("#storeTable").DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false
        });
    });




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


















<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - FMCG Mismatch Division Department Control Setting</title>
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
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">FMCG Mismatch Division Department Control Setting</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link " data-toggle="tab" href="#home">FMCG Mismatch Division Department Control Setting
                    Creation</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#menu2">FMCG Mismatch Division Department Control
                    Setting View
                </a>
            </li>

        </ul>

        <div class="tab-content">
            <br>
            <div class="tab-pane container-fluid " id="home">



                <form action="../controllers/fmcg_price_mismatch_division_department_controll_setting_add.php"
                    method="POST" id="adminControlForm">
                    <table class="table table-bordered" id="controlTable">
                        <thead>
                            <tr>
                                <th>Date (DD)</th>
                                <th>Day Name</th>
                                <th>Division(s)</th>
                                <th>Department(s)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="controlTableBody">
                            <tr>
                                <td>
                                    <select name="fmcg_date[]" class="form-control fmcg_date">
                                        <option value="">Select Date (DD)</option>
                                        <?php
                                        for ($i = 1; $i <= 31; $i++) {
                                            echo "<option value='$i'>$i</option>";
                                        }
                                        ?>
                                    </select>

                                </td>

                                <td>
                                    <select name="day_name[]" class="form-control day_name">
                                        <option value="">Select Day Name</option>
                                        <?php
                                        for ($i = 1; $i <= 31; $i++) {
                                            echo "<option value='$i'>Day-$i</option>";
                                        }
                                        ?>
                                    </select>

                                </td>

                                <td>
                                    <select name="division_ids[]" id="division" class="form-control division_select">
                                        <option value="">Select Division</option>
                                        <?php
                                        $sql = "SELECT id, division_name FROM pi_division";
                                        $result = $conn->query($sql);
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['division_name']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                </td>

                                <td>
                                    <select name="department_ids[0][]" class="form-control department_select" multiple>
                                        <option value="">Select Department</option>
                                    </select>

                                </td>

                                <td><img src="../img/cancel.png" width="25px" class="removeRow"></td>
                            </tr>
                        </tbody>
                     
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-center">
                                    <button type="submit" class="btn btn-primary btn-block btn-sm" id="fmcg_saveBtn">
                                        Save
                                        Control Settings</button>
                                </td>
                                <td colspan="1">
                                    <button type="button" class="btn btn-secondary btn-sm" id="addRowBtn">+ Add New
                                        Row</button>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </form>


                <script>

                    function initializeSelect2() {


                        $('.fmcg_date').select2({
                            placeholder: "Select Date(DD)",
                            allowClear: true,
                            width: '100%'
                        });

                        $('.division_select').select2({
                            placeholder: "Select Division(s)",
                            allowClear: true,
                            width: '100%'
                        });

                        $('.department_select').select2({
                            placeholder: "Select Department(s)",
                            allowClear: true,
                            width: '100%'
                        });

                    }

                    $(document).ready(function () {
                        initializeSelect2(); // Initialize when the page loads

                        // If you are adding rows dynamically, reinitialize after adding new row:
                        $('#addRowBtn').on('click', function () {
                            // Your logic to append the new row (not shown here)
                            initializeSelect2(); // Re-initialize Select2 for new fields
                        });

                    });



                    document.getElementById('fmcg_saveBtn').addEventListener('click', function (event) {
                        event.preventDefault(); // Stop form submission

                        Swal.fire({
                            title: 'Are you sure?',
                            text: "Do you want to save the Price Mismatch Settings?",
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#CD5D67',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Yes, Save it!',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById('adminControlForm').submit(); // Submit the form
                            }
                        });
                    });



                    let rowCount = 1;

                    // Function to add a new row
                    $('#addRowBtn').click(function () {
                        // let firstDate = $('input[name="fmcg_date[]"]').first().val();
                        let firstDate = $('select[name="fmcg_date[]"]').first().val() || '';
                        let newRow = `
                        <tr>
                            <td>
                                <select name="fmcg_date[]" class="form-control fmcg_date">
                                    <option value="">Select Date (DD)</option>
                                    <?php
                                    for ($i = 1; $i <= 31; $i++) {
                                        echo "<option value='$i'>$i</option>";
                                    }
                                    ?>
                                </select>
                            </td>

                            <td>
                                <select name="day_name[]" class="form-control day_name">
                                    <option value="">Select Day Nmae</option>
                                    <?php
                                    for ($i = 1; $i <= 31; $i++) {
                                        echo "<option value='$i'>Day-$i</option>";
                                    }
                                    ?>
                                </select>

                            </td>

                            <td>
                                <select name="division_ids[${rowCount}]" class="form-control division_select">
                                    <option value="">Select Division</option>
                                    <?php
                                    $sql = "SELECT id, division_name FROM pi_division";
                                    $result = $conn->query($sql);
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['division_name']) . "</option>";
                                    }
                                    ?>
                                </select>
                            </td>

                            <td>
                                <select name="department_ids[${rowCount}][]" class="form-control department_select" multiple>
                                    <option value="">Select Section</option>
                                </select>
                            </td>       
                            <td><img src="../img/cancel.png" width="30px" class="removeRow"></td>
                        </tr>`;
                        $('#controlTableBody').append(newRow);
                        rowCount++;
                    });

                    // Remove row
                    $(document).on('click', '.removeRow', function () {
                        $(this).closest('tr').remove();
                    });

                    // Division to Section cascading

                    $(document).on('change', '.division_select', function () {

                        let $row = $(this).closest('tr');
                        let divisionId = $(this).val();
                        let $sectionDropdown = $row.find('.department_select');
                        $sectionDropdown.empty().append('<option value="">Select Section</option>');

                        if (divisionId) {
                            $.ajax({
                                url: '../controllers/ajax/ajax_get_pi_section_for_price_mismatch.php?division_id=' + divisionId,
                                type: 'GET',
                                success: function (response) {
                                    try {
                                        let sections = JSON.parse(response);
                                        sections.forEach(section => {
                                            $sectionDropdown.append(`<option value="${section.id}">${section.department_name}</option>`);
                                        });
                                    } catch (err) {
                                        $sectionDropdown.html(response);
                                    }
                                }
                            });
                        }
                    });

                </script>
            </div>

            <div class="tab-pane  container-fluid active" id="menu2">
                <table class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>FMCG Date (DD)</th>
                            <th>Day</th>
                            <th>Division</th>
                            <th>Department</th>
                            <th>Created On</th>
                            <th>Status</th>
                            <th>Edit</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $count = 1;
                        // Updated query to match your new table
                        $sql = "SELECT id, date_of_fmcg_price_controll_setting, day_name, division_id, department, row_created_on, permission 
                FROM fmcg_price_mismatch_division_department_controll_setting 
                ORDER BY id DESC";

                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {

                                $statusText = $row['permission'] == 1 ? 'Active' : 'Inactive';
                                $statusClass = $row['permission'] == 1 ? 'text-success' : 'text-danger';
                                $current_status = "<span class='" . $statusClass . "'>" . $statusText . "</span>";
                                $row_created_on = dateForm($row['row_created_on']);


                                $division_table = fetch_data($conn, 'pi_division', 'id', $row['division_id']);
                                $division_name = $division_table['division_name'];

                                // Decode department JSON
                                $departments = json_decode($row['department'], true);
                                $departmentHtml = 'N/A';

                                if (!empty($departments) && is_array($departments)) {
                                    $departmentHtml = '<ul style="padding-left: 18px; margin: 0;">';
                                    foreach ($departments as $dept) {

                                        $department_table = fetch_data($conn, 'pi_department', 'id', $dept);
                                        $department_name = $department_table['department_name'];

                                        $departmentHtml .= '<li>' . htmlspecialchars($department_name) . '</li>';
                                    }
                                    $departmentHtml .= '</ul>';
                                }


                                echo "<tr>

                    <td>{$count}</td>
                    <td>{$row['date_of_fmcg_price_controll_setting']}</td>
                    <td>{$row['day_name']}</td>
                    <td>{$division_name}</td>
                    <td>{$departmentHtml}</td>
                    <td>{$row_created_on}</td>
                    <td>{$current_status}</td>
                   <td>

                        <span class='editBtn' 
                            data-id='{$row['id']}' 
                            data-fmcg_date='{$row['date_of_fmcg_price_controll_setting']}'
                            
                            data-day_name='{$row['day_name']}'
                            data-division_ids='{$row['division_id']}'
                            data-department_ids='" . htmlspecialchars($row['department'], ENT_QUOTES, 'UTF-8') . "'
                            data-permission='{$row['permission']}'>
                            <img src='../img/edit.png' width='25px'>
                        </span>
                    </td>

                    <td>
                        <button class='btn btn-sm btn-danger statusBtn' 
                            data-id='{$row['id']}' 
                            data-permission='{$row['permission']}'>
                            ⚡ Change Status
                        </button>
                    </td></tr>";
                                $count++;
                            }
                        } else {
                            echo "<tr><td colspan='9' class='text-center'>No Control Settings Found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <!-- // data-department_ids='{$row['department']}' -->

                <div class="modal fade" id="editControlModal" tabindex="-1" role="dialog"
                    aria-labelledby="editControlModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">

                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Control Settings</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <form id="editControlForm" method="POST"
                                action="../controllers/fmcg_price_mismatch_division_department_controll_setting_update.php">
                                <div class="modal-body">

                                    <input type="hidden" name="id" id="edit_id">
                                    <div class="form-group">
                                        <label>Fmcg Date (DD)</label>
                                        <select name="fmcg_date" id="edit_control_date" class="form-control">
                                            <?php for ($i = 1; $i <= 31; $i++) {
                                                echo "<option value='{$i}'>{$i}</option>";
                                            } ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Day Name(DD)</label>
                                        <select name="day_name" id="edit_day_name" class="form-control">
                                            <?php for ($i = 1; $i <= 31; $i++) {
                                                echo "<option value='$i'>Day-$i</option>";
                                            } ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Division</label>
                                        <!-- <input type="text" id="edit_division" class="form-control" readonly> -->

                                        <select name="edit_division" id="edit_division"
                                            class="form-control division_select">
                                            <option value="">Select Division</option>
                                            <?php
                                            $sql = "SELECT id, division_name FROM `pi_division`";
                                            $result = $conn->query($sql);
                                            while ($row = $result->fetch_assoc()) {
                                                echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['division_name']) . "</option>";
                                            }
                                            ?>
                                        </select>


                                    </div>
                                    <div class="form-group">
                                        <label>Department</label>

                                        <select name="edit_department[]" id="edit_department"
                                            class="form-control department_select" multiple>
                                            <option value="">Select Department</option>
                                        </select>


                                    </div>
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="permission" id="edit_status" class="form-control">
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary" id="updateBtn"> Update</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                        Cancel</button>
                                </div>

                            </form>
                        </div>

                    </div>
                </div>



                <script>

                    $(document).on('click', '.statusBtn', function () {
                        var id = $(this).data('id');
                        var currentStatus = $(this).data('permission');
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
                                    url: '../controllers/update_fmcg_price_mismatch_setting.php',
                                    type: 'POST',
                                    data: { id: id, permission: currentStatus },
                                    success: function (response) {
                                        Swal.fire({
                                            title: 'Success!',
                                            text: response,
                                            icon: 'success',
                                            confirmButtonColor: '#CD5D67'
                                        }).then(() => {
                                            location.reload();
                                        });
                                    },
                                    error: function () {
                                        Swal.fire('Error!', 'There was a problem updating the status.', 'error');
                                    }
                                });
                            }
                        });
                    });


                    $(document).on('click', '.editBtn', function () {
                        let id = $(this).data('id');
                        let fmcg_date = $(this).data('fmcg_date');
                        let day_name = $(this).data('day_name');
                        let division_ids = $(this).data('division_ids');
                        // let department_ids_json = $(this).data('department_ids');
                        let department_ids = JSON.parse($(this).attr('data-department_ids')); // Correct way
                        let permission = $(this).data('permission');

                        //  let department_ids = JSON.parse(department_ids_json); // Convert to array [3, 5]

                        // Fill form
                        $('#edit_id').val(id);
                        $('#edit_control_date').val(fmcg_date);
                        $('#edit_day_name').val(day_name);
                        $('#edit_division').val(division_ids);
                        // $('#edit_department').data('selected', department_ids); // set selected dept ID
                        $('#edit_division').trigger('change');
                        $('#edit_status').val(permission);


                        // Load department options after division change and then preselect
                        $.ajax({
                            url: '../controllers/ajax/ajax_get_pi_section_for_price_mismatch.php?division_id=' + division_ids,
                            type: 'GET',
                            success: function (response) {
                                let sections = JSON.parse(response);
                                let $departmentDropdown = $('#edit_department');
                                $departmentDropdown.empty();

                                sections.forEach(function (section) {
                                    let isSelected = department_ids.includes(parseInt(section.id));
                                    $departmentDropdown.append(
                                        `<option value="${section.id}" ${isSelected ? 'selected' : ''}>${section.department_name}</option>`
                                    );
                                });

                                // If you're using select2
                                $departmentDropdown.trigger('change');
                            }
                        });


                        $('#editControlModal').modal('show');
                    });


                    $(document).on('change', '#edit_division', function () {
                        let divisionId = $(this).val();
                        let selectedDepartmentId = $('#edit_department').data('selected');

                        $('#edit_department').empty().append('<option value="">Loading...</option>');

                        if (divisionId) {
                            $.ajax({
                                url: '../controllers/ajax/ajax_get_pi_section_for_price_mismatch.php?division_id=' + divisionId,
                                type: 'GET',
                                success: function (response) {
                                    try {
                                        let sections = JSON.parse(response);
                                        $('#edit_department').empty().append('<option value="">Select Department</option>');
                                        sections.forEach(function (section) {
                                            let selected = section.id == selectedDepartmentId ? 'selected' : '';
                                            $('#edit_department').append(`<option value="${section.id}" ${selected}>${section.department_name}</option>`);
                                        });
                                    } catch (err) {
                                        $('#edit_department').html('<option value="">Error loading sections</option>');
                                    }
                                },
                                error: function () {
                                    $('#edit_department').html('<option value="">Error loading section</option>');
                                }
                            });
                        } else {
                            $('#edit_department').html('<option value="">Select Department</option>');
                        }
                    });


                    $(document).on('click', '#updateBtn', function (e) {
                        e.preventDefault();

                        Swal.fire({
                            title: 'Are you sure?',
                            text: "Do you want to submit the changes?",
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#CD5D67',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Yes, Submit',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $('#editControlForm').submit(); // ✅ submit form if confirmed
                            }
                        });
                    });
                </script>
            </div>
        </div>
    </main>
    <?php include '../includes/footer.php'; ?>
</body>

</html>
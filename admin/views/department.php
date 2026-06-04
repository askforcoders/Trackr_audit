<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Department</title>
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
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            height: 45px;

            box-sizing: border-box;
        }
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Department List with Division and Section </h1>
        </div>

        <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#addDepartmentModal">
            + Add Department
        </button><br><br>

        <div class="card mb-4">
            <div class="card-body">
                <form id="filterForm" class="form-row align-items-end">
                    <div class="form-group  col-md-3">
                        <label for="filterDivision">Division</label>
                        <select class="form-control" id="filterDivision" name="division_id">
                            <option value="">All Divisions</option>
                            <?php
                            $divQuery = mysqli_query($conn, "SELECT id, division_name FROM pi_division WHERE status=1");
                            while ($div = mysqli_fetch_assoc($divQuery)) {
                                echo "<option value='{$div['id']}'>{$div['division_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group col-md-3">
                        <label for="filterSection">Section</label>
                        <select class="form-control" id="filterSection" name="section_id">
                            <option value="">All Sections</option>
                        </select>
                    </div>

                    <div class="form-group col-md-3">
                        <label for="filterDepartment">Department</label>
                        <select class="form-control" id="filterDepartment" name="department_id">
                            <option value="">All Departments</option>

                        </select>
                    </div>

                    <div class="form-group col-md-3 text-right">
                        <button type="submit" class="btn btn-danger btn btn-block">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="container mt-4">
            <table class="table table-bordered mt-4" id="departmentTable">
                <thead>
                    <tr>
                        <th>Division Name</th>
                        <th>Section Name</th>
                        <th>Department Name</th>
                    </tr>
                </thead>
                <tbody id="departmentTableBody">

                </tbody>
            </table>
        </div>

        <div class="modal fade" id="addDepartmentModal" tabindex="-1" role="dialog"
            aria-labelledby="addDepartmentModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form id="addDepartmentForm">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add New Department</h5>
                            <button type="button" class="close " data-dismiss="modal" aria-label="Close">
                                <span>&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <div class="form-group">
                                <label for="divisionSelect">Division</label>
                                <select class="form-control" id="divisionSelect" name="division_id" required>
                                    <option value="">Select Division</option>
                                    <?php
                                    $divQuery = mysqli_query($conn, "SELECT id, division_name FROM pi_division WHERE status=1");
                                    while ($div = mysqli_fetch_assoc($divQuery)) {
                                        echo "<option value='{$div['id']}'>{$div['division_name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="sectionSelect">Section</label>
                                <select class="form-control" id="sectionSelect" name="section_id" required>


                                </select>
                            </div>

                            <div class="form-group">
                                <label for="departmentName">Department Name</label>
                                <input type="text" class="form-control" name="department_name" id="departmentName"
                                    required>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <span id="duplicateWarning" style="color:red; display:none; flex: 1;"></span>
                            <button type="submit" class="btn" id="saveBtn"
                                style="background:#91171f;color:#fff;">Save</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>


    <script>
        $('#filterDivision, #filterSection, #filterDepartment, #divisionSelect, #sectionSelect').select2({ selectOnClose: true, width: '100%' });

        $(document).ready(function () {

               $('#departmentTable').DataTable({ 
        "pageLength": 10, 
        "lengthMenu": [5, 10, 25, 50, 100], 
        "ordering": true 
    });
            // 👉 Load all departments on page load
    $('#filterForm').trigger('submit');



            // $('#departmentTable').DataTable({ "pageLength": 10, "lengthMenu": [5, 10, 25, 50, 100], "ordering": true });
        
  });
        $('#divisionSelect').on('change', function () {
            let divisionId = $(this).val();
            $.ajax({
                url: '../../store/controllers/ajax/ajax_get_pi_section.php',
                type: 'GET',
                data: { division_id: divisionId },
                dataType: 'json',
                success: function (data) {
                    let options = '<option value="">All Sections</option>';
                    data.forEach(section => options += `<option value="${section.id}">${section.section_name}</option>`);
                    $('#sectionSelect').html(options);
                }
            });
        });

        $('#filterDivision').on('change', function () {
            let divisionId = $(this).val();
            $.ajax({
                url: '../../store/controllers/ajax/ajax_get_pi_section.php',
                type: 'GET',
                data: { division_id: divisionId },
                dataType: 'json',
                success: function (data) {
                    let options = '<option value="">All Sections</option>';
                    data.forEach(section => options += `<option value="${section.id}">${section.section_name}</option>`);
                    $('#filterSection').html(options);
                }
            });
        });

        $('#filterSection').on('change', function () {
            let sectionId = $(this).val();
            $.ajax({
                // url: '../controllers/ajax/ajax_get_department_by_section.php',
                url: '../controllers/ajax/ajax_get_department_by_section.php',
                type: 'GET',
                data: { section_id: sectionId },
                dataType: 'json',
                success: function (response) {
                    let options = '<option value="">All Departments</option>';
                    response.forEach(item => options += `<option value="${item.id}">${item.department_name}</option>`);
                    $('#filterDepartment').html(options);
                }
            });
        });


      
        $('#filterForm').on('submit', function (e) {
            e.preventDefault();
            const divisionId = $('#filterDivision').val();
            const sectionId = $('#filterSection').val();
            const departmentId = $('#filterDepartment').val();

            $.ajax({
                url: '../controllers/ajax/ajax_filter_departments.php',
                type: 'GET',
                data: { division_id: divisionId, section_id: sectionId, department_id: departmentId },
                success: function (html) {
                    $('#departmentTable').DataTable().destroy();
                    $('#departmentTableBody').html(html);
                    $('#departmentTable').DataTable();
                }
            });
        });

        $('#addDepartmentForm').on('submit', function (e) {
            e.preventDefault();
            $.ajax({
                url: '../controllers/add_department.php',
                type: 'POST',
                data: $(this).serialize(),
                success: function (res) {
                    $('#addDepartmentModal').modal('hide');
                    Swal.fire({
                        title: 'Success!',
                        text: res,
                        icon: 'success',
                        confirmButtonColor: '#91171f',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        location.reload();
                    });
                }
            });
        });

        $('#departmentName').on('change keyup', function () {
            const divisionId = $('#divisionSelect').val();
            const sectionId = $('#sectionSelect').val();
            const departmentName = $('#departmentName').val().trim();

            if (departmentName) {
                $.ajax({
                    url: '../controllers/ajax/ajax_check_department_exists.php',
                    type: 'POST',
                    data: {
                        department_name: departmentName
                    },
                    success: function (response) {
                        if (response === 'exists') {
                            $('#saveBtn').prop('disabled', true);
                            $('#duplicateWarning').text('This department already exists.').show();
                        } else {
                            $('#saveBtn').prop('disabled', false);
                            $('#duplicateWarning').hide();
                        }
                    }
                });
            } else {
                $('#saveBtn').prop('disabled', false);
                $('#duplicateWarning').hide();
            }
        });



    </script>
</body>

</html>
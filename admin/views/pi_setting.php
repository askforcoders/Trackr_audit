<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - PI</title>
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
            <h1 class="pageHeading h2">PI Register</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link " data-toggle="tab" href="#home">PI Register Control Setiing Creation</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#menu2">PI Register Control Setiing Creation View </a>
            </li>
          
        </ul>

        <div class="tab-content">
        <br>
<div class="tab-pane container-fluid " id="home">



<form action="../controllers/add_pi_control_setting.php" method="POST" id="adminControlForm">
    <table class="table table-bordered" id="controlTable">
        <thead>
            <tr>
                <th>Date (DD)</th>
                <th>Division(s)</th>
                <th>Section(s)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="controlTableBody">
            <tr>
                <td>
                <select name="pi_date[]" class="form-control pi_date" >
    <option value="">Select Date (DD)</option>
    <?php
    for ($i = 1; $i <= 31; $i++) {
        echo "<option value='$i'>$i</option>";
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
                    <select name="section_ids[]" class="form-control section_select" id="section">
                        <!-- Section options will be loaded based on Division -->
                    </select>
                </td>
                <td><img src="../img/cancel.png" width="25px" class="removeRow"></td>
            </tr>
        </tbody>
         <!-- ✅ Table Footer with Buttons -->
         <tfoot>
            <tr>
                <td colspan="3" class="text-center">
                <button type="submit" class="btn btn-primary btn-block btn-sm" id="saveBtn"> Save Control Settings</button>
                </td>
                <td colspan="1">
                <button type="button" class="btn btn-secondary btn-sm" id="addRowBtn">+ Add New Row</button>
                </td>
            </tr>
        </tfoot>
    </table>
    
</form>


    <script>

 function initializeSelect2() {

  
    $('.pi_date').select2({
        placeholder: "Select Date(DD)",
        allowClear: true,
        width: '100%'
    });
    
    $('.division_select').select2({
        placeholder: "Select Division(s)",
        allowClear: true,
        width: '100%'
    });

    $('.section_select').select2({
        placeholder: "Select Section(s)",
        allowClear: true,
        width: '100%'
    });
}

$(document).ready(function() {
    initializeSelect2(); // Initialize when the page loads

    // If you are adding rows dynamically, reinitialize after adding new row:
    $('#addRowBtn').on('click', function() {
        // Your logic to append the new row (not shown here)
        initializeSelect2(); // Re-initialize Select2 for new fields
    });
});



document.getElementById('saveBtn').addEventListener('click', function(event) {
        event.preventDefault(); // Stop form submission

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you want to save the PI Settings?",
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

    </script>




<script>


let rowCount = 1;

// Function to add a new row
$('#addRowBtn').click(function() {
    // let firstDate = $('input[name="pi_date[]"]').first().val();
    let firstDate = $('select[name="pi_date[]"]').first().val() || '';
    let newRow = `
        <tr>
            <td>
            <select name="pi_date[]" class="form-control pi_date">
                <option value="">Select Date (DD)</option>
                <?php
                for ($i = 1; $i <= 31; $i++) {
                    echo "<option value='$i'>$i</option>";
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
                <select name="section_ids[${rowCount}]" class="form-control section_select">
                    <option value="">Select Section</option>
                </select>
            </td>
            <td><img src="../img/cancel.png" width="30px" class="removeRow"></td>
        </tr>`;
    $('#controlTableBody').append(newRow);
    rowCount++;
});

// Remove row
$(document).on('click', '.removeRow', function() {
    $(this).closest('tr').remove();
});

// Division to Section cascading
$(document).on('change', '.division_select', function() {
    let $row = $(this).closest('tr');
    let divisionId = $(this).val();
    let $sectionDropdown = $row.find('.section_select');
    $sectionDropdown.empty().append('<option value="">Select Section</option>');

    if (divisionId) {
        $.ajax({
            url: '../../store/controllers/ajax/ajax_get_pi_section.php?division_id=' + divisionId,
            type: 'GET',
            success: function(response) {
                let sections = JSON.parse(response);
                sections.forEach(section => {
                    $sectionDropdown.append(`<option value="${section.id}">${section.section_name}</option>`);
                });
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
                <th>PI Date (DD)</th>
                <th>Division</th>
                <th>Section</th>
                <th>Created On</th>
                <th>Status</th>
                <th>Edit</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php

$count = 1; 
// Fetch data
$sql = "SELECT pcs.division_id, pcs.section_id,pcs.id, pcs.control_date, d.division_name, s.section_name, pcs.row_created_on, pcs.status
FROM pi_control_settings pcs
JOIN pi_division d ON pcs.division_id = d.id
JOIN pi_section s ON pcs.section_id = s.id
ORDER BY pcs.id DESC";

$result = mysqli_query($conn, $sql);


            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {

                    $statusText = $row['status'] == 1 ? 'Active' : 'Inactive';
                    $statusClass = $row['status'] == 1 ? 'text-success' : 'text-danger';

                    $current_status="<span class='".$statusClass."'>".$statusText."</span>";
                    $row_created_on=dateForm($row['row_created_on']);
                    echo "<tr>
                            <td>{$count}</td>
                            <td>{$row['control_date']}</td>
                            <td>{$row['division_name']}</td>
                            <td>{$row['section_name']}</td>
                            <td>{$row_created_on}</td>
                             <td>{$current_status}</td>


                               <td>
                    <span class='editBtn' 
                        data-id='{$row['id']}' 
                        data-control_date='{$row['control_date']}'
                        data-division_id='{$row['division_id']}'
                        data-section_id='{$row['section_id']}'
                        data-status='{$row['status']}'>
                    <img src='../img/edit.png' width='25px'>
                    </span>
                    </td>
                    <td>
                    <button class='btn btn-sm btn-danger statusBtn' 
                        data-id='{$row['id']}' 
                        data-status='{$row['status']}'>
                        ⚡ Change Status
                    </button>
                </td>


                          </tr>";
                    $count++;
                }
            } else {
                echo "<tr><td colspan='5' class='text-center'>No Control Settings Found</td></tr>";
            }
            ?>
        </tbody>
    </table>



<div class="modal fade" id="editControlModal" tabindex="-1" role="dialog" aria-labelledby="editControlModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Control Settings</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <form id="editControlForm" method="POST" action="../controllers/admin_pi_control_update.php">
        <div class="modal-body">

          <input type="hidden" name="id" id="edit_id">
          <div class="form-group">
            <label>Control Date (DD)</label>
            <select name="control_date" id="edit_control_date" class="form-control" required>
                <?php for ($i = 1; $i <= 31; $i++) {
                    echo "<option value='{$i}'>{$i}</option>";
                } ?>
            </select>
          </div>
          <div class="form-group">
            <label>Division</label>
            <!-- <input type="text" id="edit_division" class="form-control" readonly> -->

<select name="edit_division" id="edit_division" class="form-control" required>
        <option value="">Select Division</option>
        <?php
        $sql = "SELECT id, division_name FROM pi_division";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='{$row['id']}'>{$row['division_name']}</option>";
        }
        ?>
    </select>


          </div>
          <div class="form-group">
            <label>Section</label>

            <select name="edit_section" id="edit_section" class="form-control" required>
        <option value="">Select Section</option>
    </select>


          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="status" id="edit_status" class="form-control">
              <option value="1">Active</option>
              <option value="0">Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="updateBtn"> Update</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal"> Cancel</button>
        </div>

        </form>
      </div>

  </div>
</div>



<script>

$(document).on('click', '.statusBtn', function() {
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
                url: '../controllers/update_pi_setting_status.php',
                type: 'POST',
                data: { id: id, status: currentStatus },
                success: function(response) {
                    Swal.fire({
                        title: 'Success!',
                        text: response,
                        icon: 'success',
                        confirmButtonColor: '#CD5D67'
                    }).then(() => {
                        location.reload(); // Reload after success
                    });
                },
                error: function() {
                    Swal.fire('Error!', 'There was a problem updating the status.', 'error');
                }
            });
        }
    });
});





    $(document).on('click', '.editBtn', function() {
        let id = $(this).data('id');
    let control_date = $(this).data('control_date');
    let division_id = $(this).data('division_id');
    let section_id = $(this).data('section_id');
    let status = $(this).data('status');

    $('#edit_id').val(id);
    $('#edit_control_date').val(control_date);
    $('#edit_division').val(division_id).trigger('change'); // Set division and trigger change
    $('#edit_status').val(status);



      // After setting division, fetch sections dynamically
      $.ajax({
        url: '../../store/controllers/ajax/ajax_get_pi_section.php?division_id=' + division_id,
        type: 'GET',
        success: function(response) {
            let sections = JSON.parse(response);
            $('#edit_section').empty().append('<option value="">Select Section</option>');

            sections.forEach(function(section) {
                let selected = (section.id == section_id) ? 'selected' : '';
                $('#edit_section').append(`<option value="${section.id}" ${selected}>${section.section_name}</option>`);
            });
        }
    });


    $('#editControlModal').modal('show');
});




$(document).on('change', '#edit_division', function () {

    var divisionId = $(this).val();
    $('#edit_section').html('<option value="">Loading...</option>');
 
    if (divisionId) {
        $.ajax({
            url: '../../store/controllers/ajax/ajax_get_pi_section.php?division_id=' + divisionId,
            type: 'GET',
            success: function (response) {
                var sections = JSON.parse(response);
                // $('#edit_section').empty().append('<option value="">Select Section</option>');
                sections.forEach(function (section) {
                    $('#edit_section').append(`<option value="${section.id}">${section.section_name}</option>`);
                });


                $('#edit_division, #edit_section').select2({
        width: '100%',
        allowClear: true
    });


            },
            error: function () {
                $('#edit_section').html('<option value="">Error loading section</option>');
            }
        });
    } else {
        $('#edit_section').html('<option value="">Select Section</option>');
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
<?php
ob_start();
include '../includes/check.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);
// ini_set('display_errors', 1);
// error_reporting(E_ALL);
// mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - User Management</title>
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
            <h1 class="pageHeading h2">User Management</h1>

            <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#addEmployeeModal">
    + Add User
</button>


        </div>

<div class="container-fluid">

<br>
    <table  class="table table-sm" id="finalTable" width="100%">
    <thead>
            <th>#</th>
            <th>User Category</th>
            <th>Code</th>
            <th>Name</th>
            <th>Designation</th>
            <th>Category</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Username</th>
            <th>Password</th>
            <th>Status</th>
            <th>Action</th>
       
    </thead>
    <tbody></tbody>
</table>

  


<!-- Insert Employee Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1" role="dialog" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <!-- <form id="addEmployeeForm"> -->
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add New User</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>

        <form method="POST" id="employeeInsertForm" autocomplete="off">
    <input type="hidden" name="action" value="insert">


        <div class="modal-body">
        <?php

// Get user categories
$userCategories = mysqli_query($conn, "SELECT id, user_category, username_prefix FROM `user_category` WHERE `status` = '1' AND id IN (14,15)");




?>

    <div class="form-group row">
        <label class="col-md-3 col-form-label">User Category</label>
        <div class="col-md-7">
            <select name="user_category_id" id="user_category_id" class="form-control" required>
                <option value="">Select Category</option>
                <?php while ($cat = mysqli_fetch_assoc($userCategories)): ?>
                  <?php if (strtolower($cat['user_category']) !== 'store'): ?>
                    <option value="<?= $cat['id'] ?>" data-prefix="<?= $cat['username_prefix'] ?>">
                        <?= $cat['user_category'] ?>
                    </option>
                      <?php endif; ?>
                <?php endwhile; ?>
            </select>

           


        </div>
    </div>

    <div class="form-group row">
        <label class="col-md-3 col-form-label">  Code</label>
        <div class="col-md-3">
            <input type="text" id="prefix" class="form-control" readonly>
        </div>
        <div class="col-md-4">
            <input type="text" id="employee_code" name="employee_code" class="form-control" required readonly>
            <small class="text-muted">Auto-generated unique code</small>
        </div>
    </div>

    <div class="form-group row">
        <label class="col-md-3 col-form-label">Name</label>
        <div class="col-md-7">
            <input type="text" name="name" class="form-control" required>
        </div>
    </div>

    <div class="form-group row">
        <label class="col-md-3 col-form-label">Designation</label>
        <div class="col-md-7">
            <input type="text" name="designation" class="form-control" required>
        </div>
    </div>

    <div class="form-group row">
        <label class="col-md-3 col-form-label">Category</label>
        <div class="col-md-7">
            <input type="text" name="category" class="form-control" value="Permanent" required>
        </div>
    </div>

    <div class="form-group row">
        <label class="col-md-3 col-form-label">Email</label>
        <div class="col-md-7">
            <input type="email" name="email" class="form-control">
        </div>
    </div>

    <div class="form-group row">
        <label class="col-md-3 col-form-label">Mobile No</label>
        <div class="col-md-7">
            <input type="text" name="mobile_no" class="form-control" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);" pattern="^[6-9][0-9]{9}$">
        </div>
    </div>



        </div>
        <div class="modal-footer">
          <button type="button" id="saveEmployeeBtn" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
        </form>
      </div>
  </div>
</div>


<!-- edit modal  -->




<div class="modal fade" id="editEmployeeModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <form id="editEmployeeForm"  autocomplete="off">
      <input type="hidden" name="id" id="edit_id">
      <input type="hidden" name="action" value="edit">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Update User details</h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="form-group row">
            <label class="col-md-3 col-form-label"> Code</label>
            <div class="col-md-7">
              <input type="text" class="form-control" id="edit_employee_code" name="employee_code" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-md-3 col-form-label">Name</label>
            <div class="col-md-7">
              <input type="text" class="form-control" id="edit_name" name="name" required>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-md-3 col-form-label">Designation</label>
            <div class="col-md-7">
              <input type="text" class="form-control" id="edit_designation" name="designation">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-md-3 col-form-label">Category</label>
            <div class="col-md-7">
              <input type="text" class="form-control" id="edit_category" name="category">
            </div>
          </div>

   

          <div class="form-group row">
            <label class="col-md-3 col-form-label">Mobile</label>
            <div class="col-md-7">
              <input type="text" class="form-control" id="edit_mobile" name="mobile_no" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);" pattern="^[6-9][0-9]{9}$" title="Enter a valid 10-digit mobile number starting with 6, 7, 8, or 9"> 
            </div>
          </div>


<!-- User Category Dropdown -->
<div class="form-group row">
  <label class="col-md-3 col-form-label">User Category</label>
  <div class="col-md-7">
    <select class="form-control" id="edit_user_category_id" name="user_category_id" required>
      <option value="">Select Category</option>
      <?php
      $catRes = mysqli_query($conn, "SELECT id, user_category FROM user_category WHERE status=1 AND id IN (14,15) ORDER BY user_category");
      while ($cat = mysqli_fetch_assoc($catRes)) {
         if (strtolower(trim($cat['user_category'])) !== 'store') {
          echo '<option value="' . $cat['id'] . '">' . $cat['user_category'] . '</option>';
      }
    }
      ?>
    </select>
  </div>
</div>


       <div class="form-group row">
            <label class="col-md-3 col-form-label">Email/Username</label>
            <div class="col-md-7">
              <input type="email" class="form-control" id="edit_email" name="email">
            </div>
          </div>


            <div class="form-group row">
            <label class="col-md-3 col-form-label">Password</label>
            <div class="col-md-7">
              <input type="text" class="form-control" id="password" name="password">
            </div>
          </div>




<div class="form-group row">
  <label class="col-md-3 col-form-label">Status</label>
  <div class="col-md-7">
 <select name="edit_status" id="edit_status" class="form-control">
              <option value="1">Active</option>
              <option value="0">Inactive</option>
            </select>
</div></div>


        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>





  </div> 

<script>

$(document).ready(function () {

    var table = $('#finalTable').DataTable({
    processing: true,
    serverSide: true,
    scrollX: true,
    responsive: false,
    // autoWidth: false,       // 👈 Prevent auto-width override
    pageLength: 10,
    ajax: {
        url: '../controllers/ajax/ajax_all_employee_server_data.php',
        type: 'POST'
    },
    columns: [
         { data: 'sl_no' },
        { data: 'user_category' },
        { data: 'employee_code' },
        { data: 'name' },
        { data: 'designation' },
        { data: 'category' },
        { data: 'email' },
        { data: 'mobile_no' },
        { data: 'username' },
        { data: 'password' },
        { data: 'status' },
        { data: 'action' }
    ]
});

});

$('#store_id').select2({
  selectOnClose: true
});

$('#user_category_id').on('change', function () {
    let prefix = $('#user_category_id option:selected').data('prefix');
    $('#prefix').val(prefix);

    // Suggest unique number from server
    $.ajax({
        url: '../../admin/controllers/ajax/ajax_prefixed_availabel_employee_code.php',
        type: 'POST',
        data: { prefix: prefix },
        success: function (res) {
            $('#employee_code').val(res);
            console.log("Helllo "+res);
        }
    });
});


$(document).on('click', '#saveEmployeeBtn', function (e) {
    e.preventDefault();
// console.log("Serialized:", $('#employeeForm').serialize());
// console.log("Form DOM:", document.getElementById("employeeForm"));
// console.log("Serialized:", $('#employeeInsertForm').serialize());
    $.ajax({
        url: '../controllers/user_management_add.php',
        type: 'POST',
        data: $('#employeeInsertForm').serialize(),
        dataType: 'json',
        success: function (res) {
            console.log("Response:", res);

            if (res.ok) {
                Swal.fire('Success', res.message, 'success');
                $('#addEmployeeModal').modal('hide');
                $('#employeeInsertForm')[0].reset();
                $('#prefix').val('');
                $('#employee_code').val('');
                $('#finalTable').DataTable().ajax.reload(null, false);
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        },
        error: function (xhr) {
            console.error("AJAX Error:", xhr.responseText);
            Swal.fire('Error', 'Something went wrong during insertion.', 'error');
        }
    });
});






// $(document).on('click', '#saveEmployeeBtn', function (e) {
//     e.preventDefault();

//     $.ajax({
//     url: '../controllers/user_management_add.php?action=insert',
//     type: 'POST',
//     data: $('#employeeForm').serialize(),
//     success: function (res) {
//         console.log("RAW RESPONSE:", res);
//     },
//     error: function (xhr) {
//         console.log("ERROR RESPONSE:", xhr.responseText);
//     }
// });



    // alert("hellloo101010");
    // $.ajax({
    //     url: '../controllers/user_management_add.php',
    //     type: 'POST',
    //     data: $('#employeeForm').serialize() + '&action=insert',   // ⬅️ serialize the form manually
    //     dataType: 'json',
    //     success: function (res) {
    //         console.log("Response:", res);

    //         if (res.ok) {
    //             Swal.fire('Success', res.message, 'success');
    //             $('#addEmployeeModal').modal('hide');
    //             $('#employeeForm')[0].reset();
    //             $('#prefix').val('');
    //             $('#employee_code').val('');
    //             $('#finalTable').DataTable().ajax.reload(null, false);
    //         } else {
    //             Swal.fire('Error', res.message, 'error');
    //         }
    //     },
    //     error: function (xhr, status, err) {
    //         console.error("AJAX Error:", err);
    //         Swal.fire('Error', 'Something went wrong during insertion.', 'error');
    //     }
    // });
// });





// $('#employeeForm').on('submit', function (e) {
//   e.preventDefault();
//   alert("hellloo101010");

//     $.ajax({
//         url: '../controllers/user_management_add.php?action=insert',
//         type: 'POST',
//         data: $(this).serialize(),
//         dataType: 'json',  // ⬅️ tell jQuery to expect JSON
//         success: function (res) {
//             console.log("Response:", res);   // now logs the whole object
//               // alert("Response",res);
//             if (res.ok) {
//                 Swal.fire('Success', res.message, 'success');
//                 $('#addEmployeeModal').modal('hide');
//                 $('#employeeForm')[0].reset();
//                 $('#prefix').val('');
//                 $('#employee_code').val('');
//                 $('#finalTable').DataTable().ajax.reload(null, false);
//             } else {
//                 Swal.fire('Error', res.message, 'error');
//             }
//         },
//         error: function (xhr, status, err) {
//             console.error("AJAX Error:", err);
//             Swal.fire('Error', 'Something went wrong during insertion.', 'error');
//         }
//     });
// });







// $('#employeeForm').on('submit', function (e) {
//     e.preventDefault();
    

//     $.ajax({
//     url: '../controllers/user_management_add.php?action=insert',  // ✅ no quotes
//     type: 'POST',
//     data: $(this).serialize(),
//     success: function (response) {
//         console.log("Response: " + response);
//         // if (response.includes("User Added")) {
//         //     $('#addEmployeeModal').modal('hide');
//         //     Swal.fire('Success', response, 'success');
//         //     $('#employeeForm')[0].reset();
//         //     $('#prefix').val('');
//         //     $('#employee_code').val('');
//         //     $('#finalTable').DataTable().ajax.reload(null, false);
//         // } 


//         success: function (response) {
//     console.log("Response: ", response);
//     if (response.trim() === "User Added") {
//         $('#addEmployeeModal').modal('hide');
//         Swal.fire('Success', response, 'success');
//         $('#employeeForm')[0].reset();
//         $('#prefix').val('');
//         $('#employee_code').val('');
//         $('#finalTable').DataTable().ajax.reload(null, false);
//     } else {
//         Swal.fire('Error', response, 'error');
//     }
// }
//     },
//     error: function () {
//         Swal.fire('Error', 'Something went wrong during insertion.', 'error');
//     }
// });

    // $.ajax({
    //     url: '../../admin/controllers/user_management_add.php?action=insert',  // your PHP insert handler
    //     type: 'POST',
    //     data: $(this).serialize(),
    //     success: function (response) {
    //         console.log("Hello "+response);
    //         if (response.includes("User Added")) {
    //           $('#addEmployeeModal').modal('hide');
    //             Swal.fire('Success', response, 'success');
           
    //             $('#employeeForm')[0].reset();
    //             $('#prefix').val('');
    //             $('#employee_code').val('');
    //             $('#finalTable').DataTable().ajax.reload(null, false);
    //         } else {
    //             Swal.fire('Error', response, 'error');
    //         }
    //     },
    //     error: function () {
    //         Swal.fire('Error', 'Something went wrong during insertion.', 'error');
    //     }
    // });
// });












$(document).on('click', '.editBtn', function () {
    const btn = $(this);
    $('#edit_id').val(btn.data('id'));
    $('#edit_employee_code').val(btn.data('employee_code'));
    $('#edit_name').val(btn.data('name'));
    $('#edit_designation').val(btn.data('designation'));
    $('#edit_category').val(btn.data('category'));
    $('#edit_email').val(btn.data('email'));
     $('#password').val(btn.data('password'));
    $('#edit_mobile').val(btn.data('mobile'));
    $('#edit_store_id').val(btn.data('store_id'));
    $('#edit_user_category_id').val(btn.data('user_category_id'));
    $('#edit_status').val(btn.data('status'));
    $('#editEmployeeModal').modal('show');
});



// $('#editEmployeeForm').on('submit', function (e) {
//     e.preventDefault();
//     $.ajax({
//         // url: '../controllers/user_management_add.php', 
//          url: '../controllers/user_management_add.php?action="edit"', 
//         type: 'POST',
//         data: $(this).serialize(),
//         success: function (res) {
//             Swal.fire('Updated', res, 'success');
//             $('#editEmployeeModal').modal('hide');
//             $('#finalTable').DataTable().ajax.reload(null, false);
//         },
//         error: function () {
//             Swal.fire('Error', 'Update failed', 'error');
//         }
//     });
// });



// $('#editEmployeeForm').on('submit', function (e) {
//     e.preventDefault();
//     $.ajax({
//         url: '../controllers/user_management_add.php?action=edit', 
//         type: 'POST',
//         data: $(this).serialize(),
//         success: function (res) {
//             let data;
//             try {
//                 data = JSON.parse(res);
//             } catch (e) {
//                 Swal.fire('Error', 'Invalid response from server', 'error');
//                 return;
//             }

//             if (data.ok) {
//                 Swal.fire({
//                     icon: 'success',
//                     title: 'Updated',
//                     text: data.message
//                 }).then(() => {
//                     if (data.logout) {
//                         // 🚪 Auto redirect to logout
//                         window.location.href = 'logout.php';
//                     } else {
//                         $('#editEmployeeModal').modal('hide');
//                         $('#finalTable').DataTable().ajax.reload(null, false);
//                     }
//                 });
//             } else {
//                 Swal.fire('Error', data.message || 'Update failed', 'error');
//             }
//         },
//         error: function () {
//             Swal.fire('Error', 'Update failed', 'error');
//         }
//     });
// });









$('#editEmployeeForm').on('submit', function (e) {
    e.preventDefault();
    $.ajax({
        url: '../controllers/user_management_add.php',   // no ?action
        type: 'POST',
        data: $(this).serialize(),  // includes action=edit hidden field
        dataType: 'json',           // let jQuery parse JSON for you
        success: function (data) {

           console.log("RAW RESPONSE:", data);
            if (data.ok) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated',
                    text: data.message
                }).then(() => {
                    if (data.logout) {
                        window.location.href = 'logout.php';
                    } else {
                        $('#editEmployeeModal').modal('hide');
                        $('#finalTable').DataTable().ajax.reload(null, false);
                    }
                });
            } else {
                Swal.fire('Error', data.message || 'Update failed', 'error');
            }
        },
        error: function (xhr) {
            console.error("AJAX Error:", xhr.responseText);
            Swal.fire('Error', 'Update failed', 'error');
        }
    });
});

</script>



</body>
</html>

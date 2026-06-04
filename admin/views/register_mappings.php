<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head><title>TrackR - Register Mapping</title>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>
    <?php include '../includes/functions.php'; ?>

    <style>
    .chart-container {
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
</style>
</head>

<body>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="pageHeading h2">Registers User Mapping</h1>
    </div>

<style>
        .register-box {
            padding: 20px;
            border: 5px solid #fff;
            border-radius: 5px;
            /* margin: 10px; */
            text-align: center;
            cursor: pointer;
        }
        .active-register {
            background-color: #f7e4e6;
            color: #dc3545;
        }
        .inactive-register {
            background-color: #e3e3e3;
            color: #b0b0b0;
        }
    </style>
<body>





<div class='container-fluid' style=''>

<!-- Nav tabs -->
<ul class="nav nav-tabs nav-justified">
  <li class="nav-item">
    <a class="nav-link active" data-toggle="tab" href="#home">User Mapping</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#menu1">Existing Mapping Details</a>
  </li>

</ul>

<!-- Tab panes -->
<div class="tab-content">

















  <div class="tab-pane container-fluid active" id="home">
    
<br>






        <!-- <div class="chart-container">
                <h2 class="mt-5">Assign Registers to Users</h2>

             
                <div class="form-group">
                    <label for="userSelect">Select User</label>
                    <select class="form-control" id="userSelect">
                        <option value="">--Select User--</option>
                        <?php
                        // Fetch users from the database
                        $query = "SELECT * FROM users";
                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<option value='{$row['id']}'>{$row['first_name']}</option>";
                        }
                        ?>
                    </select>
                </div>

               
                <div id="registerContainer" class="d-flex flex-wrap">
                  
                </div>

             
                <button id="updateButton" class="btn btn-primary mt-3" style="display:none;">Update</button>
            </div> -->

            <div class="chart-container p-4  border rounded">
    <h4 class="mb-4 text-center">Manage Register Access of Users</h4>

    <!-- User Select Dropdown -->
    <div class="form-group">
        <label for="userSelect" class="font-weight-bold">Select User</label>
        <select class="form-control custom-select" id="userSelect">
            <option value="" selected>-Select-</option>
            <?php
            // Fetch users from the database
            $query = "SELECT * FROM users";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='{$row['id']}'>{$row['first_name']}</option>";
            }
            ?>
        </select>
    </div>



    <!-- Registers Display -->
    <div id="registerContainer" class="d-flex flex-wrap justify-content-start mt-3">
        <!-- Dynamic Register Boxes will be loaded here -->
        <!-- Each register box will have uniform design and spacing -->
    </div>

    <!-- Update Button -->
    <div class="text-center mt-4">
        <button id="updateButton" class="btn btn-secondary btn-block btn-sm" style="display:none;">Update Mappings</button>
    </div>
</div>




  </div>























  <div class="tab-pane container-fluid fade" id="menu1">
  <?php
// Query to fetch all registers with the number of active users
$query = "
    SELECT reg.id AS register_id, reg.register_name, r.status, u.first_name
    FROM registers reg
    LEFT JOIN user_mapped_registers r ON reg.id = r.register_id AND r.status = 1
    LEFT JOIN users u ON r.user_id = u.id
";

$result = mysqli_query($conn, $query);

// Initialize an array to store the register-wise data
$registers = [];

// Group the data by register_id
while ($row = mysqli_fetch_assoc($result)) {
    $register_id = $row['register_id'];
    $user_name = $row['first_name'];
    $register_name = $row['register_name'];

    // If the register_id is not set, initialize it
    if (!isset($registers[$register_id])) {
        $registers[$register_id] = ['register_name' => $register_name, 'active_users' => 0, 'users' => []];
    }

    // If there is a user, increase the active user count and add the user name to the list
    if ($user_name) {
        $registers[$register_id]['active_users']++;
        $registers[$register_id]['users'][] = $user_name;
    }
}

?>

<br>
  <table class="table table-sm">
        <thead>
            <tr>
                <th>Register Name</th>
                <th>Total Active Users</th>
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($registers as $register_id => $data): ?>
            <tr>
                <td><?php echo $data['register_name']; ?></td>
                <td><?php echo $data['active_users']; ?></td>
                <td>
                    <!-- Collapse button -->
                    <button class="btn btn-secondary btn-block" type="button" data-toggle="collapse" data-target="#collapse<?php echo $register_id; ?>" aria-expanded="false" aria-controls="collapse<?php echo $register_id; ?>">
                        View Users
                    </button>

                    <!-- Collapsible content for users -->
                    <div class="collapse mt-2" id="collapse<?php echo $register_id; ?>">
                        <ul class="list-group">
                            <?php if (!empty($data['users'])): ?>
                                <?php foreach ($data['users'] as $user): ?>
                                    <li class="list-group-item"><?php echo $user; ?></li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="list-group-item">No active users assigned</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
  </div>
  
</div>












</div>






























    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function() {
            // When user is selected, load registers
            $('#userSelect').on('change', function() {
                var userId = $(this).val();

                if (userId) {
                    // Fetch registers for the selected user via AJAX
                    $.ajax({
                        url: '../controllers/ajax/ajax_fetch_registers.php',
                        type: 'POST',
                        data: { user_id: userId },
                        success: function(response) {
                            $('#registerContainer').html(response);
                            $('#updateButton').hide();  // Hide the update button initially
                        }
                    });
                } else {
                    $('#registerContainer').empty();  // Clear if no user selected
                    $('#updateButton').hide();
                }
            });

            // Handle register box click
            $(document).on('click', '.register-box', function() {
                $(this).toggleClass('active-register inactive-register');
                $('#updateButton').show();  // Show update button
            });

            // Handle update button click
            $('#updateButton').on('click', function() {
                var updatedRegisters = [];
                var userId = $('#userSelect').val();

                $('.register-box').each(function() {
                    var registerId = $(this).data('id');
                    var status = $(this).hasClass('active-register') ? 'active' : 'inactive';
                    updatedRegisters.push({ register_id: registerId, status: status });
                });

                // Send updated data to the server via AJAX
                $.ajax({
                    url: '../controllers/ajax/ajax_update_registers.php',
                    type: 'POST',
                    data: { user_id: userId, registers: updatedRegisters },
                    success: function(response) {
                        alert('Registers updated successfully!');
                        $('#updateButton').hide();
                    }
                });
            });
        });
    </script>
</body>
</html>



    </main>


    <?php
include '../includes/footer.php';
?>
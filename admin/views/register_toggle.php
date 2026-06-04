<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Register Toggle</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>
    <!-- <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script> -->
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
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type="number"] {
            -moz-appearance: textfield;
        }
        .error {
            border: 2px solid red;
            background-color: #ffe6e6;
        }
    </style>
</head>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Register Toggle</h1>
        </div>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'], $_POST['field'], $_POST['value'])) {
    $id = intval($_POST['id']);
    $field = in_array($_POST['field'], ['status', 'admin_view']) ? $_POST['field'] : '';
    $value = $_POST['value'] == '1' ? 1 : 0;
    
    if ($field) {
        $sql = "UPDATE registers SET $field = $value WHERE id = $id";
        $conn->query($sql);
        echo "success";
    }
    exit;
}

$sql = "SELECT id, register_name, status, admin_view FROM registers WHERE `register_category`='1'";
$result = $conn->query($sql);
?>

    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        input[type="checkbox"] {
            transform: scale(1.2);
        }
    </style>

</head>
<body>
     <table>
        <tr>
            <th>#</th>
            <th>Register Name</th>
            <th>Store View</th>
            <!-- <th>Admin View</th> -->
        </tr>
        <?php
        $c=1;
        while ($row = $result->fetch_assoc()) { ?>
        <tr>
        <td><?php echo $c; ?></td>
            <td><?php echo htmlspecialchars($row['register_name']); ?> Register</td>
            <td>
                <input type="checkbox" class="toggle" data-id="<?php echo $row['id']; ?>" data-field="status" <?php echo $row['status'] ? 'checked' : ''; ?>>
            </td>
            <!-- <td>
                <input type="checkbox" class="toggle" data-id="<?php echo $row['id']; ?>" data-field="admin_view" <?php echo $row['admin_view'] ? 'checked' : ''; ?>>
            </td> -->
        </tr>
        <?php $c++; } ?>
    </table>

    <script>
        $(document).on('change', '.toggle', function() {
            let checkbox = $(this);
            let id = checkbox.data('id');
            let field = checkbox.data('field');
            let value = checkbox.is(':checked') ? 1 : 0;
            
            if (confirm("Do you want to continue?")) {
                $.post('', { id: id, field: field, value: value }, function(response) {
                    if (response.trim() === 'success') {
                        alert('Updated successfully!');
                    }
                });
            } else {
                checkbox.prop('checked', !value); // Revert checkbox state if user cancels
            }
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>

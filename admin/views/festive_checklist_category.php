<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Festive category Toggle</title>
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
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Festive Checklist Category Toggle</h1>
        </div>



        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'], $_POST['field'], $_POST['value'])) {
            $id = intval($_POST['id']);
            $field = in_array($_POST['field'], ['status']) ? $_POST['field'] : '';
            $value = $_POST['value'] == '1' ? 1 : 0;

            if ($field) {
                $updateCategory = "UPDATE registers SET $field = $value WHERE id = $id";
                $conn->query($updateCategory);

                // 2. Update active/inactive date in festive_checklist using JOIN
                $now = date('Y-m-d H:i:s');

                // if ($value == 1) {
                //     // Status = Active → Set active_date
                //     $updateChecklist = "
                // UPDATE registers 
                // SET active_date_time = '$now',inactive_date_time = NULL
                // WHERE id = $id";
                // } else {
                //     // Status = Inactive → Set inactive_date
                //     $updateChecklist = "
                // UPDATE registers 
                // SET active_date_time =NULL,inactive_date_time ='$now'
                // WHERE id = $id";
                // }
        
                $conn->query($updateChecklist);

                echo "success";
            }
            exit;
        }

        // Fetch all categories
        $sql = "SELECT id, register_name, status FROM registers WHERE register_category ='3'";
        $result = $conn->query($sql);
        ?>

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

            th,
            td {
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
            <button class="btn float-right btn-sm mt-1" data-toggle="modal" data-target="#categoryModal"
                style="background-color:#6b161d; color:white;">
                + Festive Category Creation
            </button><br>
            <table class="table-sm">
                <tr>
                    <th>#</th>
                    <th>Category Name</th>
                    <th>Active OR Inactive</th>
                    <th>Edit</th>
                </tr>

                <?php
                $c = 1;
                while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $c; ?></td>

                        <td>
                            <span class="mr-4"><?php echo html_entity_decode($row['register_name']); ?></span>
                        </td>

                        <td>
                            <input type="checkbox" class="toggle" data-id="<?php echo $row['id']; ?>" data-field="status"
                                <?php echo $row['status'] ? 'checked' : ''; ?>>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm editCategoryBtn p-0 border-0 bg-transparent"
                                data-id="<?php echo $row['id']; ?>"
                                data-name="<?php echo html_entity_decode($row['register_name']); ?>">
                                <img src="../img/edit.png" width="20px">
                            </button>
                        </td>

                    </tr>
                    <?php $c++;
                } ?>
            </table>

            <div class="modal fade" id="categoryModal" tabindex="-1" role="dialog" aria-labelledby="categoryModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header ">
                            <h5 class="modal-title" id="categoryModalLabel">Add Festive Checklist Category</h5>
                        </div>
                        <div class="modal-body">

                            <div class="tab-content">
                                <!-- Add Category Tab -->
                                <div id="addCategory" class="container tab-pane active">
                                    <form id="categoryForm" autocomplete="off">
                                        <table class="table table-bordered" id="categoryTable">
                                            <thead>
                                                <tr>
                                                    <th>Category Name</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <input type="hidden" name="category_id" id="category_id">
                                                        <input type="text" name="category_name[]" class="form-control"
                                                            id="category_name_input" placeholder="Enter category name"
                                                            required>
                                                    </td>
                                                    <td><button type="button" class="btn  btn-sm removeRow"><img
                                                                src="../img/cancel.png" width=25px;></button></td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        <div class="form-group row">
                                            <div class="col-md-9">
                                                <button type="submit" class="btn btn-sm btn-block"
                                                    style="background-color:#dc3545; color:white;"
                                                    id="submit_category">Submit
                                                    Categories</button>
                                            </div>

                                            <div class="col-md-3">
                                                <button type="button" class="btn btn-sm btn-block" id="addRow"
                                                    style="background-color:#6c757d; color:white;">Add Row</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>
                        <!-- Modal footer -->
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        </div>






                    </div>
                </div>
            </div>



            <!-- Edit Modal -->
            <div class="modal fade" id="editCategoryModal" tabindex="-1" role="dialog"
                aria-labelledby="editCategoryModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <form action="../controllers/festive_checklist_category_edit.php" method="POST"
                        id="editCategoryForm" autocomplete="off">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editCategoryModalLabel">Edit Festive Checklist Category</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="category_id" id="edit_category_id">
                                <label>Category Name</label>
                                <input type="text" class="form-control" name="category_name" id="edit_category_name"
                                    required>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-sm"
                                    style="background-color:#dc3545; color:white;">Update Category</button>
                                <button type="button" class="btn btn-secondary btn-sm"
                                    data-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                $(document).on('change', '.toggle', function () {
                    let checkbox = $(this);
                    let id = checkbox.data('id');
                    let field = checkbox.data('field');
                    let value = checkbox.is(':checked') ? 1 : 0;

                    if (confirm("Are you sure?")) {
                        $.post('', { id: id, field: field, value: value }, function (response) {
                            if (response.trim() === 'success') {
                                alert('Updated successfully!');
                            }
                        });
                    } else {
                        checkbox.prop('checked', !value);
                    }
                });


                $(document).ready(function () {
                    $('#addRow').click(function () {
                        $('#categoryTable tbody').append(`
                        <tr>
                         <td><input type="text" name="category_name[]" class="form-control" required></td>
                        <td><button type="button" class="btn  btn-sm removeRow"><img src="../img/cancel.png" width=25px;></button></td>
                        </tr>`);
                    });

                    // Remove row
                    $(document).on('click', '.removeRow', function () {
                        $(this).closest('tr').remove();
                    });

                    // Submit form via AJAX
                    $('#categoryForm').submit(function (e) {
                        e.preventDefault();
                        $.ajax({
                            url: '../controllers/festive_category_insert.php',
                            method: 'POST',
                            data: $(this).serialize(),
                            success: function (response) {
                                // alert(response);
                                $('#categoryForm')[0].reset();
                                $('#categoryTable tbody').html(`
                                <tr>
                                 <td><input type="text" name="category_name[]" class="form-control" required></td>
                                 <td><button type="button" class="btn  btn-sm removeRow"><img src="../img/cancel.png" width=25px;></button></a></button></td>
                                </tr>`);
                                // loadCategories(); // Refresh list
                                // Either reload the page entirely:
    location.reload();
                            }
                        });
                    });
                });
            </script>

            <script>
                $(document).ready(function () {
                    $('.editCategoryBtn').on('click', function () {
                        const id = $(this).data('id');
                        const name = $(this).data('name');

                        console.log("Edit clicked:", id, name);

                        $('#edit_category_id').val(id);
                        $('#edit_category_name').val(name);
                        $('#editCategoryModal').modal('show');
                    });
                });
                $(document).on('click', '.editCategoryBtn', function () {
                    const id = $(this).data('id');
                    const name = $(this).data('name');
                    $('#edit_category_id').val(id);
                    $('#edit_category_name').val(name);
                    $('#editCategoryModal').modal('show');
                });



                $(document).on('click', '#submit_category', function (e) {
                    const confirmed = confirm("Are you sure you want to submit the form");
                    if (!confirmed) {
                        e.preventDefault(); // cancel navigation
                    }
                });
            </script>
        </body>
    </main>



</html>
<?php
mysqli_close($conn);
?>
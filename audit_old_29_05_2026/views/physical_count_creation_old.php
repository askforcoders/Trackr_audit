<?php
include '../includes/check.php';
include '../includes/functions.php';

// $store_id = $_GET['store_id'] ?? 507;
// $res = mysqli_query($conn, "SELECT store_name FROM stores WHERE id='$store_id'");
// $store_name = ($row = mysqli_fetch_assoc($res)) ? $row['store_name'] : '';


//////////////////////////////////////////////////////
// GET STATUS ID
//////////////////////////////////////////////////////
$audit_category_status_id = $_GET['audit_category_status_id'];
$audit_master_id = $_GET['audit_master_id'];

//////////////////////////////////////////////////////
// CATEGORY STATUS
//////////////////////////////////////////////////////
$categoryStatus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT
        acs.*,
        ac.category_name
    FROM audit_category_status acs
    LEFT JOIN audit_categories ac ON ac.id = acs.category_id
    WHERE acs.id = '$audit_category_status_id'
"));

//////////////////////////////////////////////////////
// AUDIT MASTER
//////////////////////////////////////////////////////
$audit_master = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT
        am.*,
        s.store_name,
        s.region,
        s.zone,
        s.id AS store_id
    FROM audit_master am
    LEFT JOIN stores s ON s.id = am.store_id
    WHERE am.id = '" . $categoryStatus['audit_id'] . "'
"));

//////////////////////////////////////////////////////
// CHECK / CREATE AUDIT SURVEY (DRAFT OR NEW)
//////////////////////////////////////////////////////
$surveyQuery = mysqli_query($conn, "
    SELECT *
    FROM audit_scorecard
    WHERE audit_master_id = '" . $audit_master_id . "'
    AND dept_id = '" . $categoryStatus['category_id'] . "'
    AND audit_category_status_id = '" . $audit_category_status_id . "'
");

if (mysqli_num_rows($surveyQuery) > 0) {
    // Existing draft found - load it
    $survey = mysqli_fetch_assoc($surveyQuery);
    $audit_survey_id = $survey['id'];
    $existing_status = $survey['status'];
} else {
    // Create new survey record for new audit
    mysqli_query($conn, "
        INSERT INTO audit_scorecard
        (
            audit_date,
            auditor_id,
            store_id,
            dept_id,
            audit_id,
            team_member_name,
            row_created_on,
            status,
            audit_master_id,
            audit_category_status_id
        )
        VALUES
        (
            '" . $audit_master['audit_date'] . "',
            '" . $audit_master['auditor_id'] . "',
            '" . $audit_master['store_id'] . "',
            '" . $categoryStatus['category_id'] . "',
            '" . $categoryStatus['audit_id'] . "',
            '',
            NOW(),
            3,
            '" . $audit_master_id . "',
            '" . $audit_category_status_id . "'
        )
    ");
    $audit_survey_id = mysqli_insert_id($conn);
}

//////////////////////////////////////////////////////
// GET ALL DEPARTMENTS WITH QUESTIONS
//////////////////////////////////////////////////////
$sqlDept = "
    SELECT DISTINCT qa.dept_id, dp.name 
    FROM questions_audit qa
    JOIN departments dp ON dp.id = qa.dept_id
    WHERE qa.status = 1 AND dp.status = 1
    ORDER BY dp.name
";
$resDept = mysqli_query($conn, $sqlDept);

//////////////////////////////////////////////////////
// GET SAVED ANSWERS FOR THIS SURVEY
//////////////////////////////////////////////////////
$answerArray = [];
$answerQuery = mysqli_query($conn, "
    SELECT *
    FROM audit_scorecard_details
    WHERE audit_scorecard_id = '$audit_survey_id'
");
while ($ans = mysqli_fetch_assoc($answerQuery)) {
    $answerArray[$ans['question_id']] = $ans;
}




// Add this instead:
$totalQ = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as cnt
    FROM questions_audit
    WHERE dept_id = '" . $categoryStatus['category_id'] . "'
    AND status = 1
"))['cnt'];

?>
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Physical Count</title>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>
    <style>
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }
    </style>

</head>

<body>

    <!-- <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;"> -->
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4" style="margin-bottom:100px;">
        <div class="d-flex justify-content-between flex-nowrap align-items-center  pt-2 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2 mb-0 ml-0">
                Physical Count
            </h1>

        </div>


        <div>
            <form id="physicalForm">

                <input type="hidden" name="audit_master_id" value="<?php echo $audit_master_id; ?>">
                <input type="hidden" name="audit_category_status_id" value="<?php echo $audit_category_status_id; ?>">

                <div class="row">
                    <div class="col-md-6">
                        <label>Audit Date</label>
                        <div class="input-group date" id="auditDatePicker" data-target-input="nearest">
                            <input type="text" class="form-control datetimepicker-input" data-target="#auditDatePicker"
                                name="audit_date" id="audit_date" required />
                            <div class="input-group-append" data-target="#auditDatePicker" data-toggle="datetimepicker">
                                <div class="input-group-text">
                                    <i class="fa fa-calendar"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label>Store</label>
                        <select name="store_id" id="store_id" class="form-control" required>
                            <option value="<?php echo $audit_master['store_id']; ?>">
                                <?php echo $audit_master['store_name'] ?>
                            </option>
                        </select>
                    </div>
                </div>

                <hr>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th>Division</th>
                                <th>Section</th>
                                <th>Book Qty</th>
                                <th>Physical Qty</th>
                                <th>Variance Qty</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $c = 1;
                            $settings = mysqli_query($conn, "
                                    SELECT *
                                    FROM audit_settings
                                    WHERE status='1' AND category='Physical_count'
                                    ORDER BY category_3 ASC,id ASC
                                    ");
                            while ($setting = mysqli_fetch_assoc($settings)) {
                                ?>
                                <tr>
                                    <td>
                                        <?= $c; ?>
                                    </td>
                                    <td>
                                        <input type="text" name="division[]" class="form-control"
                                            value="<?= $setting['category_1']; ?>" readonly>
                                    </td>

                                    <td>
                                        <input type="text" name="section_name[]" class="form-control"
                                            value="<?= $setting['category_2']; ?>" readonly>
                                    </td>

                                    <td>
                                        <input type="number" name="book_qty[]" class="form-control book_qty" required>
                                    </td>

                                    <td>
                                        <input type="number" name="physical_qty[]" class="form-control physical_qty"
                                            required>
                                    </td>

                                    <td>
                                        <input type="number" name="variance_qty[]" class="form-control variance_qty"
                                            readonly>
                                    </td>
                                </tr>

                                <?php

                                $c++;

                            }

                            ?>
                        </tbody>
                    </table>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    Save
                </button>
            </form>
        </div>


        <script>
            $(document).ready(function () {
                $('#auditDatePicker').datetimepicker({
                    format: 'YYYY-MM-DD'
                });
                $('#auditDatePicker').datetimepicker('date', moment());
                $('#store_id').select2({
                    width: '100%'
                });

            });


            $(document).on('keyup change', '.book_qty,.physical_qty', function () {
                let row = $(this).closest('tr');
                let bookQty = parseInt(row.find('.book_qty').val()) || 0;
                let physicalQty = parseInt(row.find('.physical_qty').val()) || 0;
                let varianceQty = physicalQty - bookQty;
                row.find('.variance_qty').val(varianceQty);
            });

            /*=========================================================
            SAVE DATA
            =========================================================*/
            $('#physicalForm').submit(function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to submit this form?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#91171f',
                    cancelButtonColor: '#9FA6B2',
                    confirmButtonText: 'Yes, Submit',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let formData = new FormData(this);
                        formData.append('action', 'save_data');
                        $.ajax({
                            url: '../controllers/physical_count_add_edit.php',
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function (response) {
                                if (response == 1) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Success',
                                        text: 'Saved Successfully',
                                        confirmButtonColor: '#91171f',
                                        confirmButtonText: 'OK'
                                    }).then(() => {
                                        window.location.href = 'physical_Count.php';
                                    });

                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Something Went Wrong',
                                        confirmButtonText: 'OK'
                                    });
                                }
                            }
                        });
                    }
                });
            });
        </script>

</body>

</html>
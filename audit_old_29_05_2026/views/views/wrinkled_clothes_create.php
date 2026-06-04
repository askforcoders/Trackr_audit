<?php
include '../includes/check.php';
include '../includes/functions.php';

$store_id = $_GET['store_id'] ?? 507;

$res = mysqli_query($conn, "
SELECT store_name
FROM stores
WHERE id='$store_id'
");

$store_name = '';

if (mysqli_num_rows($res) > 0) {

    $row = mysqli_fetch_assoc($res);

    $store_name = $row['store_name'];

}
?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <title>
        Wrinkled Clothes Audit
    </title>

    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>



    </style>

</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4" style="margin-bottom:100px;">

        <form id="auditForm">

            <div class="row">
                <div class="col-md-6">
                    <label>Audit Date</label>
                    <div class="input-group date" id="auditDatePicker" data-target-input="nearest">
                        <input type="text" class="form-control datetimepicker-input" data-target="#auditDatePicker"
                            name="audit_date" id="audit_date" required>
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
                        <option value="<?php echo $store_id; ?>"><?php echo $store_name; ?>
                        </option>
                    </select>
                </div>
            </div>

            <hr>

            <div class="table-responsive">

                <table class="table table-bordered">

                    <tr>

                        <th>
                            Division
                        </th>

                        <th>
                            Section
                        </th>

                        <th>
                            Department
                        </th>

                        <th width="12%">
                            Sample Checked
                        </th>

                        <th width="12%">
                            Gaps noted in sample
                        </th>

                    </tr>

                    <?php

                    $c = 1;

                    $query = mysqli_query($conn, "
    SELECT *
    FROM audit_settings
    WHERE category='wrinkled_clothes'
    AND status='1'
    ORDER BY sequence_no ASC,id ASC
    ");

                    while ($row = mysqli_fetch_assoc($query)) {

                        ?>

                        <tr>
                            <td>

                                <input type="text" name="division[]" class="form-control" value="<?= $row['category_1']; ?>"
                                    readonly>

                            </td>

                            <!-- SECTION -->

                            <td>

                                <input type="text" name="section[]" class="form-control" value="<?= $row['category_2']; ?>"
                                    readonly>

                            </td>

                            <!-- DEPARTMENT -->

                            <td>

                                <input type="text" name="department[]" class="form-control"
                                    value="<?= $row['category_3']; ?>" readonly>

                            </td>

                            <!-- SAMPLE -->

                            <td>

                                <input type="number" name="sample_checked[]" class="form-control sample_checked text-center"
                                    value="<?= $row['category_4']; ?>" readonly>

                            </td>

                            <!-- GAP -->

                            <td>

                                <input type="number" name="gaps_noted[]" class="form-control gaps_noted text-center"
                                    value="0" min="0" required>

                            </td>

                        </tr>

                        <?php
                        $c++;
                    }
                    ?>

                    <!-- TOTAL -->

                    <tr>

                        <td colspan="3" class="text-center">
                            <b>
                                Total
                            </b>
                        </td>

                        <td>
                            <input type="text" id="total_sample" class="form-control text-center" readonly>
                        </td>

                        <td>
                            <input type="text" id="total_gap" class="form-control text-center" readonly>

                        </td>

                    </tr>

                    <!-- NET VARIANCE -->

                    <tr>

                        <td colspan="4" class="blackBox">

                            % Net Variance

                        </td>

                        <td>

                            <input type="text" id="net_variance" class="form-control text-center" readonly>

                        </td>

                    </tr>

                    <!-- COMPLIANCE -->

                    <tr>
                        <td colspan="4" class="blackBox">
                            % Compliance
                        </td>

                        <td>
                            <input type="text" id="compliance" class="form-control text-center" readonly>
                        </td>
                    </tr>

                    <!-- IRONING -->

                    <tr>
                        <td colspan="4">
                            1. Scores obtain for complying to ironing of wrinkled articles
                        </td>

                        <td>
                            <input type="number" name="ironing_score" id="ironing_score"
                                class="form-control text-center" value="0" min="0" max="3">
                        </td>
                    </tr>

                    <!-- STEAMER -->

                    <tr>
                        <td colspan="4">
                            2. Whether Steamer is in working condition (Yes or No)
                        </td>

                        <td>
                            <select name="steamer_working" id="steamer_working" class="form-control">
                                <option value="Yes">
                                    Yes
                                </option>
                                <option value="No">
                                    No
                                </option>
                            </select>
                        </td>
                    </tr>

                    <!-- FINAL SCORE -->

                    <tr>
                        <td colspan="4" class="blackBox">
                            Score Obtain (out of 4 Marks)
                        </td>
                        <td>
                            <input type="text" id="final_score" class="form-control text-center" readonly>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- BUTTONS -->

            <div class="row">
                <div class="col-md-9"></div>
                <div class="col-md-2">
                    <button type="button" id="draftBtn" class="btn btn-secondary btn-block">
                        Save Draft
                    </button>
                </div>

                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary btn-block">
                        Submit
                    </button>
                </div>
            </div>
        </form>
    </main>

    <script>

        $(document).ready(function () {

            $('#auditDatePicker').datetimepicker({

                format: 'YYYY-MM-DD'

            });

            $('#auditDatePicker').datetimepicker('date', moment());

            $('#store_id').select2({

                width: '100%'

            });

            calculateSummary();

        });

        /* ============================================
        CALCULATION
        ============================================ */

        $(document).on(
            'keyup change',
            '.gaps_noted,#ironing_score,#steamer_working',
            function () {

                calculateSummary();

            });

        function calculateSummary() {

            let totalSample = 0;
            let totalGap = 0;

            $('.sample_checked').each(function () {

                totalSample += parseFloat($(this).val()) || 0;

            });

            $('.gaps_noted').each(function () {

                totalGap += parseFloat($(this).val()) || 0;

            });

            $('#total_sample').val(totalSample);

            $('#total_gap').val(totalGap);

            let variance = 0;
            let compliance = 0;

            if (totalSample > 0) {

                variance = (totalGap / totalSample) * 100;

                compliance = 100 - variance;

            }

            $('#net_variance').val(
                variance.toFixed(1) + '%'
            );

            $('#compliance').val(
                compliance.toFixed(1) + '%'
            );

            let ironingScore =
                parseFloat($('#ironing_score').val()) || 0;

            let steamerScore = 0;

            if ($('#steamer_working').val() == 'Yes') {

                steamerScore = 1;

            }

            let finalScore =
                ironingScore + steamerScore;

            $('#final_score').val(finalScore);

        }

        /* ============================================
        SAVE FUNCTION
        ============================================ */

        function saveAudit(status) {

            let formData = new FormData(
                document.getElementById('auditForm')
            );

            formData.append('action', 'save_data');

            formData.append('audit_status', status);

            formData.append(
                'total_sample',
                $('#total_sample').val()
            );

            formData.append(
                'total_gap',
                $('#total_gap').val()
            );

            formData.append(
                'net_variance',
                $('#net_variance').val()
            );

            formData.append(
                'compliance',
                $('#compliance').val()
            );

            formData.append(
                'final_score',
                $('#final_score').val()
            );

            $.ajax({

                url: '../controllers/wrinkled_clothes_controller.php',

                type: 'POST',

                data: formData,

                processData: false,

                contentType: false,

                success: function (response) {

                    if (response == 1) {

                        Swal.fire({

                            icon: 'success',

                            title: 'Success',

                            text: 'Saved Successfully'

                        }).then(() => {

                            window.location.href = 'wrinkled_clothes.php';

                        });

                    } else {

                        Swal.fire({

                            icon: 'error',

                            title: 'Error',

                            text: response

                        });

                    }

                }

            });

        }

        /* ============================================
        DRAFT
        ============================================ */

        $('#draftBtn').click(function () {

            saveAudit('Draft');

        });

        /* ============================================
        SUBMIT
        ============================================ */

        $('#auditForm').submit(function (e) {

            e.preventDefault();

            saveAudit('Submitted');

        });

    </script>

</body>

</html>
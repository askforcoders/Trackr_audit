<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';
include '../includes/header.php';

$today = date('Y-m-d');

//////////////////////////////////////////////////////
// GET PARAMETERS
//////////////////////////////////////////////////////
$audit_category_status_id = $_GET['audit_category_status_id'] ?? 0;
$audit_master_id = $_GET['audit_master_id'] ?? 0;


//////////////////////////////////////////////////////
// FUNCTION TO FORMAT DECIMAL
//////////////////////////////////////////////////////
function format_decimal($value)
{
    if ($value == floor($value)) {
        return (int) $value;
    }
    return number_format($value, 2, '.', '');
}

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
    WHERE am.id = '" . $audit_master_id . "'
"));

$store_id = $audit_master['store_id'];



//////////////////////////////////////////////////////
// CHECK / CREATE FASCIA COUNT SURVEY (DRAFT OR NEW)
//////////////////////////////////////////////////////
$surveyQuery = mysqli_query($conn, "
    SELECT *
    FROM fascia_count
    WHERE audit_master_id = '" . $audit_master_id . "'
    AND audit_category_status_id = '" . $audit_category_status_id . "'
");

if (mysqli_num_rows($surveyQuery) > 0) {
    $survey = mysqli_fetch_assoc($surveyQuery);
    $fascia_count_id = $survey['id'];
    $existing_status = $survey['status'];
} else {
    mysqli_query($conn, "
        INSERT INTO fascia_count
        (audit_date, store_id, auditor_id, row_created_on, status, audit_master_id, audit_category_status_id)
        VALUES
        ('" . $today . "', '" . $store_id . "', '" . $employee_code . "', NOW(), 3, '" . $audit_master_id . "', '" . $audit_category_status_id . "')
    ");
    $fascia_count_id = mysqli_insert_id($conn);
}

//////////////////////////////////////////////////////
// GET SAVED DATA
//////////////////////////////////////////////////////
$savedDataArray = [];
$detailsQuery = mysqli_query($conn, "
    SELECT *
    FROM fascia_count_details
    WHERE fascia_count_id = '$fascia_count_id'
");
while ($detail = mysqli_fetch_assoc($detailsQuery)) {
    $savedDataArray[$detail['division_group'] . '_' . $detail['division_name']] = $detail;
}

//////////////////////////////////////////////////////
// GET TOTAL SETTINGS COUNT
//////////////////////////////////////////////////////
$totalQ = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as cnt
    FROM audit_settings
    WHERE status='1' AND category='fascia_count'
"))['cnt'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Fascia Count</title>
    <?php include '../includes/navbar.php'; ?>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f7f7f7;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Header */
        .top-header {
            position: fixed;
            top: 0;
            right: 0;
            left: auto;
            z-index: 1000;
            width: calc(100% - 250px);
            background: #fff;
            border-bottom: 1px solid #ddd;
            padding: 10px 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .page-wrapper {
            padding-top: 70px;
            padding-bottom: 80px;
            padding-left: 15px;
            padding-right: 15px;
        }

        main {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }

        .module-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #f2dede;
            color: #7f0d1d;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page-title {
            font-size: 16px;
            font-weight: 700;
            color: #111;
        }

        .sub-details {
            color: #666;
        }

        /* Progress */
        .progress-section {
            min-width: 150px;
        }

        .progress {
            height: 5px;
            border-radius: 20px;
            background: #ead9dd;
        }

        .progress-bar {
            background: #7f0d1d;
        }

        /* Buttons */
        .btn-draft,
        .btn-submit {
            padding: 8px 18px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            border: none;
        }

        .btn-draft {
            background: #fff;
            border: 1px solid #ddd;
            color: #333;
        }

        .btn-submit {
            background: #7f0d1d;
            color: #fff;
        }

        .btn-submit:hover {
            background: #680915;
        }

        /* Fixed Bottom Bar */
        .fixed-bottom-bar {
            position: fixed;
            bottom: 0;
            right: 0;
            z-index: 999;
            width: calc(100% - 250px);
            background: #fff;
            border-top: 1px solid #ddd;
            padding: 10px 20px;
        }

        .fixed-bottom-inner {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* Date Row */
        .date-row {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 12px 15px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .date-label {
            font-weight: 600;
            color: #555;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .date-input-wrapper {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .date-input-wrapper input {
            border: 1px solid #ddd;
            padding: 8px 12px;
            border-radius: 8px;
            width: 130px;
        }

        .date-input-wrapper .input-group-text {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 8px 12px;
            cursor: pointer;
        }

        /* Summary Bar */
        .summary-bar {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 10px 15px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .summary-item {
            display: flex;
            align-items: baseline;
            gap: 5px;
            background: #f8f9fa;
            padding: 5px 12px;
            border-radius: 20px;
        }

        .summary-label {
            color: #666;
        }

        .summary-value {
            font-size: 16px;
            font-weight: 700;
            color: #7f0d1d;
        }

        /* Table */
        .table-container {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #ddd;
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .data-table th {
            background: #f8f9fa;
            padding: 10px 8px;
            text-align: left;
            font-weight: 600;
            border-bottom: 1px solid #ddd;
            white-space: nowrap;
        }

        .data-table td {
            padding: 8px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .data-table input {
            width: 100%;
            padding: 6px 8px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .data-table input:focus {
            outline: none;
            border-color: #7f0d1d;
        }

        .data-table input[readonly] {
            background: #f5f5f5;
        }

        .saved-badge {
            background: #d4edda;
            color: #155724;
            padding: 3px 8px;
            border-radius: 12px;
            font-weight: 600;
            white-space: nowrap;
            font-size: 11px;
        }

        .serial-col {
            width: 45px;
            text-align: center;
            font-weight: 600;
            color: #7f0d1d;
        }

        .variance-positive {
            color: #28a745;
            font-weight: bold;
        }

        .variance-negative {
            color: #dc3545;
            font-weight: bold;
        }

        /* Mobile Responsive */
        @media (max-width: 992px) {

            .top-header,
            .fixed-bottom-bar {
                width: 100%;
                left: 0;
            }
        }

        @media (max-width: 768px) {
            .page-wrapper {
                padding-top: 80px;
                padding-left: 10px;
                padding-right: 10px;
            }

            .date-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .summary-bar {
                gap: 8px;
            }

            .summary-item {
                padding: 3px 10px;
            }

            .summary-value {
                font-size: 14px;
            }

            .btn-draft,
            .btn-submit {
                padding: 6px 14px;
                font-size: 12px;
            }
        }

        @media (max-width: 480px) {
            .fixed-bottom-inner {
                width: 100%;
                gap: 8px;
            }

            .btn-draft,
            .btn-submit {
                flex: 1;
                text-align: center;
            }

            .summary-item {
                flex: 1;
                justify-content: center;
            }
        }

        .text-center {
            text-align: center;
        }

        .formula-hint {
            background: #e7f3ff;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 11px;
            color: #004085;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0">
        <div class="container-fluid page-wrapper">


            <div class="top-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center header-left">
                    <div class="module-icon mr-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <div class="page-title">
                            <?= htmlspecialchars($categoryStatus['category_name']); ?>
                        </div>
                        <div class="sub-details">
                            <i class="fas fa-store-alt"></i>
                            <?php echo htmlspecialchars($audit_master['store_name']); ?>
                            <span class="ml-3">
                                <i class="far fa-calendar-alt"></i>
                                <?php echo date('m/d/Y', strtotime($audit_master['audit_date'])); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="progress-section">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="progress-count">Progress</small>
                        <!-- <small class="progress-count">0/<?php echo $totalQ; ?></small> -->
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width: 0%"></div>
                    </div>
                </div>
            </div>


            <form id="fasciaForm" action="../controllers/fascia_count_add_edit.php" method="post">
                <input type="hidden" name="mode" id="mode" value="">
                <input type="hidden" name="fascia_count_id" value="<?php echo $fascia_count_id; ?>">
                <input type="hidden" name="auditor_id" value="<?php echo $employee_code; ?>">
                <input type="hidden" name="store_id" value="<?php echo $store_id; ?>">
                <input type="hidden" name="audit_master_id" value="<?php echo $audit_master_id; ?>">
                <input type="hidden" name="audit_category_status_id" value="<?php echo $audit_category_status_id; ?>">

                <!-- DATE ROW -->
                <div class="date-row">
                    <div class="date-label">
                        <i class="fa fa-calendar"></i> Audit Date:
                    </div>
                    <div class="date-input-wrapper">
                        <div class="input-group date" id="audit_date_picker" data-target-input="nearest">
                            <input type="text" class="datetimepicker-input" data-target="#audit_date_picker"
                                id="audit_date" name="audit_date" required
                                value="<?php echo date('d-m-Y', strtotime($survey['audit_date'] ?? $today)); ?>" />
                            <div class="input-group-append" data-target="#audit_date_picker"
                                data-toggle="datetimepicker">
                                <div class="input-group-text">
                                    <i class="fa fa-calendar"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SUMMARY BAR -->
                <div class="summary-bar">
                    <div class="summary-item">
                        <span class="summary-label">Total Items:</span>
                        <span class="summary-value" id="totalItems">0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Total Plan:</span>
                        <span class="summary-value" id="totalPlan">0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Total Actual:</span>
                        <span class="summary-value" id="totalActual">0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Total Marks:</span>
                        <span class="summary-value" id="totalMarks">0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Score:</span>
                        <span class="summary-value" id="totalScore">0%</span>
                    </div>
                </div>

                <!-- TABLE -->
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="serial-col">#</th>
                                <th>Division Group</th>
                                <th>Division</th>
                                <th>Plan Fascia</th>
                                <th>Actual Fascia</th>
                                <th>Variance %</th>
                                <th>Max Marks</th>
                                <th>Marks Obtained</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $c = 1;
                            $settings = mysqli_query($conn, "
                        SELECT *
                        FROM audit_settings
                        WHERE status='1' AND category='fascia_count'
                        ORDER BY sequence_no ASC, id ASC
                    ");
                            while ($setting = mysqli_fetch_assoc($settings)):
                                $division_group = $setting['category_1'];
                                $division = $setting['category_2'];
                                $key = $division_group . '_' . $division;
                                $savedData = $savedDataArray[$key] ?? [];
                                $hasData = (!empty($savedData['plan_fascia']) && $savedData['plan_fascia'] > 0) || (!empty($savedData['actual_fascia']) && $savedData['actual_fascia'] > 0);

                                $plan_val = $savedData['plan_fascia'] ?? '';
                                $actual_val = $savedData['actual_fascia'] ?? '';
                                $variance_val = $savedData['variance_percent'] ?? 0;
                                $max_marks_val = $savedData['max_marks'] ?? 10;
                                $marks_val = $savedData['obtained_marks'] ?? 0;

                                $variance_class = ($variance_val >= 0) ? 'variance-positive' : 'variance-negative';
                                $variance_symbol = ($variance_val >= 0) ? '+' : '';
                                ?>
                                <tr class="data-row">
                                    <td class="serial-col"><?php echo $c++; ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($division_group); ?>
                                        <input type="hidden" name="division_group[]"
                                            value="<?php echo htmlspecialchars($division_group); ?>">
                                        <input type="hidden" name="setting_id[]" value="<?php echo $setting['id']; ?>">
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($division); ?>
                                        <input type="hidden" name="division[]"
                                            value="<?php echo htmlspecialchars($division); ?>">
                                    </td>
                                    <td>
                                        <input type="number" name="plan_fascia[]" class="plan_fascia" step="any"
                                            value="<?php echo $plan_val; ?>"
                                            oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                    </td>
                                    <td>
                                        <input type="number" name="actual_fascia[]" class="actual_fascia" step="any"
                                            value="<?php echo $actual_val; ?>"
                                            oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                    </td>
                                    <td>
                                        <input type="text" name="variance_percent[]" class="variance_percent" readonly
                                            value="<?php echo $variance_val ? format_decimal($variance_val) : ''; ?>"
                                            style="background:#f5f5f5">
                                    </td>
                                    <td>
                                        <input type="number" name="max_marks[]" class="max_marks" step="any"
                                            value="<?php echo $max_marks_val; ?>"
                                            oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                    </td>
                                    <td>
                                        <input type="text" name="marks[]" class="marks" readonly
                                            value="<?php echo $marks_val ? format_decimal($marks_val) : ''; ?>"
                                            style="background:#f5f5f5">
                                    </td>
                                    <td class="text-center">
                                        <?php if ($hasData): ?>
                                            <span class="saved-badge"><i class="fa fa-check"></i> Saved</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Formula Hint -->
                <div class="formula-hint">
                    <i class="fas fa-info-circle"></i>
                    <strong>Formula:</strong> Variance % = ((Actual - Plan)/Plan) × 100 |
                    Marks = If Actual ≥ Plan then Max Marks else (Actual/Plan) × Max Marks
                </div>
            </form>

            <!-- FIXED BOTTOM ACTION BAR -->
            <div class="fixed-bottom-bar">
                <div class="fixed-bottom-inner">
                    <button type="button" class="btn-draft" onclick="saveDraft()">
                        <i class="far fa-save"></i> Save Draft
                    </button>
                    <button type="button" class="btn-submit" onclick="submitCategory()">
                        <i class="far fa-paper-plane"></i> Final Submit
                    </button>
                </div>
            </div>
        </div>
    </main>

    <script>
        $(function () {
            // Initialize datetimepicker
            $('#audit_date_picker').datetimepicker({
                format: 'DD-MM-YYYY',
                maxDate: new Date()
            });

            calculateTotals();
            updateProgress();

            $(document).on('keyup change', '.plan_fascia, .actual_fascia, .max_marks', function () {
                let row = $(this).closest('tr');
                let plan = parseFloat(row.find('.plan_fascia').val()) || 0;
                let actual = parseFloat(row.find('.actual_fascia').val()) || 0;
                let maxMarks = parseFloat(row.find('.max_marks').val()) || 0;
                let variance = 0;
                let marks = 0;

                if (plan > 0) {
                    variance = ((actual - plan) / plan) * 100;

                    if (actual >= plan) {
                        marks = maxMarks;
                    } else {
                        marks = (actual / plan) * maxMarks;
                    }
                } else if (actual > 0 && plan == 0) {
                    variance = 100;
                    marks = maxMarks;
                }

                row.find('.variance_percent').val(formatNumber(variance));
                row.find('.marks').val(formatNumber(marks));

                calculateTotals();
                updateProgress();
            });
        });

        function formatNumber(value) {
            if (value % 1 === 0) {
                return value;
            }
            return value.toFixed(2);
        }

        function calculateTotals() {
            let totalPlan = 0;
            let totalActual = 0;
            let totalMaxMarks = 0;
            let totalObtainedMarks = 0;
            let totalRows = $('.data-row').length;

            $('.plan_fascia').each(function () {
                totalPlan += parseFloat($(this).val()) || 0;
            });

            $('.actual_fascia').each(function () {
                totalActual += parseFloat($(this).val()) || 0;
            });

            $('.max_marks').each(function () {
                totalMaxMarks += parseFloat($(this).val()) || 0;
            });

            $('.marks').each(function () {
                totalObtainedMarks += parseFloat($(this).val()) || 0;
            });

            let score = totalMaxMarks > 0 ? (totalObtainedMarks / totalMaxMarks) * 100 : 0;

            $('#totalItems').text(totalRows);
            $('#totalPlan').text(formatNumber(totalPlan));
            $('#totalActual').text(formatNumber(totalActual));
            $('#totalMarks').text(formatNumber(totalObtainedMarks) + '/' + formatNumber(totalMaxMarks));
            $('#totalScore').text(formatNumber(score) + '%');
        }

        function updateProgress() {
            var total = $('.data-row').length;
            var answered = 0;

            $('.data-row').each(function () {
                var actualFascia = $(this).find('.actual_fascia').val();
                if (actualFascia && actualFascia != 0 && actualFascia != '0' && actualFascia != '') {
                    answered++;
                }
            });

            var percent = total ? Math.round((answered / total) * 100) : 0;
            $('.progress-bar').css('width', percent + '%');
            $('.progress-count').text(answered + '/' + total);
        }

        function saveDraft() {
            $('#mode').val('save_draft');
            $('#fasciaForm')[0].submit();
        }

        function submitCategory() {
            var isValid = true;
            $('.data-row').each(function () {
                var actualFascia = $(this).find('.actual_fascia').val();
                if (!actualFascia || actualFascia == 0 || actualFascia == '0' || actualFascia == '') {
                    isValid = false;
                    $(this).css('background', '#fee2e2');
                } else {
                    $(this).css('background', '');
                }
            });

            if (!isValid) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplete Data',
                    text: 'Please fill all Actual Fascia fields before submitting.',
                    confirmButtonColor: '#7f0d1d'
                });
                return;
            }

            Swal.fire({
                title: 'Submit Fascia Count?',
                text: "Once submitted, you cannot edit this category.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#7f0d1d',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Submit',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#mode').val('submit_category');
                    $('#fasciaForm')[0].submit();
                }
            });
        }
    </script>

</body>

</html>
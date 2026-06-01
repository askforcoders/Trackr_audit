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
// FUNCTION TO CALCULATE OBTAINED MARKS BASED ON MAX MARKS VALUE ONLY
//////////////////////////////////////////////////////
function calculate_obtained_marks($max_marks)
{
    if ($max_marks >= 90 && $max_marks <= 110) {
        return 2;
    } elseif (($max_marks >= 70 && $max_marks < 90) || ($max_marks > 110 && $max_marks <= 130)) {
        return 1;
    } else {
        return 0;
    }
}

//////////////////////////////////////////////////////
// CATEGORY STATUS - Get category info
//////////////////////////////////////////////////////
$categoryStatus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT
        acs.*,
        ac.category_name,
        ac.id AS category_id,
        ac.total_questions,
        ac.description
    FROM audit_category_status acs
    LEFT JOIN audit_categories ac ON ac.id = acs.category_id
    WHERE acs.id = '$audit_category_status_id'
"));

//////////////////////////////////////////////////////
// AUDIT MASTER - Get audit and store info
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

$fascia_count_id = 0;
$existing_status = 0;

// Try to find existing record by audit_master_id and audit_category_status_id
$surveyQuery = mysqli_query($conn, "
    SELECT *
    FROM fascia_count
    WHERE audit_master_id = '" . (int) $audit_master_id . "'
    AND audit_category_status_id = '" . (int) $audit_category_status_id . "'
");

if (mysqli_num_rows($surveyQuery) > 0) {
    // EXISTING RECORD FOUND - UPDATE IT
    $survey = mysqli_fetch_assoc($surveyQuery);
    $fascia_count_id = $survey['id'];
    $existing_status = $survey['status'];

    // Update the existing record
    $updateQuery = "
        UPDATE fascia_count
        SET audit_date = '" . $today . "',
            auditor_id = '" . $employee_code . "',
            row_created_on = NOW()
        WHERE id = '" . $fascia_count_id . "'
    ";
    mysqli_query($conn, $updateQuery);

} else {
    // NO RECORD FOUND - Check by store and month as fallback
    $currentMonth = date('F');
    $currentYearMonth = date('Y-m');

    $existingRecordQuery = mysqli_query($conn, "
    SELECT *
    FROM fascia_count
    WHERE store_id= '" . $store_id . "'
    AND month = '" . $currentMonth . "'      
    ORDER BY id DESC
    LIMIT 1
");

    if (mysqli_num_rows($existingRecordQuery) > 0) {
        // Update existing record found by store and month
        $existingRecord = mysqli_fetch_assoc($existingRecordQuery);
        $fascia_count_id = $existingRecord['id'];

        $updateQuery = "
            UPDATE fascia_count
            SET audit_date = '" . $today . "',
                auditor_id = '" . $employee_code . "',
                row_created_on = NOW(),
                audit_master_id = '" . (int) $audit_master_id . "',
                audit_category_status_id = '" . (int) $audit_category_status_id . "'
            WHERE id = '" . $fascia_count_id . "'
        ";
        mysqli_query($conn, $updateQuery);

    }
    //  else {

    //     die("<div class='alert alert-danger'>Error: No existing fascia count record found.Please create an audit first.</div>");
    // }
}

// Verify we have a valid fascia_count_id
// if ($fascia_count_id == 0) {
//     die("<div class='alert alert-danger'>Error: Could not find fascia count record to update.</div>");
// }

//////////////////////////////////////////////////////
// GET SAVED DATA (From fascia_count_details for any overrides)
//////////////////////////////////////////////////////
$savedDataArray = [];
$detailsQuery = mysqli_query($conn, "
    SELECT *
    FROM fascia_count_details
    WHERE fascia_count_id = '" . (int) $fascia_count_id . "'
");
while ($detail = mysqli_fetch_assoc($detailsQuery)) {
    $savedDataArray[$detail['division_group'] . '_' . $detail['division_name']] = $detail;
}

//////////////////////////////////////////////////////
// GET AUDIT SETTINGS - Get all settings for this category
//////////////////////////////////////////////////////
// Remove status filter to get all records
$settingsQuery = mysqli_query($conn, "
    SELECT *
    FROM fascia_count_details
    WHERE fascia_count_id = '" . (int) $fascia_count_id . "'
    ORDER BY id ASC
");

$totalSettings = mysqli_num_rows($settingsQuery);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Fascia Count - <?php echo htmlspecialchars($categoryStatus['category_name']); ?></title>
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
            font-size: 13px;
        }

        .description-text {
            font-size: 12px;
            color: #888;
            margin-top: 4px;
        }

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

        .btn-draft,
        .btn-submit {
            padding: 8px 18px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-draft {
            background: #fff;
            border: 1px solid #ddd;
            color: #333;
        }

        .btn-draft:hover {
            background: #f8f9fa;
            border-color: #7f0d1d;
        }

        .btn-submit {
            background: #7f0d1d;
            color: #fff;
        }

        .btn-submit:hover {
            background: #680915;
            transform: translateY(-1px);
        }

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
            font-size: 13px;
        }

        .summary-value {
            font-size: 16px;
            font-weight: 700;
            color: #7f0d1d;
        }

        .table-container {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #ddd;
            overflow-x: auto;
            margin-bottom: 20px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        .data-table th {
            background: #f8f9fa;
            padding: 12px 8px;
            text-align: left;
            font-weight: 600;
            border-bottom: 1px solid #ddd;
            white-space: nowrap;
            font-size: 13px;
        }

        .data-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .data-table input {
            width: 100%;
            padding: 6px 8px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 13px;
        }

        .data-table input:focus {
            outline: none;
            border-color: #7f0d1d;
        }

        .data-table input[readonly] {
            background: #f5f5f5;
            cursor: not-allowed;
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

        .required-field {
            border-left: 3px solid #7f0d1d !important;
        }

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

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: center;
        }

        .loading-spinner {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .error-border {
            border-color: #dc3545 !important;
            background-color: #fff8f8 !important;
        }

        .marks-2 {
            background: #d4edda !important;
            color: #155724;
            font-weight: bold;
        }

        .marks-1 {
            background: #fff3cd !important;
            color: #856404;
            font-weight: bold;
        }

        .marks-0 {
            background: #f8d7da !important;
            color: #721c24;
            font-weight: bold;
        }

        .variance-positive {
            color: #28a745;
            font-weight: bold;
        }

        .variance-negative {
            color: #dc3545;
            font-weight: bold;
        }

          input[type="number"] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner">
            <i class="fas fa-spinner fa-spin fa-2x"></i>
            <p>Saving...</p>
        </div>
    </div>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0">
        <div class="container-fluid page-wrapper">

            <div class="top-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center header-left">
                    <div class="module-icon mr-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <div class="page-title">
                            <?php echo htmlspecialchars($categoryStatus['category_name']); ?>
                        </div>
                        <div class="sub-details">
                            <i class="fas fa-store-alt"></i>
                            <?php echo htmlspecialchars($audit_master['store_name']); ?>
                            <span class="ml-3">
                                <i class="far fa-calendar-alt"></i>
                                <?php echo date('m/d/Y', strtotime($audit_master['audit_date'])); ?>
                            </span>
                        </div>
                        <?php if (!empty($categoryStatus['description'])): ?>
                            <div class="description-text">
                                <i class="fas fa-info-circle"></i>
                                <?php echo htmlspecialchars($categoryStatus['description']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="progress-section">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="progress-count">Progress: 0/<?php echo $totalSettings; ?></small>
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
                        <span class="summary-label">Total Max Marks:</span>
                        <span class="summary-value" id="totalMaxMarks">0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Total Obtained:</span>
                        <span class="summary-value" id="totalObtained">0</span>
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
                                <th>Max Marks <span style="color:#7f0d1d;">*</span></th>
                                <th>Obtained Marks</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $c = 1;
                            // Remove status filter to get all records
                            $settings = mysqli_query($conn, "
                                SELECT *
                                FROM fascia_count_details
                                WHERE fascia_count_id = '" . (int) $fascia_count_id . "'
                                ORDER BY id ASC
                            ");

                            if (mysqli_num_rows($settings) > 0):
                                while ($setting = mysqli_fetch_assoc($settings)):
                                    $division_group = $setting['division_group'];
                                    $division = $setting['division_name'];
                                    $plan_fascia_from_db = $setting['plan_fascia'] ?? 0;
                                    $actual_fascia_from_db = $setting['actual_fascia'] ?? '';

                                    $key = $division_group . '_' . $division;
                                    $savedData = $savedDataArray[$key] ?? [];

                                    // Load saved values if they exist
                                    $actual_val = !empty($savedData['actual_fascia']) ? $savedData['actual_fascia'] : $actual_fascia_from_db;
                                    $max_marks_val = $savedData['max_marks'] ?? '';
                                    $obtained_val = $savedData['obtained_marks'] ?? '';
                                    $variance_val = $savedData['variance_percent'] ?? 0;

                                    // Calculate variance if plan > 0 and actual has value
                                    if ($plan_fascia_from_db > 0 && $actual_val != '' && $actual_val !== null) {
                                        $variance_val = (($actual_val - $plan_fascia_from_db) / $plan_fascia_from_db) * 100;
                                    }

                                    // Calculate obtained marks if max_marks has value
                                    if (!empty($max_marks_val) && $max_marks_val != '') {
                                        $obtained_val = calculate_obtained_marks($max_marks_val);
                                    }

                                    $hasData = !empty($actual_val) && $actual_val > 0 && !empty($max_marks_val) && $max_marks_val > 0;

                                    // Add CSS class based on obtained marks value
                                    $marks_class = '';
                                    if ($obtained_val == 2)
                                        $marks_class = 'marks-2';
                                    elseif ($obtained_val == 1)
                                        $marks_class = 'marks-1';
                                    elseif ($obtained_val == 0 && $obtained_val !== '')
                                        $marks_class = 'marks-0';

                                    // Variance color class
                                    $variance_class = '';
                                    if ($variance_val > 0)
                                        $variance_class = 'variance-positive';
                                    elseif ($variance_val < 0)
                                        $variance_class = 'variance-negative';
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
                                                value="<?php echo $plan_fascia_from_db > 0 ? $plan_fascia_from_db : 0; ?>"
                                                readonly style="background:#e9ecef; font-weight:500;">
                                        </td>
                                        <td>
                                            <input type="number" name="actual_fascia[]" class="actual_fascia required-field"
                                                step="any" value="<?php echo $actual_val; ?>" placeholder="Enter actual count">
                                        </td>
                                        <td>
                                            <input type="text" name="variance_percent[]"
                                                class="variance_percent <?php echo $variance_class; ?>" readonly
                                                value="<?php echo ($variance_val != 0) ? format_decimal($variance_val) : ''; ?>"
                                                style="background:#f5f5f5; font-weight:500;">
                                        </td>
                                        <td>
                                            <input type="number" name="max_marks[]" class="max_marks" step="any"
                                                value="<?php echo $max_marks_val; ?>" placeholder="Enter max marks" min="0">
                                        </td>
                                        <td>
                                            <input type="text" name="marks[]" class="marks <?php echo $marks_class; ?>" readonly
                                                value="<?php echo ($obtained_val !== '' && $obtained_val !== null) ? $obtained_val : ''; ?>">
                                        </td>
                                        <td class="text-center">
                                            <?php if ($hasData): ?>
                                                <span class="saved-badge"><i class="fas fa-check-circle"></i> Completed</span>
                                            <?php elseif (!empty($actual_val) && $actual_val > 0 && empty($max_marks_val)): ?>
                                                <span class="saved-badge" style="background:#ffeaa7; color:#856404;"><i
                                                        class="fas fa-exclamation-triangle"></i> Max Marks missing</span>
                                            <?php elseif (empty($actual_val)): ?>
                                                <span class="saved-badge" style="background:#ffeaa7; color:#856404;"><i
                                                        class="fas fa-edit"></i> Pending</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile;
                            else: ?>
                                <tr>
                                    <td colspan="9" class="text-center" style="padding: 40px;">
                                        <i class="fas fa-info-circle fa-2x" style="color: #7f0d1d;"></i>
                                        <p>No settings found for this category.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Formula Hint -->
                <!-- <div class="formula-hint">
                    <i class="fas fa-info-circle"></i>
                    <strong>How it works:</strong><br>
                    • <strong>Variance %</strong> = ((Actual - Plan) / Plan) × 100 (auto-calculated, for information
                    only)<br>
                    • <strong>Obtained Marks</strong> = Based ONLY on Max Marks value (NOT on variance):<br>
                    &nbsp;&nbsp;&nbsp;- Max Marks 90-110 → <strong>2 marks</strong><br>
                    &nbsp;&nbsp;&nbsp;- Max Marks 70-90 OR 110-130 → <strong>1 mark</strong><br>
                    &nbsp;&nbsp;&nbsp;- Max Marks below 70 OR above 130 → <strong>0 marks</strong><br>
                    <small><i class="fas fa-asterisk" style="color: #7f0d1d;"></i> <strong>Required:</strong> Both
                        Actual Fascia AND Max Marks must be filled for final submission.</small>
                </div> -->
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
            if ($.fn.datetimepicker) {
                $('#audit_date_picker').datetimepicker({
                    format: 'DD-MM-YYYY',
                    maxDate: new Date()
                });
            }

            calculateTotals();
            updateProgress();

            // When Actual Fascia changes, calculate Variance only (no effect on marks)
            $(document).on('keyup change', '.actual_fascia', function () {
                let row = $(this).closest('tr');
                let plan = parseFloat(row.find('.plan_fascia').val()) || 0;
                let actual = parseFloat($(this).val()) || 0;
                let variance = 0;

                if (plan > 0) {
                    variance = ((actual - plan) / plan) * 100;
                }

                let varianceField = row.find('.variance_percent');
                varianceField.val(formatNumber(variance));

                // Update color class for variance
                varianceField.removeClass('variance-positive variance-negative');
                if (variance > 0) varianceField.addClass('variance-positive');
                else if (variance < 0) varianceField.addClass('variance-negative');

                // Update status badge
                let maxMarks = parseFloat(row.find('.max_marks').val()) || 0;
                if (actual > 0 && maxMarks > 0) {
                    row.find('.saved-badge').html('<i class="fas fa-check-circle"></i> Completed').removeClass().addClass('saved-badge').css({ 'background': '#d4edda', 'color': '#155724' });
                } else if (actual > 0 && maxMarks == 0) {
                    row.find('.saved-badge').html('<i class="fas fa-exclamation-triangle"></i> Max Marks missing').removeClass().addClass('saved-badge').css({ 'background': '#ffeaa7', 'color': '#856404' });
                } else {
                    row.find('.saved-badge').html('<i class="fas fa-edit"></i> Pending').removeClass().addClass('saved-badge').css({ 'background': '#ffeaa7', 'color': '#856404' });
                }

                calculateTotals();
                updateProgress();
            });

            // When Max Marks changes, calculate Obtained Marks based on Max Marks value only
            $(document).on('keyup change', '.max_marks', function () {
                let row = $(this).closest('tr');
                let maxMarks = parseFloat($(this).val()) || 0;
                let obtainedMarks = 0;

                // Calculate obtained marks based ONLY on Max Marks value
                if (maxMarks >= 90 && maxMarks <= 110) {
                    obtainedMarks = 2;
                } else if ((maxMarks >= 70 && maxMarks < 90) || (maxMarks > 110 && maxMarks <= 130)) {
                    obtainedMarks = 1;
                } else {
                    obtainedMarks = 0;
                }

                // Update the obtained marks field
                let marksField = row.find('.marks');
                marksField.val(obtainedMarks);

                // Update color class
                marksField.removeClass('marks-2 marks-1 marks-0');
                if (obtainedMarks === 2) marksField.addClass('marks-2');
                else if (obtainedMarks === 1) marksField.addClass('marks-1');
                else marksField.addClass('marks-0');

                // Update status badge
                let actualFascia = row.find('.actual_fascia').val();
                if (actualFascia && actualFascia != 0 && actualFascia != '0' && actualFascia != '' && maxMarks > 0) {
                    row.find('.saved-badge').html('<i class="fas fa-check-circle"></i> Completed').removeClass().addClass('saved-badge').css({ 'background': '#d4edda', 'color': '#155724' });
                } else if (actualFascia && actualFascia != 0 && actualFascia != '0' && actualFascia != '' && maxMarks == 0) {
                    row.find('.saved-badge').html('<i class="fas fa-exclamation-triangle"></i> Max Marks missing').removeClass().addClass('saved-badge').css({ 'background': '#ffeaa7', 'color': '#856404' });
                } else {
                    row.find('.saved-badge').html('<i class="fas fa-edit"></i> Pending').removeClass().addClass('saved-badge').css({ 'background': '#ffeaa7', 'color': '#856404' });
                }

                calculateTotals();
                updateProgress();
            });
        });

        function formatNumber(value) {
            if (isNaN(value)) return '';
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
                let val = parseFloat($(this).val());
                if (!isNaN(val)) totalPlan += val;
            });

            $('.actual_fascia').each(function () {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) totalActual += val;
            });

            $('.max_marks').each(function () {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) totalMaxMarks += val;
            });

            $('.marks').each(function () {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) totalObtainedMarks += val;
            });

            let score = totalMaxMarks > 0 ? (totalObtainedMarks / totalMaxMarks) * 100 : 0;

            $('#totalItems').text(totalRows);
            $('#totalPlan').text(formatNumber(totalPlan));
            $('#totalActual').text(formatNumber(totalActual));
            $('#totalMaxMarks').text(formatNumber(totalMaxMarks));
            $('#totalObtained').text(formatNumber(totalObtainedMarks));
            $('#totalScore').text(formatNumber(score) + '%');
        }

        function updateProgress() {
            var total = $('.data-row').length;
            var answered = 0;

            $('.data-row').each(function () {
                var actualFascia = $(this).find('.actual_fascia').val();
                var maxMarks = $(this).find('.max_marks').val();
                if (actualFascia && actualFascia != 0 && actualFascia != '0' && actualFascia != '' &&
                    maxMarks && maxMarks > 0) {
                    answered++;
                }
            });

            var percent = total ? Math.round((answered / total) * 100) : 0;
            $('.progress-bar').css('width', percent + '%');
            $('.progress-count').text('Progress: ' + answered + '/' + total);
        }

        function saveDraft() {
            $('#loadingOverlay').show();
            $('#mode').val('save_draft');
            $('#fasciaForm')[0].submit();
        }

        function submitCategory() {
            var isValid = true;
            var errorMessages = [];

            $('.data-row').each(function (index) {
                var actualFascia = $(this).find('.actual_fascia').val();
                var maxMarks = $(this).find('.max_marks').val();
                var rowNum = index + 1;
                if (!actualFascia || actualFascia == 0 || actualFascia == '0' || actualFascia == '') {
                    isValid = false;
                    $(this).find('.actual_fascia').addClass('error-border');
                    errorMessages.push('Row ' + rowNum + ': Actual Fascia missing');
                } else {
                    $(this).find('.actual_fascia').removeClass('error-border');
                }
                if (!maxMarks || maxMarks == 0 || maxMarks == '0') {
                    isValid = false;
                    $(this).find('.max_marks').addClass('error-border');
                    errorMessages.push('Row ' + rowNum + ': Max Marks missing');
                } else {
                    $(this).find('.max_marks').removeClass('error-border');
                }
            });

            if (!isValid) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplete Data',
                    html: 'Please fill all required fields before submitting.<br><br><strong>Issues:</strong><br>' + errorMessages.join('<br>'),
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
                    $('#loadingOverlay').show();
                    $('#mode').val('submit_category');
                    $('#fasciaForm')[0].submit();
                }
            });
        }
    </script>

</body>

</html>
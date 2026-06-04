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
// CHECK / CREATE POWER FACTOR SURVEY (DRAFT OR NEW)
//////////////////////////////////////////////////////
$surveyQuery = mysqli_query($conn, "
    SELECT *
    FROM power_factor_ratio
    WHERE audit_master_id = '" . $audit_master_id . "'
    AND audit_category_status_id = '" . $audit_category_status_id . "'
");

if (mysqli_num_rows($surveyQuery) > 0) {
    $survey = mysqli_fetch_assoc($surveyQuery);
    $power_factor_id = $survey['id'];
    $existing_status = $survey['status'];
} else {
    // Generate unique power code
    $power_code = 'PF-' . date('Ymd') . '-' . rand(1000, 9999);
    mysqli_query($conn, "
        INSERT INTO power_factor_ratio
        (power_code, audit_date, store_id, auditor_id, row_created_on, status, audit_master_id, audit_category_status_id)
        VALUES
        ('$power_code', '" . $today . "', '" . $store_id . "', '" . $employee_code . "', NOW(), 3, '" . $audit_master_id . "', '" . $audit_category_status_id . "')
    ");
    $power_factor_id = mysqli_insert_id($conn);
}

//////////////////////////////////////////////////////
// GET SAVED DATA
//////////////////////////////////////////////////////
$savedDataArray = [];
$detailsQuery = mysqli_query($conn, "
    SELECT *
    FROM power_factor_ratio_details
    WHERE power_factor_id = '$power_factor_id'
");
while ($detail = mysqli_fetch_assoc($detailsQuery)) {
    $savedDataArray[$detail['description']] = $detail;
}

//////////////////////////////////////////////////////
// GET TOTAL SETTINGS COUNT
//////////////////////////////////////////////////////
$totalQ = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as cnt
    FROM audit_settings
    WHERE status='1' AND category='power_factor_ratio'
"))['cnt'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Power Factor Ratio</title>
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
            justify-content: flex-start;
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
            min-width: 600px;
        }

        .data-table th {
            background: #f8f9fa;
            padding: 12px 8px;
            text-align: left;
            font-weight: 600;
            border-bottom: 1px solid #ddd;
            white-space: nowrap;
        }

        .data-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .data-table input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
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

        .result-box {
            background: #e7f3ff;
            border: 1px solid #b8daff;
            border-radius: 8px;
            padding: 10px 15px;
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .result-label {
            font-weight: 600;
            color: #004085;
        }

        .result-value {
            font-size: 18px;
            font-weight: 700;
            color: #7f0d1d;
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
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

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

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0">
        <div class="container-fluid page-wrapper">

            <div class="top-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center header-left">
                    <div class="module-icon mr-3">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <div>
                        <div class="page-title">
                            <?= htmlspecialchars($categoryStatus['category_name'] ?? 'Power Factor Ratio'); ?>
                        </div>
                        <div class="sub-details">
                            <i class="fas fa-store-alt"></i>
                            <?php echo htmlspecialchars($audit_master['store_name'] ?? ''); ?>
                            <span class="ml-3">
                                <i class="far fa-calendar-alt"></i>
                                <?php echo date('m/d/Y', strtotime($audit_master['audit_date'] ?? $today)); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="progress-section">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="progress-count">Progress</small>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width: 0%"></div>
                    </div>
                </div>
            </div>

            <form id="powerFactorForm" action="../controllers/power_factor_ratio_controller.php" method="post">
                <input type="hidden" name="mode" id="mode" value="">
                <input type="hidden" name="power_factor_id" value="<?php echo $power_factor_id; ?>">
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
                        <span class="summary-label">Total Parameters:</span>
                        <span class="summary-value" id="totalParams">0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Completed:</span>
                        <span class="summary-value" id="completedParams">0</span>
                    </div>
                </div>

                <!-- TABLE -->
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="serial-col">#</th>
                                <th>Description</th>
                                <th>Unit of Measurement</th>
                                <th>Value</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $c = 1;
                            $settings = mysqli_query($conn, "
                                SELECT *
                                FROM audit_settings
                                WHERE status = '1' AND category = 'power_factor_ratio'
                                ORDER BY sequence_no ASC, id ASC
                            ");
                            while ($setting = mysqli_fetch_assoc($settings)):
                                $description = $setting['category_1'];
                                $unit = $setting['category_2'];
                                $savedData = $savedDataArray[$description] ?? [];
                                $hasData = isset($savedData['value']) && $savedData['value'] != '';
                                
                                $value_val = $savedData['value'] ?? '';
                                
                                // Set readonly for calculated fields
                                $readonly = '';
                                $is_calculated = false;
                                if (
                                    $description == 'Power Factor ratio (A/B)' ||
                                    $description == 'Energy Lost (B-A)' ||
                                    $description == 'PF Loss - Amount (in Rs.)'
                                ) {
                                    $readonly = 'readonly';
                                    $is_calculated = true;
                                }
                                ?>
                                <tr class="data-row">
                                    <td class="serial-col"><?php echo $c++; ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($description); ?>
                                        <input type="hidden" name="description[]" value="<?php echo htmlspecialchars($description); ?>">
                                        <input type="hidden" name="setting_id[]" value="<?php echo $setting['id']; ?>">
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($unit); ?>
                                        <input type="hidden" name="unit_measurement[]" value="<?php echo htmlspecialchars($unit); ?>">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" name="value[]" 
                                            class="form-control value-field" 
                                            data-description="<?php echo htmlspecialchars($description); ?>"
                                            value="<?php echo $value_val; ?>"
                                            <?php echo $readonly; ?>>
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

                <!-- Results Section -->
                <div class="result-box">
                    <span class="result-label">
                        <i class="fas fa-chart-line"></i> Estimated Annual Loss (in Rs.):
                    </span>
                    <span class="result-value" id="annual_loss">0.00</span>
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

            calculateValues();
            updateProgress();

            // Calculate values on input change
            $(document).on('keyup change', '.value-field', function () {
                calculateValues();
                updateProgress();
            });
        });

        function getValue(description) {
            let value = 0;
            $('.value-field').each(function () {
                if ($(this).data('description') == description) {
                    value = parseFloat($(this).val()) || 0;
                }
            });
            return value;
        }

        function setValue(description, value) {
            $('.value-field').each(function () {
                if ($(this).data('description') == description) {
                    $(this).val(value.toFixed(2));
                }
            });
        }

        function calculateValues() {
            // Get input values
            let capacitor_kvar = getValue('Capacitor Kvar');
            let capacitor_running_hours = getValue('Capacitor Running Hours');
            let per_unit_rate = getValue('Per Unit Rate (in Rs.)');
            let target_pf = getValue('Target PF');
            let recorded_pf = getValue('Recorded PF');
            
            // Calculate B (Kvarh)
            let b_value = capacitor_kvar * capacitor_running_hours;
            setValue('B (Kvarh)', b_value);
            
            // Calculate A (Energy Loss)
            let a_value = b_value * (1 - (recorded_pf / target_pf));
            setValue('A (Kwh)', a_value);
            
            // Calculate Power Factor ratio (A/B)
            let pf_ratio = 0;
            if (b_value > 0) {
                pf_ratio = (a_value / b_value) * 100;
            }
            setValue('Power Factor ratio (A/B)', pf_ratio);
            
            // Calculate Energy Lost (B-A)
            let energy_lost = b_value - a_value;
            setValue('Energy Lost (B-A)', energy_lost);
            
            // Calculate PF Loss Amount
            let pf_loss_amount = energy_lost * per_unit_rate;
            setValue('PF Loss - Amount (in Rs.)', pf_loss_amount);
            
            // Calculate Annual Loss (for display)
            let annual_loss = pf_loss_amount * 12;
            $('#annual_loss').text(formatNumber(annual_loss));
        }

        function formatNumber(value) {
            if (value % 1 === 0) {
                return value.toFixed(0);
            }
            return value.toFixed(2);
        }

        function calculateTotals() {
            let totalRows = $('.data-row').length;
            let completed = 0;
            
            $('.value-field').each(function () {
                let val = $(this).val();
                if (val && val != '' && val != 0) {
                    completed++;
                }
            });
            
            $('#totalParams').text(totalRows);
            $('#completedParams').text(completed);
        }

        function updateProgress() {
            var total = $('.data-row').length;
            var answered = 0;

            $('.data-row').each(function () {
                var valueField = $(this).find('.value-field');
                var val = valueField.val();
                // Skip calculated fields for progress
                if (valueField.prop('readonly')) {
                    return;
                }
                if (val && val != '' && val != 0) {
                    answered++;
                }
            });

            var percent = total ? Math.round((answered / total) * 100) : 0;
            $('.progress-bar').css('width', percent + '%');
            $('.progress-count').text(answered + '/' + total);
            calculateTotals();
        }

        function saveDraft() {
            $('#mode').val('save_draft');
            $('#powerFactorForm')[0].submit();
        }

        function submitCategory() {
            var isValid = true;
            var missingFields = [];
            
            $('.data-row').each(function () {
                var valueField = $(this).find('.value-field');
                // Skip calculated fields for validation
                if (valueField.prop('readonly')) {
                    return;
                }
                var description = $(this).find('td:first').text().trim();
                var val = valueField.val();
                if (!val || val == '' || val == 0) {
                    isValid = false;
                    missingFields.push(description);
                    $(this).css('background', '#fee2e2');
                } else {
                    $(this).css('background', '');
                }
            });

            if (!isValid) {
                let message = 'Please fill all required fields before submitting:\n';
                missingFields.forEach(field => {
                    message += '• ' + field + '\n';
                });
                
                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplete Data',
                    html: message.replace(/\n/g, '<br>'),
                    confirmButtonColor: '#7f0d1d'
                });
                return;
            }

            Swal.fire({
                title: 'Submit Power Factor Ratio?',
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
                    $('#powerFactorForm')[0].submit();
                }
            });
        }
    </script>

</body>

</html>
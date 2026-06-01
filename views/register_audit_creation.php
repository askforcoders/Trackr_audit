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
// CHECK / CREATE REGISTER AUDIT SURVEY (DRAFT OR NEW)
//////////////////////////////////////////////////////
$surveyQuery = mysqli_query($conn, "
    SELECT *
    FROM register_audit
    WHERE audit_master_id = '" . $audit_master_id . "'
    AND audit_category_status_id = '" . $audit_category_status_id . "'
");

if (mysqli_num_rows($surveyQuery) > 0) {
    $survey = mysqli_fetch_assoc($surveyQuery);
    $register_audit_id = $survey['id'];
    $existing_status = $survey['status'];
} else {
    mysqli_query($conn, "
        INSERT INTO register_audit
        (audit_date, store_id, auditor_id, row_created_on, status, audit_master_id, audit_category_status_id)
        VALUES
        ('" . $today . "', '" . $store_id . "', '" . $employee_code . "', NOW(), 3, '" . $audit_master_id . "', '" . $audit_category_status_id . "')
    ");
    $register_audit_id = mysqli_insert_id($conn);
}

//////////////////////////////////////////////////////
// GET SAVED DATA
//////////////////////////////////////////////////////
$savedDataArray = [];
$detailsQuery = mysqli_query($conn, "
    SELECT *
    FROM register_audit_details
    WHERE register_audit_id = '$register_audit_id'
");
while ($detail = mysqli_fetch_assoc($detailsQuery)) {
    $savedDataArray[$detail['register_report']] = $detail;
}

//////////////////////////////////////////////////////
// GET TOTAL SETTINGS COUNT
//////////////////////////////////////////////////////
$totalQ = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as cnt
    FROM audit_settings
    WHERE status='1' AND category='audit_register'
"))['cnt'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Register Audit</title>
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
            min-width: 1000px;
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

        .data-table select {
            width: 100%;
            padding: 6px 8px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: #fff;
        }

        .data-table select:focus {
            outline: none;
            border-color: #7f0d1d;
        }

        .data-table textarea {
            width: 100%;
            padding: 6px 8px;
            border: 1px solid #ddd;
            border-radius: 6px;
            resize: vertical;
            font-family: inherit;
        }

        .data-table textarea:focus {
            outline: none;
            border-color: #7f0d1d;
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

        .non-maintained-row {
            background-color: #fff3f3;
        }
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0">
        <div class="container-fluid page-wrapper">

            <div class="top-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center header-left">
                    <div class="module-icon mr-3">
                        <i class="fas fa-book"></i>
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
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width: 0%"></div>
                    </div>
                </div>
            </div>

            <form id="registerAuditForm" action="../controllers/register_audit_controller.php" method="post">
                <input type="hidden" name="mode" id="mode" value="">
                <input type="hidden" name="register_audit_id" value="<?php echo $register_audit_id; ?>">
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
                        <span class="summary-label">Total Registers:</span>
                        <span class="summary-value" id="totalRegisters">0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Maintained:</span>
                        <span class="summary-value" id="totalMaintained">0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Not Maintained:</span>
                        <span class="summary-value" id="totalNotMaintained">0</span>
                    </div>
                </div>

                <!-- TABLE -->
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="serial-col">#</th>
                                <th>Register / Report</th>
                                <th>Type</th>
                                <th>Information Classification</th>
                                <th>Responsible</th>
                                <th>Reference SOP</th>
                                <th>Remarks</th>
                                <th>Replenishment</th>
                                <th>Maintained <br>(Y/N)</th>
                                <th>Reason for Non Maintenance</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $c = 1;
                            $settings = mysqli_query($conn, "
                                SELECT *
                                FROM audit_settings
                                WHERE status = 1 AND category = 'audit_register'
                                ORDER BY sequence_no ASC
                            ");
                            while ($setting = mysqli_fetch_assoc($settings)):
                                $register_report = $setting['category_1'];
                                $savedData = $savedDataArray[$register_report] ?? [];
                                $hasData = !empty($savedData['maintained']);
                                
                                $maintained_val = $savedData['maintained'] ?? '';
                                $reason_val = $savedData['non_maintenance_reason'] ?? '';
                                $row_class = ($maintained_val == 'No') ? 'non-maintained-row' : '';
                                ?>
                                <tr class="data-row <?php echo $row_class; ?>" data-register="<?php echo htmlspecialchars($register_report); ?>">
                                    <td class="serial-col"><?php echo $c++; ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($register_report); ?>
                                        <input type="hidden" name="register_report[]" value="<?php echo htmlspecialchars($register_report); ?>">
                                        <input type="hidden" name="setting_id[]" value="<?php echo $setting['id']; ?>">
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($setting['category_2']); ?>
                                        <input type="hidden" name="type[]" value="<?php echo htmlspecialchars($setting['category_2']); ?>">
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($setting['category_3']); ?>
                                        <input type="hidden" name="information_classification[]" value="<?php echo htmlspecialchars($setting['category_3']); ?>">
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($setting['category_4']); ?>
                                        <input type="hidden" name="responsible[]" value="<?php echo htmlspecialchars($setting['category_4']); ?>">
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($setting['category_5']); ?>
                                        <input type="hidden" name="reference_sop[]" value="<?php echo htmlspecialchars($setting['category_5']); ?>">
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($setting['category_6']); ?>
                                        <input type="hidden" name="remarks[]" value="<?php echo htmlspecialchars($setting['category_6']); ?>">
                                    </td>
                                    <td>
                                        <?php echo html_entity_decode($setting['category_7']); ?>
                                        <input type="hidden" name="replenishment[]" value="<?php echo htmlspecialchars($setting['category_7']); ?>">
                                    </td>
                                    <td>
                                        <select name="maintained[]" class="form-control maintained-select">
                                            <option value="">Select</option>
                                            <option value="Yes" <?php echo $maintained_val == 'Yes' ? 'selected' : ''; ?>>Yes</option>
                                            <option value="No" <?php echo $maintained_val == 'No' ? 'selected' : ''; ?>>No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <textarea name="reason[]" class="form-control reason-text" rows="1" <?php echo $maintained_val == 'Yes' ? 'readonly' : ''; ?>><?php echo htmlspecialchars($reason_val); ?></textarea>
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

            // Handle maintained select change
            $(document).on('change', '.maintained-select', function () {
                let row = $(this).closest('tr');
                let reasonTextarea = row.find('.reason-text');
                let selectedValue = $(this).val();
                
                if (selectedValue == 'Yes') {
                    reasonTextarea.val('');
                    reasonTextarea.prop('readonly', true);
                    row.removeClass('non-maintained-row');
                } else if (selectedValue == 'No') {
                    reasonTextarea.prop('readonly', false);
                    row.addClass('non-maintained-row');
                } else {
                    reasonTextarea.val('');
                    reasonTextarea.prop('readonly', true);
                    row.removeClass('non-maintained-row');
                }
                
                calculateTotals();
                updateProgress();
            });

            // Reason text change for updating totals
            $(document).on('keyup change', '.reason-text', function () {
                calculateTotals();
                updateProgress();
            });
        });

        function calculateTotals() {
            let totalRows = $('.data-row').length;
            let maintained = 0;
            let notMaintained = 0;

            $('.data-row').each(function () {
                let maintainedVal = $(this).find('.maintained-select').val();
                if (maintainedVal == 'Yes') {
                    maintained++;
                } else if (maintainedVal == 'No') {
                    notMaintained++;
                }
            });

            $('#totalRegisters').text(totalRows);
            $('#totalMaintained').text(maintained);
            $('#totalNotMaintained').text(notMaintained);
        }

        function updateProgress() {
            var total = $('.data-row').length;
            var answered = 0;

            $('.data-row').each(function () {
                var maintainedVal = $(this).find('.maintained-select').val();
                if (maintainedVal && maintainedVal != '') {
                    // If maintained is 'No', reason is also required
                    if (maintainedVal == 'No') {
                        var reason = $(this).find('.reason-text').val();
                        if (reason && reason.trim() != '') {
                            answered++;
                        }
                    } else {
                        answered++;
                    }
                }
            });

            var percent = total ? Math.round((answered / total) * 100) : 0;
            $('.progress-bar').css('width', percent + '%');
            $('.progress-count').text(answered + '/' + total);
        }

        function saveDraft() {
            // Validate that if 'No' is selected, reason is provided
            let isValid = true;
            $('.data-row').each(function () {
                let maintainedVal = $(this).find('.maintained-select').val();
                if (maintainedVal == 'No') {
                    let reason = $(this).find('.reason-text').val();
                    if (!reason || reason.trim() == '') {
                        isValid = false;
                        $(this).find('.reason-text').css('border-color', '#dc3545');
                    } else {
                        $(this).find('.reason-text').css('border-color', '#ddd');
                    }
                } else {
                    $(this).find('.reason-text').css('border-color', '#ddd');
                }
            });

            if (!isValid) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplete Data',
                    text: 'Please provide reason for non-maintenance before saving.',
                    confirmButtonColor: '#7f0d1d'
                });
                return;
            }

            $('#mode').val('save_draft');
            $('#registerAuditForm')[0].submit();
        }

        function submitCategory() {
            var isValid = true;
            $('.data-row').each(function () {
                var maintainedVal = $(this).find('.maintained-select').val();
                if (!maintainedVal || maintainedVal == '') {
                    isValid = false;
                    $(this).css('background', '#fee2e2');
                } else if (maintainedVal == 'No') {
                    var reason = $(this).find('.reason-text').val();
                    if (!reason || reason.trim() == '') {
                        isValid = false;
                        $(this).css('background', '#fee2e2');
                        $(this).find('.reason-text').css('border-color', '#dc3545');
                    } else {
                        $(this).css('background', '');
                        $(this).find('.reason-text').css('border-color', '#ddd');
                    }
                } else {
                    $(this).css('background', '');
                }
            });

            if (!isValid) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplete Data',
                    text: 'Please select Maintained status for all registers. For "No" selection, provide a reason.',
                    confirmButtonColor: '#7f0d1d'
                });
                return;
            }

            Swal.fire({
                title: 'Submit Register Audit?',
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
                    $('#registerAuditForm')[0].submit();
                }
            });
        }
    </script>

</body>

</html>
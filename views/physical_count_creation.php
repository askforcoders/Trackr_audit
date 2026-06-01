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
function format_decimal($value) {
    if ($value == floor($value)) {
        return (int)$value;
    }
    return number_format($value, 2, '.', '');
}

//////////////////////////////////////////////////////
// GET STORE NAME
//////////////////////////////////////////////////////
// $res = mysqli_query($conn, "SELECT store_name FROM stores WHERE id='$store_id'");
// $store_name = ($row = mysqli_fetch_assoc($res)) ? $row['store_name'] : '';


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
    WHERE am.id = '".$audit_master_id."'
"));

$store_id = $audit_master['store_id'];

//////////////////////////////////////////////////////
// CHECK / CREATE PHYSICAL COUNT SURVEY (DRAFT OR NEW)
//////////////////////////////////////////////////////
$surveyQuery = mysqli_query($conn, "
    SELECT *
    FROM physical_count
    WHERE audit_master_id = '".$audit_master_id."'
    AND audit_category_status_id = '".$audit_category_status_id."'
");

if(mysqli_num_rows($surveyQuery) > 0) {
    $survey = mysqli_fetch_assoc($surveyQuery);
    $physical_count_id = $survey['id'];
    $existing_status = $survey['status'];
} else {
    mysqli_query($conn, "
        INSERT INTO physical_count
        (audit_date, store_id, auditor_id, row_created_on, status, audit_master_id, audit_category_status_id)
        VALUES
        ('".$today."', '".$store_id."', '".$employee_code."', NOW(), 3, '".$audit_master_id."', '".$audit_category_status_id."')
    ");
    $physical_count_id = mysqli_insert_id($conn);
}

//////////////////////////////////////////////////////
// GET SAVED DATA
//////////////////////////////////////////////////////
$savedDataArray = [];
$detailsQuery = mysqli_query($conn, "
    SELECT *
    FROM physical_count_details
    WHERE physical_count_id = '$physical_count_id'
");
while($detail = mysqli_fetch_assoc($detailsQuery)) {
    $savedDataArray[$detail['division'] . '_' . $detail['section_name']] = $detail;
}

//////////////////////////////////////////////////////
// GET TOTAL SETTINGS COUNT
//////////////////////////////////////////////////////
$totalQ = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as cnt
    FROM audit_settings
    WHERE status='1' AND category='Physical_count'
"))['cnt'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Physical Count</title>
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
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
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
        .btn-draft, .btn-submit {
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
            min-width: 600px;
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
        }

        .serial-col {
            width: 45px;
            text-align: center;
            font-weight: 600;
            color: #7f0d1d;
        }

        /* Mobile Responsive */
        @media (max-width: 992px) {
            .top-header, .fixed-bottom-bar {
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

            .btn-draft, .btn-submit {
                padding: 6px 14px;
                font-size: 12px;
            }
        }

        @media (max-width: 480px) {
            .fixed-bottom-inner {
                width: 100%;
                gap: 8px;
            }

            .btn-draft, .btn-submit {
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
    </style>
</head>
<body>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0">
<div class="container-fluid page-wrapper">

<div class="top-header d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center header-left">
        <div class="module-icon mr-3">
            <i class="fas fa-calculator"></i>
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


    <form id="physicalForm" action="../controllers/physical_count_controller.php" method="post">
        <input type="hidden" name="mode" id="mode" value="">
        <input type="hidden" name="physical_count_id" value="<?php echo $physical_count_id; ?>">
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
                        value="<?php echo date('d-m-Y', strtotime($survey['audit_date'] ?? $today)); ?>"/>
                    <div class="input-group-append" data-target="#audit_date_picker" data-toggle="datetimepicker">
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
                <span class="summary-label">Items:</span>
                <span class="summary-value" id="totalDivisions">0</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Book:</span>
                <span class="summary-value" id="totalBookQty">0</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Physical:</span>
                <span class="summary-value" id="totalPhysicalQty">0</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Variance:</span>
                <span class="summary-value" id="totalVariance">0</span>
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="serial-col">#</th>
                        <th>Division</th>
                        <th>Section</th>
                        <th>Book Qty</th>
                        <th>Physical Qty</th>
                        <th>Variance</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $c = 1;
                    $settings = mysqli_query($conn, "
                        SELECT *
                        FROM audit_settings
                        WHERE status='1' AND category='Physical_count'
                        ORDER BY category_3 ASC, id ASC
                    ");
                    while ($setting = mysqli_fetch_assoc($settings)):
                        $division = $setting['category_1'];
                        $section = $setting['category_2'];
                        $key = $division . '_' . $section;
                        $savedData = $savedDataArray[$key] ?? [];
                        $hasData = (!empty($savedData['book_qty']) && $savedData['book_qty'] > 0) || (!empty($savedData['physical_qty']) && $savedData['physical_qty'] > 0);
                        
                        $book_val = $savedData['book_qty'] ?? 0;
                        $physical_val = $savedData['physical_qty'] ?? 0;
                        $variance_val = $savedData['variance_qty'] ?? 0;
                    ?>
                    <tr class="data-row">
                        <td class="serial-col"><?php echo $c++; ?></td>
                        <td>
                            <?php echo htmlspecialchars($division); ?>
                            <input type="hidden" name="division[]" value="<?php echo htmlspecialchars($division); ?>">
                        </td>
                        <td>
                            <?php echo htmlspecialchars($section); ?>
                            <input type="hidden" name="section_name[]" value="<?php echo htmlspecialchars($section); ?>">
                        </td>
                        <td>
                            <input type="number" name="book_qty[]" class="book_qty" 
                                   step="any" 
                                   value="<?php echo $book_val; ?>">
                        </td>
                        <td>
                            <input type="number" name="physical_qty[]" class="physical_qty" 
                                   step="any"
                                   value="<?php echo $physical_val; ?>">
                        </td>
                        <td>
                            <input type="number" name="variance_qty[]" class="variance_qty" 
                                   readonly step="any"
                                   value="<?php echo $variance_val; ?>">
                        </td>
                        <td class="text-center">
                            <?php if($hasData): ?>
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
$(function() {
    // Initialize datetimepicker
    $('#audit_date_picker').datetimepicker({
        format: 'DD-MM-YYYY',
        maxDate: new Date()
    });

    calculateTotals();
    updateProgress();
    
    $(document).on('keyup change', '.book_qty, .physical_qty', function() {
        let row = $(this).closest('tr');
        let bookQty = parseFloat(row.find('.book_qty').val()) || 0;
        let physicalQty = parseFloat(row.find('.physical_qty').val()) || 0;
        let varianceQty = physicalQty - bookQty;
        
        row.find('.variance_qty').val(formatNumber(varianceQty));
        
        calculateTotals();
        updateProgress();
    });
});

function formatNumber(value) {
    // Check if value is integer
    if (value % 1 === 0) {
        return value;
    }
    return value.toFixed(2);
}

function calculateTotals() {
    let totalBook = 0;
    let totalPhysical = 0;
    let totalVariance = 0;
    let totalRows = $('.data-row').length;
    
    $('.book_qty').each(function() {
        totalBook += parseFloat($(this).val()) || 0;
    });
    
    $('.physical_qty').each(function() {
        totalPhysical += parseFloat($(this).val()) || 0;
    });
    
    $('.variance_qty').each(function() {
        totalVariance += parseFloat($(this).val()) || 0;
    });
    
    // Format totals without .00 if integer
    $('#totalDivisions').text(totalRows);
    $('#totalBookQty').text(formatNumber(totalBook));
    $('#totalPhysicalQty').text(formatNumber(totalPhysical));
    $('#totalVariance').text(formatNumber(totalVariance));
}

function updateProgress() {
    var total = $('.data-row').length;
    var answered = 0;
    
    $('.data-row').each(function() {
        var physicalQty = $(this).find('.physical_qty').val();
        if (physicalQty && physicalQty != 0 && physicalQty != '0') {
            answered++;
        }
    });
    
    var percent = total ? Math.round((answered / total) * 100) : 0;
    $('.progress-bar').css('width', percent + '%');
    $('.progress-count').text(answered + '/' + total);
}

function saveDraft() {
    $('#mode').val('save_draft');
    $('#physicalForm')[0].submit();
}

function submitCategory() {
    var isValid = true;
    $('.data-row').each(function() {
        var physicalQty = $(this).find('.physical_qty').val();
        if (!physicalQty || physicalQty == 0 || physicalQty == '0') {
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
            text: 'Please fill all Physical Qty fields before submitting.',
            confirmButtonColor: '#7f0d1d'
        });
        return;
    }
    
    Swal.fire({
        title: 'Submit Physical Count?',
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
            $('#physicalForm')[0].submit();
        }
    });
}
</script>

</body>
</html>
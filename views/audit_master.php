<?php
include '../includes/check.php';
include '../includes/functions.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport">
    <title>Create Audit</title>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        .page-subtitle {
            color: #6c757d;
            margin-top: -5px;
            margin-bottom: 25px;
        }

        .main-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            padding: 20px;
            min-height: 650px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #91171f;
        }

        .section-subtitle {
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 20px;
        }

        .auditor-box {
            border: 1px solid #dfe3e8;
            border-radius: 10px;
            padding: 15px;
            display: flex;
            align-items: center;
            background: #fafafa;
        }

        .auditor-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #eef2ff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: #91171f;
            font-size: 18px;
        }

        .custom-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }

        .form-control {
            height: 45px;
            border-radius: 8px;
            font-size: 14px;
        }

        /* FIXED PREVIEW BOX */
        .preview-box {
            border: 1px dashed #d1d5db;
            border-radius: 10px;
            min-height: 120px;
            /* padding: 20px; */
            color: #6b7280;
            margin-bottom: 25px;
            background: #fafafa;
        }

        .preview-placeholder {
            text-align: center;
            padding-top: 25px;
        }

        .category-scroll {
            max-height: 420px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .category-item {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
        }

        .category-left {
            display: flex;
            align-items: center;
        }

        .category-number {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 15px;
            color: #374151;
        }

        .category-title {
            font-weight: 600;
            font-size: 15px;
            color: #1f2937;
        }

        .category-question {
            font-size: 13px;
            color: #6b7280;
        }

        .total-question {
            text-align: right;
            font-size: 18px;
            font-weight: 700;
            color: #374151;
            margin-top: 15px;
        }

        .total-question span {
            float: left;
            font-size: 15px;
            font-weight: 600;
        }
    </style>

</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4 mt-2" style="margin-bottom:100px;">
      <div class="mb-2">
            <h1 class="pageHeading h2 ml-0 mt-1">Create New Audit</h1>
        </div>


 <hr>
        <div class="row">

            <!-- LEFT SECTION -->

            <div class="col-md-6 mb-3">
                <div class="main-card">
                    <div class="section-title">
                        <i class="far fa-clipboard mr-2"></i>
                        Audit Details
                    </div>
                    <div class="section-subtitle">
                        Fill in the audit information to get started
                    </div>
                    <!-- Auditor -->
                    <div class="form-group">
                        <label class="custom-label">
                            Auditor
                        </label>

                        <div class="auditor-box">
                            <div class="auditor-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <div style="font-weight:600;">
                                  <?php echo $rm_name;?>
                                </div>

                                <div style="font-size:13px;color:#6b7280;">
                                    ID: <?php echo $employee_code;?>
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- Store id="auditForm">-->
                    <form  method="POST"
      action="../controllers/audit_master_add.php?action=create_audit">


       <input type="hidden"
           name="auditor_id"
           value="<?= $employee_code; ?>">



                        <div class="form-group">
                            <label class="custom-label">
                                Select Store *
                            </label>

                            <select name="store_id" id="store_id" class="form-control" required>
                                <option value="">Select Store</option>

                                <?php
                                $storeQuery = mysqli_query($conn, "
                                SELECT id, store_name, zone, region 
                                FROM stores 
                                WHERE status = 1 
                                ORDER BY store_name ASC
                            ");

                                while ($store = mysqli_fetch_assoc($storeQuery)) {
                                    ?>
                                    <option value="<?= $store['id']; ?>"
                                        data-store="<?= htmlspecialchars($store['store_name'])  ?>"
                                        data-zone="<?= htmlspecialchars($store['zone']); ?>"
                                        data-region="<?= htmlspecialchars($store['region']); ?>">
                                        <?= htmlspecialchars($store['store_name']).'('.$store['id'].')' ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <!-- Audit Date -->
                        <div class="form-group">
                            <label class="custom-label">
                                Audit Date *
                            </label>
 <div class="input-group date" id="auditDate" data-target-input="nearest">
  <input type="text" class="form-control datetimepicker-input" data-target="#auditDate" id="audit_date"
  name="audit_date" required/>
  <div class="input-group-append" data-target="#auditDate" data-toggle="datetimepicker">
    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
  </div>
</div>
                        </div>
                        <script>
$(function () {
const today = new Date();
today.setHours(0, 0, 0, 0); // Normalize current date to ignore time
const formattedToday = moment(today).format('YYYY-MM-DD');


const minDate = new Date();
    minDate.setDate(today.getDate() - 7); // Global Backward Limit


// Initialize the datetime picker with max date as today
$('#auditDate').datetimepicker({

  format: 'DD-MM-YYYY',
  icons: {
    time: 'fa fa-clock',
    date: 'fa fa-calendar',
    up: 'fa fa-arrow-up',
    down: 'fa fa-arrow-down',
    previous: 'fa fa-chevron-left',
    next: 'fa fa-chevron-right',
    today: 'fa fa-sun',
    clear: 'fa fa-trash',
    close: 'fa fa-times'
  },
  maxDate: today, // Restrict to today or earlier dates
  minDate: minDate
});

// Add event listener for date changes
$('#auditDate').on('change.datetimepicker', function (e) {
  const selectedDate = e.date ? new Date(e.date.format('YYYY-MM-DD')) : null;

  if (selectedDate && selectedDate < today) {
    $('#dateWarning').show(); // Show the warning
  } else {
    $('#dateWarning').hide(); // Hide the warning
  }
});
});

</script>

                        <!-- Button -->
                        <button type="submit" id="startAuditBtn" class="btn btn-block"
                            style="background-color:#91171f;color:#fff;">

                            <i class="far fa-clipboard mr-2"></i>
                            Create Audit & Start
                        </button>

                    </form>

                </div>
            </div>

            <!-- RIGHT SECTION -->

            <div class="col-md-6 mb-3">
                <div class="main-card">
                    <div class="section-title">
                        Audit Preview
                    </div>

                    <div class="section-subtitle">
                        Review the audit details before creating
                    </div>

                    <!-- Preview -->
                    <div class="preview-box" id="previewBox">
                        <div class="preview-placeholder">
                            <i class="fas fa-store" style="font-size:35px;margin-bottom:10px;">
                            </i>
                            <div>
                                Select a store to see preview
                            </div>
                        </div>
                    </div>

                    <div class="mb-3" style="font-weight:600;color:#374151;">
                        Categories to Audit (10)
                    </div>

                    <?php



                    $categories = [

                    [
    'title' => 'Detailed Scorecard',
    'questions' => 5,
    'icon' => 'fas fa-chart-pie'
],
   [
                            'title' => 'Cash Count',
                            'questions' => 5,
                            'icon' => 'fas fa-money-bill-wave'
    ],
[
    'title' => 'Physical Count',
    'questions' => 5,
    'icon' => 'fas fa-boxes'
],
[
    'title' => 'Fascia Count',
    'questions' => 5,
    'icon' => 'fas fa-th-large'
],
[
    'title' => 'VM Counter Setup',
    'questions' => 5,
    'icon' => 'fas fa-store-alt'
],
[
    'title' => 'Registers',
    'questions' => 5,
    'icon' => 'fas fa-book'
],
[
    'title' => 'Power Factor Calculator',
    'questions' => 5,
    'icon' => 'fas fa-calculator'
],
[
    'title' => 'Sensormatic Tags Verification',
    'questions' => 5,
    'icon' => 'fas fa-tags'
],
[
    'title' => 'Manual or Non-barcoded Item',
    'questions' => 5,
    'icon' => 'fas fa-barcode'
],
[
    'title' => 'Presence of Wrinkled Clothes',
    'questions' => 5,
    'icon' => 'fas fa-tshirt'
],
                    ];

                    ?>

                    <div class="category-scroll">
                        <?php
                        foreach ($categories as $key => $category) {
                            ?>
                            <div class="category-item">
                                <div class="category-left">
                                    <div class="category-number">
                                        <?= $key + 1; ?>
                                    </div>
                                    <div>
                                        <div class="category-title">
                                            <?= $category['title']; ?>
                                        </div>
                                        <div class="category-question">
                                            <?= $category['questions']; ?> questions
                                        </div>
                                    </div>
                                </div>
                                <i class="<?= $category['icon']; ?> text-muted"></i>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                    <div class="total-question">
                        <span>Total Questions</span>
                        60
                    </div>
                </div>
            </div>
        </div>
    </main>


    <script>

$(document).ready(function () {

    // Select2
    $('#store_id').select2({
        width: '100%'
    });

    // Preview Function
    function updatePreview() {

        let selectedOption = $('#store_id option:selected');

        let storeName = selectedOption.data('store');
        let region    = selectedOption.data('region');

        let auditDate = $('#audit_date').val();

        // No Store Selected
        if ($('#store_id').val() == '') {

            $('#previewBox').html(`
                <div class="preview-placeholder">
                    <i class="fas fa-store"
                       style="font-size:35px;margin-bottom:4px;">
                    </i>

                    <div>
                        Select a store to see preview
                    </div>
                </div>
            `);

            return;
        }

        // Preview Update
        $('#previewBox').html(`

            <div style="
                display:flex;
                align-items:flex-start;
                padding:20px;
            ">

                <!-- ICON -->
                <div style="
                    width:50px;
                    height:50px;
                    border-radius:10px;
                    background:#f3f4f6;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    margin-right:15px;
                ">
                    <i class="fas fa-store"
                       style="
                            font-size:18px;
                            color:#91171f;
                       ">
                    </i>
                </div>

                <!-- DETAILS -->
                <div>

                    <div style="
                        font-size:16px;
                        font-weight:600;
                        color:#111827;
                        margin-bottom:5px;
                    ">
                        ${storeName}
                    </div>

                    <div style="
                        font-size:14px;
                        color:#6b7280;
                        margin-bottom:3px;
                    ">
                        Region: ${region}
                    </div>

                    <div style="
                        font-size:14px;
                        color:#6b7280;
                    ">
                        Date: ${auditDate}
                    </div>

                </div>

            </div>

        `);

    }

    // Store Change
    $('#store_id').change(function () {
        updatePreview();
    });

    // Date Change
    $('#auditDate').on('change.datetimepicker', function () {
        updatePreview();
    });

    // Button Validation
    $('#startAuditBtn').click(function () {

        if ($('#store_id').val() == '') {

            alert('Please select store');
            return;
        }

        if ($('#audit_date').val() == '') {

            alert('Please select audit date');
            return;
        }

        // Continue next process here

    });

});

</script>


    <script>












        

//         $(document).ready(function () {

//             // Select2
//             $('#store_id').select2({
//                 width: '100%'
//             });

//             // Button Click
//             $('#startAuditBtn').click(function () {

//                 let selectedOption = $('#store_id option:selected');

//                 let storeName = selectedOption.data('store');
//                 let zone = selectedOption.data('zone');
//                 let region = selectedOption.data('region');

//                 // Validation
//                 if ($('#store_id').val() == '') {

//                     alert('Please select store');
//                     return;
//                 }

//                 // Preview Update
//                 $('#previewBox').html(`

//     <div style="display:flex; align-items:flex-start; margin-top:5px;">

//         <!-- ICON -->
//         <div style="
//             margin-right:0px;
//         ">
//             <i class="fas fa-store"
//                 style="
//                     font-size:20px !important;
//                     color:#91171f;
//                     margin-left:5px;
//                 ">
//             </i>
//         </div>

//         <!-- STORE DETAILS -->
//         <div>

//             <h5 style="
//                 font-weight:600;
//                 margin-left:15px;
//                 color:#111827;
//             ">
//                 ${storeName}
//             </h5>

//             <p style="
//                 margin-bottom:10px;
//                 margin-lewft:10px;
//                 font-size:15px;
//             ">
//                 <strong>Zone :</strong> ${zone}
//             </p>

//             <p style="
//                 margin-bottom:0;
//                 font-size:15px;
//             ">
//                 <strong>Region :</strong> ${region}
//             </p>

//         </div>

//     </div>

// `);

//             });

//         });

    </script>

</body>

</html>
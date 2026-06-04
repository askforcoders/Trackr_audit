<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';
include '../includes/header.php';

$today = date('Y-m-d');
// Check schedule
// $sql = "SELECT * FROM `audit_schedule` 
//         WHERE `auditor_id`='$employee_code' 
//         AND `status`='1'
//         AND '$today' BETWEEN start_date AND end_date";
// $res = mysqli_query($conn, $sql);

// if (mysqli_num_rows($res) == 0) {
//     echo "<script>
//       document.addEventListener('DOMContentLoaded', function() {
//         Swal.fire({
//           icon: 'warning',
//           title: 'No Schedule Found',
//           text: '🚫 There is no audit schedule available for you.',
//           confirmButtonText: 'Go to Dashboard'
//         }).then((result) => {
//           if (result.isConfirmed) {
//             window.location.href = 'auditor_dashboard.php';
//           }
//         });
//       });
//     </script>";
//     $dept_ids = [];
//     exit;
// } else {
//     $schedule = mysqli_fetch_assoc($res);
//     $dept_ids = explode(",", $schedule['department_id']);
// }
// $result = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>TrackR - AuditCreation</title>
    <?php include '../includes/navbar.php'; ?>
    <style>
        .chart-container {
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .select2-container .select2-selection--single {
            height: 38px !important;
            padding: 5px 8px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 28px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }

        .btn-theme {
            background-color: #91171f;
            color: #fff;
        }

        .btn-theme:hover {
            background-color: #721019;
            color: #fff;
        }

        .dept-header-btn {
            background-color: #6b161d !important;
            color: white !important;
            border: none !important;
            width: 100%;
            text-align: left;
            padding: 12px 15px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .dept-header-btn:hover {
            background-color: #8f1e28 !important;
            color: white !important;
        }

        .dept-header-btn:focus {
            box-shadow: none !important;
            outline: none !important;
        }

        .dept-header-btn .badge {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: normal;
        }

        .status-badge-saved {
            background-color: #28a745;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: normal;
        }

        .status-badge-pending {
            background-color: #ffc107;
            color: #212529;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: normal;
        }

        .question-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        .sticky-filters {
            width: 100%;
            position: sticky;
            top: 0px;
            z-index: 100;
            background: #fff;
        }

        @media (max-width: 768px) {
            * {
                font-size: 0.85rem;
            }

            body {
                font-size: 14px;
            }

            .pageHeading {
                font-size: 23px;
            }
            
         
        }

        .popover {
            max-width: 350px;
            /* control width */
        }

        .popover-body {
            max-height: 250px;
            /* adjust as needed */
            overflow-y: auto;
        }

        .btn-update-answer {
            border: 2px solid #6b161d;
            /* color: #6b161d; */
            background-color: transparent;
        }
        
        
        
.pageHeading {
    font-size: 20px;     /* smaller than h2 */
    font-weight: 600;
     white-space: nowrap;   /* 🔥 important */
}

.menu-toggle {
    padding: 6px 12px;
    font-size: 16px;
    flex-shrink: 0;   /* 🔥 stops shrinking */
}

#infoIcon {
     font-size: 20px;   /* 🔥 increase this */
    cursor: pointer;
    transition: 0.2s;
}

#infoIcon:hover {
    transform: scale(1.2);
}
    </style>
</head>

<body>
       <main class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div class="sticky-filters">
            <div
                class="d-flex justify-content-between  flex-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">

<div class="d-flex align-items-center">
  <button class="menu-toggle mr-3" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                <h1 class="pageHeading h2">Audit Creation</h1> </div> 
                <!-- LEFT SIDE --> 
                <!-- <div class="d-flex align-items-center">flex-wrap flex-md-nowrap

                    <button class="menu-toggle mr-3" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>

                    <h3 class="pageHeading mb-0">Audit Creation</h1>

                </div> -->

                <!-- RIGHT SIDE    <i id="infoIcon" class="fas fa-info-circle" style="color:#91171f" data-toggle="popover"-->
                <!-- <div class="d-flex align-items-center"> -->



                 
                <i id="infoIcon" class="fas fa-info-circle" style="color:#91171f" data-toggle="popover" data-html="true"
                    data-placement="right" title="📌 Audit Survey Creation Process" data-content="
                <ul style='margin-left:-20px;'>

                <li><b>1. Survey Creation Form Initialization</b>
                    <ul>
                        <li>The <b>Audit Date</b> is automatically set to <b>today’s date</b>.</li>
                        <li>By default, the following fields are selected:
                            <ul>
                            <li>Audit Date (Today’s Date)</li>
                            <li>Department</li>
                            </ul>
                        </li>
                        <li><b>Team Member Name</b> and <b>Store Name</b> must be selected manually.</li>
                        <li>The auditor can change the <b>Department</b> if required.</li>
                    </ul>
                </li>

                <li><b>2. Question Loading Logic</b>
                    <ul>
                        <li>Questions appear only when all required fields are filled:
                            <ul>
                            <li>Audit Date</li>
                            <li>Team Member Name</li>
                            <li>Store Name</li>
                            <li>Department</li>
                            </ul>
                        </li>
                        <li>If any field is empty, questions will not be displayed.</li>
                        <li>Changing the <b>Department</b> dynamically loads department-specific questions.</li>
                    </ul>
                </li>

                <li><b>3. Question Answering and Saving</b>
                    <ul>
                        <li>Each question has an individual <b>Save</b> option.</li>
                        <li>Saving a question stores it as a <b>Draft</b>.</li>
                        <li>Status is shown as <b>Pending</b> or <b>Submitted</b>.</li>
                        <li>Saved answers can be edited and updated later.</li>
                    </ul>
                </li>

                <li><b>4. Final Submission</b>
                    <ul>
                        <li>A <b>Final Submit</b> option is available at the end of the survey.</li>
                        <li>All answered questions are submitted together.</li>
                        <li>Unanswered questions remain in <b>Pending</b> status.</li>
                    </ul>
                </li>

                <li><b>5. Department-wise Progress Tracking</b>
                    <ul>
                        <li>Each department displays:
                            <ul>
                            <li>Total number of questions</li>
                            <li>Number of answered questions</li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li><b>6. Draft Survey Handling</b>
                    <ul>
                        <li>When reopening a draft survey, a progress summary is displayed.</li>
                        <li>Example:
                            <ul>
                            <li>Total Questions: 20</li>
                            <li>Answered: 12</li>
                            <li>Pending: 8</li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li><b>7. Editing Draft Responses</b>
                    <ul>
                        <li>In draft mode, the auditor can:
                            <ul>
                            <li>Save answers individually</li>
                            <li>Submit answers individually</li>
                            <li>Edit previously submitted answers</li>
                            <li>Submit all answers using <b>Final Submit</b></li>
                            </ul>
                        </li>
                        <li>All features available during the initial survey remain available in draft mode.</li>
                    </ul>
                </li>
                </ul>">
                </i>
            </div>

            <!-- Header Form -->
            <form id="surveyHeaderForm">
                <input type="hidden" name="action" value="create_survey">
                <input type="hidden" name="auditor_id" value="<?php echo $employee_code; ?>">
                <div class="form-group row">

                    <!-- <div class="col-md-3 col-6 mb-2">
                        <label>Audit Date</label>
                        <?php $todayFormatted = date('d-m-Y'); ?>

                        <input type="text" class="form-control" name="audit_date" id="audit_date"
                            value="<?php echo $todayFormatted; ?>" readonly>
                    </div> -->

                    <div class="col-md-3">
                        <label for="audit_date">Audit Date</label>
                        <div class="input-group date" id="audit_date" data-target-input="nearest">
                            <input type="text" class="form-control datetimepicker-input" data-target="#audit_date"
                                id="audit_date" name="audit_date" required />
                            <div class="input-group-append" data-target="#audit_date" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>

                        <script>
                            $(function () {
                                const today = new Date();
                                today.setHours(0, 0, 0, 0); // Normalize current date to ignore time
                                const formattedToday = moment(today).format('YYYY-MM-DD');
                                const minDate = new Date();
                                // Initialize the datetime picker with max date as today
                                $('#audit_date').datetimepicker({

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
                                    maxDate: today
                                });


                            });

                        </script>
                    </div>

                    <div class="col-md-3 col-6 mb-2">
                        <label>Team Member Name</label>
                        <input type="text" class="form-control" name="team_member_name" id="team_member_name" required>
                    </div>

                    <div class="col-md-3 col-6 mb-2">
                        <label>Store</label>
                        <select name="store_id" class="form-control store_id" id="store_id" required>
                            <option value="">-- Select Store --</option>
                            <!--<option value="999">All</option>-->
                            <?php
                            $stores = mysqli_query($conn, "SELECT * FROM stores WHERE status=1");
                            while ($s = mysqli_fetch_assoc($stores)) {
                                echo "<option value='{$s['id']}'>{$s['store_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-3 col-6 mb-2">
                        <label>Department</label>
                        <select class="form-control" id="deptBookmark">
                            <option value="">-- Select Department --</option>
                            <?php
                            $dsql = "SELECT id,name FROM departments WHERE status=1";
                            $dres = mysqli_query($conn, $dsql);
                            while ($d = mysqli_fetch_assoc($dres)) {
                                ?>
                                <option value="<?php echo $d['id']; ?>">
                                    <?php echo $d['name']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                </div>
            </form>
        </div>

        <!-- Question block will load after header is created -->
        <div id="questions_block" class="mt-4"></div>

    </main>
    <script>
        $(document).ready(function () {
            $('.store_id').select2({ width: '100%' });
            $('.dept_id').select2({ width: '100%' });
            $('#deptBookmark').select2({ width: '100%' });

            // load questions when department changes
        });

        function checkAndLoadQuestions() {
            let surveyId = $("#surveyHeaderForm").data("survey_id") || 0;
            let team = $("#team_member_name").val().trim();
            let store = $("#store_id").val();
            let dept = $("#dept_id").val();
            if (team !== "" && store !== "" && dept !== "") {
                loadAllQuestions(surveyId, dept);
            }
        }

        $("#team_member_name").on("keyup change", function () {
            checkAndLoadQuestions();
        });
        $("#store_id").on("change", function () {
            checkAndLoadQuestions();
        });
        $("#dept_id").on("change", function () {
            checkAndLoadQuestions();
        });

        function loadAllQuestions(surveyId, deptId) {
            $.ajax({
                url: "../controllers/ajax/ajax_fetch_questions.php",
                type: "POST",
                data: {
                    dept_id: deptId,
                    survey_id: surveyId
                },
                success: function (data) {
                    $("#questions_block").html(data);
                },
                error: function (xhr) {
                    console.error("AJAX ERROR:", xhr.responseText);
                }
            });
        }

        function saveSingleAnswer(questionId) {
            let surveyId = $("#surveyHeaderForm").data("survey_id") || 0;

            let isValid = true;
            $("#questionForm_" + questionId + " input, #questionForm_" + questionId + " select, #questionForm_" + questionId + " textarea").each(function () {
                if ($(this).prop("required") && $(this).val().trim() === "") {
                    isValid = false;
                    $(this).addClass("is-invalid");
                } else {
                    $(this).removeClass("is-invalid");
                }
            });

            if (!isValid) {
                Swal.fire("Error", "Please fill all required fields", "error");
                return;
            }

            let form = $("#questionForm_" + questionId)[0];
            let fd = new FormData(form);
            fd.append("survey_id", surveyId);
            fd.append("mode", "answer");

            /* -------- CREATE SURVEY IF FIRST SAVE ---------- */
            if (!surveyId) {
                let headerData = new FormData($("#surveyHeaderForm")[0]);
                headerData.append("mode", "init");
                $.ajax({
                    url: "../controllers/audit_survey_controller.php",
                    type: "POST",
                    data: headerData,
                    contentType: false,
                    processData: false,
                    async: false,
                    dataType: "json",
                    success: function (r) {
                        if (r.ok) {
                            $("#surveyHeaderForm").data("survey_id", r.survey_id);
                            surveyId = r.survey_id;
                            fd.set("survey_id", surveyId);
                        }
                    }
                });
            }

            /* -------- SAVE ANSWER ---------- */
            $.ajax({
                url: "../controllers/audit_survey_controller.php",
                type: "POST",
                data: fd,
                contentType: false,
                processData: false,
                dataType: "json",
                success: function (r) {
                    if (r.ok) {
                        Swal.fire("Saved", "Answer saved successfully", "success");
                        let card = $("#questionForm_" + questionId).closest(".card");
                        card.find(".status-badge-pending")
                            .removeClass("status-badge-pending")
                            .addClass("status-badge-saved")
                            .html('<i class="fa fa-check-circle"></i> Saved');
                        let btn = card.find("button");
                        btn.removeClass("btn-theme")
                            .addClass("btn btn-update-answer")
                            .html('Update Answer')
                            .attr("onclick", "updateSingleAnswer(" + questionId + ")");
                        $("#team_member_name,#store_id,#audit_date").prop("disabled", true);
                        // $("#team_member_name,#store_id,#dept_id").prop("disabled", true);
                        updateProgress();
                    }
                }

            });
        }

        function updateSingleAnswer(questionId) {
            saveSingleAnswer(questionId);
        }

        function finalSubmitAll() {
            let surveyId = $("#surveyHeaderForm").data("survey_id") || 0;

            // if ($("#dept_id").val() !== "999") {
            //     $("#dept_id").val("999").trigger("change");
            // }

            /* -------- HEADER VALIDATION -------- */

            let team_member = $("#team_member_name").val().trim();
            let store = $("#store_id").val();

            if (!team_member || !store) {
                Swal.fire({
                    icon: "error",
                    title: "Required Fields Missing",
                    text: "Please fill Team Member Name and Store before submitting.",
                    confirmButtonColor: '#91171f'
                });
                return;
            }

            /* -------- QUESTION VALIDATION -------- */

            let isValid = true;
            let firstInvalidField = null;
            let totalQuestions = 0;
            let answeredQuestions = 0;

            $("form[id^='questionForm_']").each(function () {

                totalQuestions++;
                let questionAnswered = true;

                $(this).find("input, select, textarea").each(function () {

                    if ($(this).prop("required") && $(this).val().trim() === "") {

                        isValid = false;
                        questionAnswered = false;

                        $(this).addClass("is-invalid");

                        if (!firstInvalidField) {
                            firstInvalidField = $(this);
                        }

                    } else {
                        $(this).removeClass("is-invalid");
                    }

                });

                if (questionAnswered) {
                    answeredQuestions++;
                }

            });

            /* -------- IF INVALID -------- */

            if (!isValid) {

                if (firstInvalidField) {
                    $('html, body').animate({
                        scrollTop: firstInvalidField.closest('.card').offset().top - 100
                    }, 500);
                }
                Swal.fire({
                    icon: "error",
                    title: "Incomplete Survey",
                    html: `Please answer all required questions before final submission!<br>
                   <strong>Progress: ${answeredQuestions}/${totalQuestions} questions answered</strong>`,
                    confirmButtonColor: '#91171f'
                });

                return;
            }

            /* -------- CONFIRMATION -------- */

            Swal.fire({
                title: 'Are you sure?',
                html: `You have answered all <b>${totalQuestions}</b> questions.<br>Do you want to submit this survey?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#91171f',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, submit it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (result.isConfirmed) {
                    processSurveySubmission(surveyId);

                }

            });
        }

        function processSurveySubmission(surveyId) {
            let team_member = $("#team_member_name").val().trim();
            let store = $("#store_id").val();
            if (!team_member || !store) {
                Swal.fire({
                    icon: "error",
                    title: "Required Fields Missing",
                    text: "Please fill in all required fields (Team Member Name and Store) before submitting."
                });
                return;
            }

            if (!surveyId) {
                let headerData = new FormData($("#surveyHeaderForm")[0]);
                headerData.append("mode", "init");
                $.ajax({
                    url: "../controllers/audit_survey_controller.php",
                    type: "POST",
                    data: headerData,
                    contentType: false,
                    processData: false,
                    async: false,
                    dataType: "json",
                    success: function (r) {
                        if (r.ok) {
                            $("#surveyHeaderForm").data("survey_id", r.survey_id);
                            surveyId = r.survey_id;
                        } else {
                            Swal.fire("Error", "Could not create survey", "error");
                            return;
                        }
                    },
                    error: function () {
                        Swal.fire("Error", "Could not create survey", "error");
                        return;
                    }
                });
            }
            if (!surveyId) {
                Swal.fire("Error", "Survey could not be created", "error");
                return;
            }
            continueSubmission(surveyId);
        }

        function continueSubmission(surveyId) {
            let formData = new FormData();
            formData.append("mode", "final_submit");
            formData.append("survey_id", surveyId);
            // Also append the header fields to ensure they're available
            let auditor_id = '<?php echo $employee_code; ?>';
            let audit_date = $("#audit_date").val() || '';
            let team_member_name = $("#team_member_name").val() || '';
            let store_id = $("#store_id").val() || '';

            let allDeptIds = [];
            $("#dept_id option").each(function () {
                let deptValue = $(this).val();
                if (deptValue !== "999" && deptValue !== "") {
                    allDeptIds.push(deptValue);
                }
            });

            // Store all departments as comma-separated string
            let deptIdsString = allDeptIds.join(',');
            formData.append("auditor_id", auditor_id);
            formData.append("audit_date", audit_date);
            formData.append("team_member_name", team_member_name);
            formData.append("store_id", store_id);
            formData.append("dept_ids", deptIdsString); // Store ALL department IDs

            // Flag to check if any answers were collected
            let hasAnswers = false;

            $("form[id^='questionForm_']").each(function () {
                let qid = $(this).find("input[name='question_id']").val();
                if (qid) {
                    let form = this;
                    let fdTemp = new FormData(form);
                    for (let pair of fdTemp.entries()) {
                        let key = pair[0];
                        let value = pair[1];
                        // Skip file input here
                        if (key === "attachments[]") {
                            continue;
                        }
                        formData.append("answers[" + qid + "][" + key + "]", value);
                    }
                    // Handle files separately
                    let files = $(this).find("input[name='attachments[]']")[0]?.files || [];

                    for (let i = 0; i < files.length; i++) {
                        formData.append("attachments_" + qid + "[]", files[i]);
                    }

                    hasAnswers = true;
                }

            });

            // Check if there are any answers to submit
            if (!hasAnswers) {
                Swal.fire({
                    title: 'No Answers Found',
                    text: "No answers found. Do you still want to submit the survey?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#91171f',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, submit anyway',
                    cancelButtonText: 'No, go back'
                }).then((result) => {
                    if (result.isConfirmed) {
                        submitSurveyData(formData);
                    }
                });
            } else {
                submitSurveyData(formData);
            }
        }

        function submitSurveyData(formData) {
            $.ajax({
                url: "../controllers/audit_survey_controller.php",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                dataType: "json",
                success: function (r) {
                    if (r.ok) {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Survey submitted successfully',
                            icon: 'success',
                            confirmButtonColor: '#91171f'
                        }).then(() => {
                            window.location = "audit_store_view.php";
                        });
                    } else {
                        Swal.fire("Error", r.error || "Could not submit survey", "error");
                    }
                },
                error: function () {
                    Swal.fire("Error", "Server error occurred", "error");
                }
            });
        }

        function dependencyMarks(value, questionId, maxMarks) {
            const marksInput = document.getElementById('marks_' + questionId);
            if (!marksInput) return;
            if (value === 'No') {
                marksInput.value = maxMarks;
                marksInput.readOnly = true;
            } else {
                marksInput.value = '';
                marksInput.readOnly = false;
            }
        }

        // Auto-correct values outside min/max
        $(document).on('input', '.marks-input', function () {
            let max = parseInt($(this).attr('max'));
            let min = parseInt($(this).attr('min'));
            let val = parseInt($(this).val());
            if (val > max) {
                $(this).val(max);
            }
            if (val < min) {
                $(this).val(min);
            }
        });

        function updateProgress() {
            $("#deptAccordion > .card").each(function () {
                let deptBlock = $(this);
                let total = deptBlock.find(".status-badge-saved, .status-badge-pending").length;
                let answered = deptBlock.find(".status-badge-saved").length;
                deptBlock.find(".dept-header-btn .badge")
                    .text(answered + "/" + total + " Answered");
            });

        }

        $("#deptBookmark").on("change", function () {
            let id = $(this).val();
            if (id != "") {
                openDept(id);
            }

        })

        function openDept(id) {
            let target = $("#dept_" + id);
            if (!target.hasClass("show")) {
                target.collapse('show');
            }

            // Dynamic offset based on screen width
            let offset = $(window).width() <= 768 ? 320 : 220;

            $('html, body').animate({
                scrollTop: target.offset().top - offset
            }, 500);
        }

        $(function () {
            $('#infoIcon').popover({
                trigger: 'manual',
                html: true
            });
            let hideTimeout;
            // DESKTOP HOVER
            $('#infoIcon').on('mouseenter', function () {
                if (window.innerWidth > 768) {
                    clearTimeout(hideTimeout);
                    $(this).popover('show');
                    $('.popover').on('mouseenter', function () {
                        clearTimeout(hideTimeout);
                    }).on('mouseleave', function () {
                        $('#infoIcon').popover('hide');
                    });
                }
            }).on('mouseleave', function () {
                if (window.innerWidth > 768) {
                    hideTimeout = setTimeout(() => {
                        $('#infoIcon').popover('hide');
                    }, 200);
                }
            });

            // MOBILE TAP
            $('#infoIcon').on('click', function (e) {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    $(this).popover('toggle');
                }
            });

            // Close when clicking outside (mobile)
            $(document).on('click', function (e) {
                if (!$(e.target).closest('#infoIcon, .popover').length) {
                    $('#infoIcon').popover('hide');
                }
            });

        });
    </script>

    <?php include '../includes/footer.php'; ?>
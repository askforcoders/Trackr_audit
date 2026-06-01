<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';

$id = intval($_GET['id'] ?? 0);

// Fetch draft header
$draft = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * 
    FROM audit_servey 
    WHERE id=$id 
    AND auditor_id='$employee_code' 
    LIMIT 1")
);

// Get employee's allowed departments from audit_schedule
$schedule = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT department_id 
    FROM audit_schedule
    WHERE auditor_id='$employee_code'
    AND status='1'
    LIMIT 1
"));


?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Audit Draft</title>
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

        .btn-theme {
            background-color: #91171f;
            color: #fff;
        }

        .btn-theme:hover {
            background-color: #721019;
            color: #fff;
        }

        /* Chrome, Safari, Edge, Opera */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }

        .sticky-filters {
            width: 100%;
            position: sticky;
            top: 15px;
            z-index: 100;
            background: #fff;
            padding: 10px;
            border-radius: 8px;
            /*box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);*/
            margin-bottom: 10px;
        }

        body {
            font-size: 18px;
        }

        @media (max-width: 768px) {
            * {
                font-size: 0.85rem;
            }

            body {
                font-size: 16px;
            }

            .pageHeading {
                font-size: 23px;
            }


        }

        .btn-update-answer {
            border: 2px solid #6b161d;
            /* color: #6b161d; */
            background-color: transparent;
        }


        .pageHeading {
            font-size: 20px;
            font-weight: 600;
            white-space: nowrap;
        }

        .menu-toggle {
            padding: 6px 12px;
            font-size: 16px;
            flex-shrink: 0;
            /* 🔥 prevent shrinking */
        }

        .back-btn {
            white-space: nowrap;
            flex-shrink: 0;
        }
    </style>
</head>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div class="sticky-filters">

            <div class="d-flex justify-content-between align-items-center flex-nowrap pt-3 pb-2 mb-3 border-bottom">

                <!-- LEFT SIDE -->
                <div class="d-flex align-items-center">
                    <button class="menu-toggle mr-3" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>

                    <h1 class="pageHeading mb-0">Edit Audit Draft</h1>
                </div>

                <!-- RIGHT SIDE -->
                <a href="audit_store_view.php">
                    <button class="btn btn-theme back-btn btn-sm">
                        &larr; Back to Drafts
                    </button>
                </a>

            </div>
        </div>

        <!--<div-->
        <!--    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">-->
        <!--    <h1 class="pageHeading h2">Edit Audit Draft</h1>-->
        <!--    <a href="audit_store_view.php"><button class="btn btn-theme"><-- Back to Drafts</button></a>-->
        <!--</div>-->

        <!-- Draft Header -->
        <br>
        <form id="draftEditForm">
            <input type="hidden" name="action" value="update_draft">
            <input type="hidden" name="id" value="<?php echo $draft['id']; ?>">

            <div class="form-row">
                <div class="form-group col-md-3 col-6 mb-2">
                    <label>Audit Date</label>
                    <input type="date" class="form-control" name="audit_date"
                        value="<?php echo $draft['audit_date']; ?>" readonly required>
                </div>
                <div class="form-group col-md-3 col-6 mb-2">
                    <label>Team Member</label>
                    <input type="text" class="form-control" name="team_member_name"
                        value="<?php echo htmlspecialchars($draft['team_member_name']); ?>" readonly required>
                </div>
                <div class="form-group col-md-3 col-6 mb-2">
                    <label>Store</label>
                    <select name="store_id" class="form-control" disabled required>
                        <option value="">-- Select Store --</option>
                        <?php
                        $stores = mysqli_query($conn, "SELECT id,store_name FROM stores WHERE status=1");
                        while ($s = mysqli_fetch_assoc($stores)) {
                            $sel = ($s['id'] == $draft['store_id']) ? "selected" : "";
                            echo "<option value='{$s['id']}' $sel>{$s['store_name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group col-md-3 col-6 mb-2">
                    <label>Department Navigation</label>
                    <select class="form-control" id="dept_jump">
                        <option value="">ALL</option>
                        <?php
                        $dept = mysqli_query($conn, "SELECT id,name FROM departments WHERE status=1");
                        while ($d = mysqli_fetch_assoc($dept)) {
                            echo "<option value='{$d['id']}'>{$d['name']}</option>";
                        }
                        ?>

                    </select>
                </div>
            </div>
        </form>


        <div id="question_block" class="mt-4"></div>

    </main>
    <script>
        // Define global variables
        const surveyId = "<?php echo $draft['id']; ?>";
        const deptId = "<?php echo $draft['dept_id']; ?>";
        let totalQuestions = 0;

        $(document).ready(function () {
            $("#dept_id").val("999");
            loadNextQuestion(surveyId, "999");

            $('.store_id').select2({
                width: '100%',
                placeholder: '-- Select Store --'
            });

            $('.dept_id').select2({
                width: '100%',
                placeholder: '-- Select Department --'
            });
        });

        $("#dept_id").on("change", function () {
            checkAndLoadQuestions();
        });

        function checkAndLoadQuestions() {
            let dept = $("#dept_id").val();
            if (dept !== "") {
                loadNextQuestion(surveyId, dept);
            }
        }

        function loadNextQuestion(survey_id, dept_id) {

            $.post("../controllers/ajax/ajax_fetch_audit_draft_question.php",
                {
                    survey_id: survey_id,
                    dept_id: dept_id
                },
                function (res) {
                    $("#question_block").html(res);
                    totalQuestions = $(".card[id^='questionCard_']").length;
                    updateProgress();
                });

        }

        function saveSingleAnswer(questionId) {
            let form = $("#questionForm_" + questionId);

            let isValid = true;
            form.find("input[required], select[required], textarea[required]").each(function () {
                if ($(this).val().trim() === "") {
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

            if (form.length === 0) {
                Swal.fire("Error", "Form not found", "error");
                return;
            }

            let fd = new FormData(form[0]);
            let fileInput = $(form).find("input[type='file']")[0];
            if (fileInput && fileInput.files.length > 0) {
                for (let i = 0; i < fileInput.files.length; i++) {
                    fd.append("attachments_" + questionId + "[]", fileInput.files[i]);
                }
            }

            fd.append("survey_id", surveyId);
            fd.append("question_id", questionId);
            fd.append("mode", "answer");

            $.ajax({
                url: "../controllers/audit_survey_controller.php",
                type: "POST",
                data: fd,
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
                        });

                        let card = $("#questionCard_" + questionId);
                        let statusBadge = card.find(".status-badge-pending");
                        if (statusBadge.length) {
                            statusBadge.removeClass("status-badge-pending badge-warning")
                                .addClass("status-badge-saved badge-success")
                                .html('<i class="fa fa-check"></i> Answered');
                        }

                        let btn = card.find("button");
                        btn.removeClass("btn-theme")
                            .addClass("btn-update-answer")
                            .html('Update Answer')
                            .attr("onclick", "updateSingleAnswer(" + questionId + ")");

                        updateProgress();
                    } else {
                        Swal.fire("Error", r.error || "Something went wrong", "error");
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    Swal.fire("Error", "AJAX error occurred", "error");
                }
            });
        }

        function updateSingleAnswer(questionId) {
            let form = $("#questionForm_" + questionId);
            if (form.length === 0) {
                Swal.fire("Error", "Form not found", "error");
                return;
            }

            let fd = new FormData(form[0]);

            let fileInput = $(form).find("input[type='file']")[0];
            if (fileInput && fileInput.files.length > 0) {
                for (let i = 0; i < fileInput.files.length; i++) {
                    fd.append("attachments_" + questionId + "[]", fileInput.files[i]);
                }
            }

            fd.append("survey_id", surveyId);
            fd.append("question_id", questionId);
            fd.append("mode", "answer");

            $.ajax({
                url: "../controllers/audit_survey_controller.php",
                type: "POST",
                data: fd,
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
                        });
                    } else {
                        Swal.fire("Error", r.error || "Something went wrong", "error");
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    Swal.fire("Error", "AJAX error occurred", "error");
                }
            });
        }

        function saveAnswer(questionId, isLast = false) {
            let form = $("#questionForm_" + questionId);
            if (form.length === 0) {
                form = $("#questionForm");
            }

            let fd = new FormData(form[0]);

            let fileInput = $(form).find("input[type='file']")[0];
            if (fileInput && fileInput.files.length > 0) {
                for (let i = 0; i < fileInput.files.length; i++) {
                    fd.append("attachments_" + questionId + "[]", fileInput.files[i]);
                }
            }

            fd.append("survey_id", surveyId);
            fd.append("question_id", questionId);
            fd.append("mode", isLast ? "finish" : "answer");

            $.ajax({
                url: "../controllers/audit_survey_controller.php",
                type: "POST",
                data: fd,
                contentType: false,
                processData: false,
                dataType: "json",
                success: function (r) {
                    if (r.ok) {

                        if (isLast) {
                            Swal.fire({
                                icon: "success",
                                title: "Done",
                                text: "Survey completed"
                            }).then(() => window.location.href = "audit_store_view.php");
                        } else {
                            loadNextQuestion(surveyId, deptId);
                        }
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: r.error || "Something went wrong"
                        });
                    }
                },
                error: function (xhr, status, error) {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: "AJAX Error: " + error
                    });
                    console.error(xhr.responseText);
                }
            });
        }

        function finalSubmitAll() {
            let questionForms = $("form[id^='questionForm_']");
            if (questionForms.length === 0) {
                Swal.fire("Error", "No questions to submit", "error");
                return;
            }



            let isValid = true;
            let firstInvalid = null;

            $("form[id^='questionForm_']").each(function () {
                $(this).find("input[required], select[required], textarea[required]").each(function () {
                    if ($(this).val().trim() === "") {

                        isValid = false;
                        $(this).addClass("is-invalid");
                        if (!firstInvalid) {
                            firstInvalid = $(this);
                        }

                    } else {
                        $(this).removeClass("is-invalid");
                    }

                });

            });

            if (!isValid) {

                if (firstInvalid) {
                    $('html, body').animate({
                        scrollTop: firstInvalid.closest('.card').offset().top - 100
                    }, 500);
                }

                Swal.fire({
                    icon: "error",
                    title: "Incomplete Survey",
                    text: "Please fill all required fields before submitting."
                });

                return;
            }

            let formData = new FormData();
            let hasAnswers = false;

            questionForms.each(function () {
                let qid = $(this).find("input[name='question_id']").val();
                if (!qid) return;

                let observation = $(this).find("[name='observation']").val() || '';
                let repetitive = $(this).find("[name='repetitive_observation']").val() || '';
                let rating = $(this).find("[name='rating_section']").val() || '';
                let ho_dependency = $(this).find("[name='ho_dependency']").val() || 'No';
                let remark = $(this).find("[name='optional_remark']").val() || '';

                formData.append("answers[" + qid + "][observation]", observation);
                formData.append("answers[" + qid + "][repetitive_observation]", repetitive);
                formData.append("answers[" + qid + "][rating_section]", rating);
                formData.append("answers[" + qid + "][ho_dependency]", ho_dependency);
                formData.append("answers[" + qid + "][optional_remark]", remark);

                let fileInput = $(this).find("input[type='file']")[0];
                if (fileInput && fileInput.files.length > 0) {
                    for (let i = 0; i < fileInput.files.length; i++) {
                        formData.append("attachments_" + qid + "[]", fileInput.files[i]);
                    }
                }

                hasAnswers = true;
            });

            if (!hasAnswers) {
                Swal.fire("Warning", "No answers to submit", "warning");
                return;
            }

            formData.append("mode", "final_submit");
            formData.append("survey_id", surveyId);
            formData.append("dept_id", deptId);
            formData.append("status", 1);

            if (confirm('Are you sure you want to finally submit the entire survey?')) {
                $.ajax({
                    url: "../controllers/audit_survey_controller.php",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (r) {
                        if (r.ok) {
                            Swal.fire({
                                icon: "success",
                                title: "Success",
                                text: "Survey submitted successfully!"
                            }).then(() => {
                                window.location.href = 'audit_store_view.php';
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: r.error || "Something went wrong"
                            });
                        }
                    },
                    error: function (xhr) {
                        console.error(xhr.responseText);
                        Swal.fire("Error", "AJAX error occurred", "error");
                    }
                });
            }
        }

        function dependencyMarks(value, questionId, maxMarks) {
            console.log(value + "-" + questionId + "_" + maxMarks);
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

        $(document).on("submit", "#draftEditForm", function (e) {
            e.preventDefault();
            $.post("../controllers/audit_draft_controller.php", $(this).serialize(), function (res) {
                if (res.trim() === "success") {
                    Swal.fire({
                        icon: "success",
                        title: "Updated!",
                        text: "Draft header updated.",
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: res
                    });
                }
            });
        });

        function updateProgress() {
            let total = $(".card[id^='questionCard_']").length;
            let answered = $(".status-badge-saved").length;
            let pending = total - answered;

            $(".badge-primary").text("Total: " + total);
            $(".badge-success").text("Answered: " + answered);
            $(".badge-warning").text("Pending: " + pending);
        }

        $("#dept_jump").change(function () {

            let dept = $(this).val();
            if (dept != "") {
                let target = $("#dept_" + dept);

                target.collapse('show');

                let offset = $(window).width() <= 768 ? 220 : 200;

                $('html, body').animate({
                    scrollTop: target.offset().top - offset
                }, 500);

            }

        });


        let deptStates = {};

        // Initialize all departments as expanded
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize all departments as expanded
            document.querySelectorAll('.dept-section').forEach((section, index) => {
                const deptId = section.id;
                deptStates[deptId] = true; // true = expanded
            });

            // Set default state
            setInitialStates();
        });

        function setInitialStates() {
            document.querySelectorAll('.dept-content').forEach(content => {
                content.classList.remove('collapsed');
            });
            document.querySelectorAll('.toggle-icon').forEach(icon => {
                icon.classList.remove('collapsed');
                icon.innerHTML = '▼';
            });
        }

        function toggleDepartment(headerElement) {
            const deptSection = headerElement.closest('.dept-section');
            const content = deptSection.querySelector('.dept-content');
            const icon = headerElement.querySelector('.toggle-icon');

            // Toggle manually (no auto-close)
            if (content.classList.contains('collapsed')) {
                // Expand
                content.classList.remove('collapsed');
                icon.classList.remove('collapsed');
                icon.innerHTML = '▼';
                deptStates[deptSection.id] = true;
            } else {
                // Collapse
                content.classList.add('collapsed');
                icon.classList.add('collapsed');
                icon.innerHTML = '▶';
                deptStates[deptSection.id] = false;
            }
        }


    </script>

</body>
<?php include '../includes/footer.php'; ?>
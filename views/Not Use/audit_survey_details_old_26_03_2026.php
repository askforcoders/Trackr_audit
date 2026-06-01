<?php
include '../includes/check.php';
include '../includes/functions.php';
include '../includes/header.php';
include '../includes/navbar.php';
$audit_id = isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id']) : 0;
?>
<style>
    main {
        overflow-y: auto;
        height: 100vh;
    }

    html,
    body {
        overflow: hidden;
        height: 100%;
    }

    .list-group-item.maroon {
        background-color: #fff;
        color: #000;
        border: 1px solid #ddd;
    }

    .list-group-item.maroon.active {
        background-color: #91171f !important;
        color: #fff !important;
        border-color: #6b161d;
    }

    .list-group-item.maroon:hover {
        background-color: #f8f8f8;
        color: #000;
    }

    .sidebar-scroll {
        max-height: 80vh;
        overflow-y: auto;
        padding-right: 10px;
    }

    ul.breadcrumb {
        padding: 10px 16px;
        list-style: none;
        background-color: transparent;
    }

    ul.breadcrumb li {
        display: inline;
        font-size: 25px;
        background-color: transparent;
    }

    ul.breadcrumb li+li:before {
        padding: 8px;
        color: black;
        content: "/\00a0";
    }

    ul.breadcrumb li a {
        color: #6b161d;
        text-decoration: none !important;
    }

    ul.breadcrumb li a:hover {
        color: #6b161d;
        text-decoration: underline;
    }
</style>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <ul class="breadcrumb">
                <li><a href="audit_store_view.php">Audit Survey</a></li>
                <li>Audit Survey Details</li>
            </ul>
        </div>

        <div class="row">

            <!-- LEFT SIDEBAR -->

            <div class="col-md-2 sidebar-scroll">
                <div class="mb-3">
                    <input type="text" id="auditSearch" class="form-control"
                        placeholder="Search Audit ID or Department">
                </div>

                <div class="list-group" id="auditList">
                    <?php

                    if (strtolower($_SESSION['user_category']) === 'audit admin') {
                        $sql_list = "SELECT a.id,a.audit_id,a.dept_id,d.name AS dept_name
                        FROM audit_servey a
                        LEFT JOIN departments d ON d.id=a.dept_id
                        WHERE a.status='1'
                        ORDER BY a.id DESC";
                    } else {
                        $sql_list = "SELECT a.id,a.audit_id,a.dept_id,d.name AS dept_name
                        FROM audit_servey a
                        LEFT JOIN departments d ON d.id=a.dept_id
                        WHERE a.status='1' AND a.auditor_id = '$employee_code'
                        ORDER BY a.id DESC";
                    }


                    $result_list = mysqli_query($conn, $sql_list);
                    if (mysqli_num_rows($result_list) > 0) {
                        while ($row = mysqli_fetch_assoc($result_list)) {
                            $active = ($row['id'] == $audit_id) ? 'active' : '';
                            ?>
                            <a href="javascript:void(0)"
                                class="list-group-item maroon list-group-item-action audit-item <?= $active ?>"
                                data-id="<?= $row['id'] ?>">

                                <div>
                                    <span><?= $row['audit_id'] ?></span><br>
                                    <small><?= $row['dept_id'] == 999 ? 'All' : $row['dept_name'] ?></small>
                                </div>
                            </a>
                            <?php
                        }
                    } else {
                        echo "<div class='list-group-item'>No audits found</div>";
                    }
                    ?>
                </div>
            </div>
            <!-- RIGHT PANEL -->
            <div class="col-md-10 sidebar-scroll">
                <div id="auditDetailsContainer">
                </div>
            </div>
        </div>
    </main>


    <script>
        $(document).ready(function () {
            // load audit if id exists in URL
            var urlParams = new URLSearchParams(window.location.search);
            var audit_id = urlParams.get('id');
            if (audit_id) {
                loadAudit(audit_id);
            }
            $(".audit-item[data-id='" + audit_id + "']").addClass("active");
        });


        /* AJAX LOAD */

        $(document).on("click", ".audit-item", function () {
            var audit_id = $(this).data("id");
            $(".audit-item").removeClass("active");
            $(this).addClass("active");
            loadAudit(audit_id);
            // update URL without reload
            window.history.pushState({}, "", "audit_survey_details.php?id=" + audit_id);
        });

        function loadAudit(audit_id) {
            // $("#auditDetailsContainer").html("<div class='text-center p-5'><i class='fa fa-spinner fa-spin fa-2x'></i></div>");
            $.ajax({
                url: "../controllers/ajax/ajax_get_audit_details.php",
                type: "POST",
                data: { audit_id: audit_id },
                success: function (data) {
                    $("#auditDetailsContainer").html(data);
                }
            });
        }
    </script>
    <?php include '../includes/footer.php'; ?>

</body>
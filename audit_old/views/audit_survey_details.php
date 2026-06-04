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


@media (min-width: 992px) {
    .table,
    .table thead th,
    .table td {
        font-size: 18px !important;
    }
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
        /*max-height: 80vh;*/
        /*overflow-y: auto;*/
        /* padding-right: 10px; */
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



    /* mobile fix */
@media (max-width:768px) {
    /* .breadcrumb {
        font-size: 13px;
    } */

#auditDetailsContainer .row {
    margin-left: 0 !important;
    margin-right: 0 !important;
}

          /* #auditDetailsContainer {
        padding: 5px !important;
    } */

    #auditDetailsContainer .card {
        margin-bottom: 8px;
    }

    #auditDetailsContainer .card-body {
        padding: 6px !important;
    }







    ul.breadcrumb li {
        font-size: 16px;
    }

    .btn {
        padding: 4px 8px;
    }

   .audit-sidebar {
        display: none !important;
    }

      /* .content-area {
        margin-left: 10px;
    }    */


  /* FIX ROW SHRINK ISSUE */
    .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
        width: 100% !important;
    }

    /* FORCE FULL WIDTH */
    .col-md-10,
    .col-md-12,
    .col-md-6 {
        flex: 0 0 100% !important;
        max-width: 100% !important;
        padding-left: 5px !important;
        padding-right: 5px !important;
    }

    /* FIX MAIN WIDTH */
    main {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        /* padding-left: 8px !important;
        padding-right: 8px !important; */
    }

    /* ENSURE CONTENT FULL WIDTH */
    #auditDetailsContainer {
        width: 100% !important;
    }

body {
        font-size: 13px !important;
        /* line-height: 0.5 !important; */
    }

     /* 

    .question-field {
        margin-bottom: 4px !important;
    }

    .card-header {
        padding: 5px 6px !important;
    }

    .card-body {
        padding: 5px 6px !important;
    } */




/* ===== GLOBAL FONT SYSTEM ===== */
body, p, span, div, small, label {
    font-size: 14px;
    line-height: 1.3;
}

h5 {
    font-size: 14px !important;
    font-weight: 600;
}

h6 {
    font-size: 13px !important;
}



        .audit-detail-card .card-header h5 {
        font-size: 13px !important;
        font-weight: 600;
        margin: 0 !important;
        line-height: 1.2;
    }



      .detail-row {
        flex-direction: column;   /* stack */
        margin-bottom: 6px;
    }

    .detail-label {
        min-width: 100%;
        /* font-size: 13px; */
        margin-bottom: 2px;
    }

    .detail-value {
        font-size: 13px;
    }
    

}



#auditDetailsContainer {
    height: calc(100vh - 150px);  /* adjust based on header height */
    overflow-y: auto;
    overflow-x: hidden;
}
</style>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3">

    <!-- <div class="d-flex justify-content-between align-items-center flex-wrap pt-2 pb-2 mb-2 border-bottom"> -->

        <!-- <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <ul class="breadcrumb">
                <li><a href="audit_store_view.php">Audit Survey</a></li>
                <li>Audit Survey Details</li>
            </ul>
        </div> -->


<div class="d-flex justify-content-between align-items-center flex-wrap pt-4 pb-2 mb-2 border-bottom">

         <!-- LEFT SIDE (TOGGLE + TITLE) -->
    <div class="d-flex align-items-center">

        <!-- TOGGLE BUTTON -->
        <button class="menu-toggle  mr-2" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>

        <!-- BREADCRUMB -->
        <ul class="breadcrumb mb-0 p-0" style="background:none;">
            <li><a href="audit_store_view.php">Audit Survey</a></li>
            <li class="ml-1">Audit Survey Details</li>
        </ul>

    </div>
 </div>

        <div class="row ">

            <!-- LEFT SIDEBAR -->

            <div class="col-md-3 sidebar-scroll audit-sidebar" id="auditSidebar">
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
                            <!--<a href="javascript:void(0)"-->
                            <!--    class="list-group-item maroon list-group-item-action audit-item <?= $active ?>"-->
                            <!--    data-id="<?= $row['id'] ?>">-->

                            <!--    <div>-->
                            <!--        <span><?= $row['audit_id'] ?></span><br>-->
                            <!--        <small><?= $row['dept_id'] == 999 ? 'All' : $row['dept_name'] ?></small>-->
                            <!--    </div>-->
                            <!--</a>-->
                            
                            
                            
                            <a href="javascript:void(0)"
   class="list-group-item maroon list-group-item-action audit-item <?= $active ?>"
   data-id="<?= $row['id'] ?>">

    <div style="display:flex; justify-content:space-between; align-items:center;">
        
        <!-- LEFT -->
        <div>
            <span><?= $row['audit_id'] ?></span><br>
            
        </div>

        <!-- RIGHT -->
        <div style="text-align:right;">
            <!-- example right content -->
            <!--<small>ID: <?= $row['id'] ?></small>-->
            <small><?= $row['dept_id'] == 999 ? 'All' : $row['dept_name'] ?></small>
        </div>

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
            <div class="col-md-9 sidebar-scroll" id="auditDetailsContainer">
                <!-- <div >
                </div> -->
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
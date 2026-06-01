<?php
include '../includes/check.php';
include '../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport">
    <title>Audit List</title>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>
<style>
   .pageHeading {
            font-weight: 600;
            white-space: nowrap;
            margin-left: 0%;
            font-size: 25px;
        }

        .btn-theme {
            background-color: #91171f;
            color: #fff;
        }

        .btn-update-answer {
            border: 2px solid #6b161d;

        }
.audit-table-card{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:14px;
    padding:20px;
}

.table th{
    border-top:none !important;
    /* font-size:14px; */
    font-weight:600;
    color:#374151;
    white-space:nowrap;
}

.table td{
    vertical-align:middle !important;
    /* font-size:14px; */
}

.progress{
    height:8px;
    border-radius:20px;
    background:#ead9dc;
    margin-bottom:5px;
}

.progress-bar{
    background:#7f0f1d;
}

.badge-status{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

.badge-pending{
    background:#e5e7eb;
    color:#374151;
}

.badge-progress{
    background:#fef3c7;
    color:#d97706;
}

.badge-completed{
    background:#dbeafe;
    color:#2563eb;
}

.badge-approved{
    background:#d1fae5;
    color:#059669;
}

.store-icon{
    color:#91171f;
    margin-right:8px;
}

.dataTables_filter input{
    border-radius:8px !important;
    border:1px solid #d1d5db !important;
    height:36px !important;
}

.dataTables_length select{
    border-radius:8px !important;
    border:1px solid #d1d5db !important;
    height:36px !important;
}

.page-item.active .page-link{
    background:#91171f !important;
    border-color:#91171f !important;
}

.page-link{
    color:#91171f !important;   
}
</style>
</head>
<body>
<main role="main"
      class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4 mt-4"
      style="margin-bottom:100px;">

    <!-- PAGE HEADER -->

<div class="mb-1">

    <h1 class="pageHeading h2 mb-1">
        Audit List
    </h1>

    <small style="color:#6b7280;">
        View and manage all audits
    </small>

</div>
<hr>
 <table class="table table-sm table-hover"
                   id="auditTable"
                   width="100%">
                <thead>
                    <tr>

                        <th>Store</th>

                        <th>Audit Date</th>
 <?php if (strtolower($_SESSION['user_category']) === 'audit admin'): ?>
                        <th>Auditor</th>
 <?php endif; ?>
                        <th>Categories</th>

                        <th width="200">Progress</th>

                        <th>Status</th>

                        <th>Created On</th>

                        <th class="text-right">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

<?php

$query = mysqli_query($conn,"

    SELECT
        am.*,
        s.store_name

    FROM audit_master am

    LEFT JOIN stores s
    ON s.id = am.store_id

    ORDER BY am.id DESC

");

while($row = mysqli_fetch_assoc($query))
{

?>

<tr>

    <!-- AUDIT CODE -->

    <!-- <td>

        <span class="font-weight-bold">

            <?= $row['audit_code']; ?>

        </span>

    </td> -->

    <!-- STORE -->

    <td>

        <i class="fas fa-store store-icon"></i>

        <span class="font-weight-bold"><?= $row['store_name']; ?></span>

    </td>

    <!-- DATE -->

    <td>

        <i class="far fa-calendar-alt mr-1 text-muted"></i>

        <?= date(
            'd-m-Y',
            strtotime($row['audit_date'])
        ); ?>

    </td>

    <!-- AUDITOR -->
 <?php if (strtolower($_SESSION['user_category']) === 'audit admin'): ?>
    <td>

        <i class="far fa-user mr-1 text-muted"></i>

        <?= $rm_name; ?>

    </td>
 <?php endif; ?>
    <!-- CATEGORY -->

    <td>

        <div class="font-weight-bold">

            <?= $row['completed_categories']; ?>

            /

            <?= $row['total_categories']; ?>

        </div>

        <small class="text-muted">

            <?= $row['pending_categories']; ?>

            pending

            ,

            <?= $row['in_progress_categories']; ?>

            in progress

        </small>

    </td>

    <!-- PROGRESS -->

    <td>

        <div class="progress">

            <div class="progress-bar"
                 style="width:<?= $row['progress_percentage']; ?>%">
            </div>

        </div>

        <small>

            <?= $row['progress_percentage']; ?>%

        </small>

    </td>

    <!-- STATUS -->

    <td>

<?php
if($row['status'] == 'Pending')
{
    echo '<span class="badge-status badge-pending">
    Pending
    </span>';
}

if($row['status'] == 'In Progress')
{
    echo '<span class="badge-status badge-progress">
    In Progress
    </span>';
}

if($row['status'] == 'Completed')
{
    echo '<span class="badge-status badge-completed">
    Completed
    </span>';
}

if($row['status'] == 'Approved')
{
    echo '<span class="badge-status badge-approved">
    Approved
    </span>';
}
?>

    </td>

    <!-- CREATED -->

    <td>

        <?= date(
            'd-m-Y h:i A',
            strtotime($row['created_on'])
        ); ?>

    </td>

    <!-- ACTION -->

    <td class="text-right">

        <a href="audit_view.php?id=<?= $row['id']; ?>"
           class="btn btn-sm border" style="background-color:#91171f;color:white; border-radius: 4px;">

            <i class="far fa-eye mr-1"></i>

            View

        </a>

    </td>

</tr>

<?php
}
?>
                </tbody>
            </table>

</main>

<script>

$(document).ready(function(){

    $('#auditTable').DataTable({

        responsive:true,

        pageLength:10,

        ordering:true,

        searching:true,

        lengthMenu:[
            [10,25,50,100],
            [10,25,50,100]
        ],

        language:{
            search:"",
            searchPlaceholder:"Search audits..."
        }

    });

});

</script>

</body>

</html>
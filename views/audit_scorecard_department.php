<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>

    <title>TrackR - Department</title>

    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <!-- <style>
    .main-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }

    .card-header-custom {
        padding: 18px 22px;
        border-bottom: 1px solid #edf0f2;
        background: #fff;
    }

    .card-header-custom h5 {
        margin: 0;
        font-weight: 600;
        color: #111827;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background: #111827;
        color: #fff;
        border: none;
        font-size: 13px;
        letter-spacing: .4px;
        padding: 14px;
        vertical-align: middle;
    }

    .table tbody td {
        padding: 14px;
        vertical-align: middle !important;
        border-color: #edf0f2;
    }

    .table-hover tbody tr:hover {
        background: #f9fafb;
        transition: 0.2s;
    }

    .badge-total {
        background: #111827;
        color: #fff;
        font-size: 12px;
        padding: 8px 14px;
        border-radius: 30px;
    }

    .action-btn {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
    }

    .action-btn i {
        font-size: 14px;
    }

    .btn-edit {
        border: 1px solid #0d6efd;
        color: #0d6efd;
        background: #fff;
    }

    .btn-edit:hover {
        background: #0d6efd;
        color: #fff;
    }

    .btn-delete {
        border: 1px solid #dc3545;
        color: #dc3545;
        background: #fff;
    }

    .btn-delete:hover {
        background: #dc3545;
        color: #fff;
    }

    .form-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    }

    .nav-tabs .nav-link {
        border-radius: 8px 8px 0 0;
        font-weight: 500;
    }

    .nav-tabs .nav-link.active {
        background: #111827;
        color: #fff;
        border-color: #111827;
    }

    .pageHeading {
        font-weight: 700;
        color: #111827;
    }

    .modal-content {
        border-radius: 14px;
        border: none;
    }

    .modal-header {
        background: #111827;
        color: #fff;
        border: none;
    }

    .modal-header .close {
        color: #fff;
        opacity: 1;
    }

    @media(max-width:768px) {

        .table thead th,
        .table tbody td {
            padding: 10px;
            font-size: 13px;
        }

        .action-btn {
            width: 30px;
            height: 30px;
        }
    }
    </style> -->


    <style>
:root{
    --theme-color:#91171f;
    --theme-hover:#741219;
    --theme-light:#fff5f5;
    --theme-border:#e5c7ca;
}

/* PAGE HEADING */

.pageHeading{
    color:var(--theme-color);
    font-weight:700;
}

/* MAIN CARD */

.main-card{
    background:#fff;
    border-radius:14px;
    box-shadow:0 2px 10px rgba(0,0,0,0.06);
    border:1px solid #eee;
    overflow:hidden;
}

/* CARD HEADER */

.card-header-custom{
    padding:18px 22px;
    border-bottom:1px solid #f1f1f1;
    background:#fff;
}

.card-header-custom h5{
    margin:0;
    font-weight:600;
    color:var(--theme-color);
}

/* TOTAL BADGE */

.badge-total{
    background:var(--theme-color);
    color:#fff;
    font-size:12px;
    padding:8px 14px;
    border-radius:30px;
}

/* NAV TABS */

.nav-tabs .nav-link{
    color:#555;
    font-weight:600;
    border-radius:8px 8px 0 0;
}

.nav-tabs .nav-link.active{
    background:var(--theme-color);
    border-color:var(--theme-color);
    color:#fff;
}

/* TABLE */

.table{
    margin-bottom:0;
}

.table thead th{
    background:var(--theme-color);
    color:#fff;
    border:none;
    font-size:13px;
    letter-spacing:.4px;
    padding:14px;
    vertical-align:middle;
}

.table tbody td{
    padding:14px;
    vertical-align:middle !important;
    border-color:#f1f1f1;
}

.table-hover tbody tr:hover{
    background:var(--theme-light);
    transition:0.2s;
}

/* FORM CARD */

.form-card{
    background:#fff;
    border-radius:14px;
    border:1px solid #eee;
    padding:25px;
    box-shadow:0 2px 10px rgba(0,0,0,0.04);
}

/* BUTTONS */

.btn-theme{
    background:var(--theme-color);
    border:1px solid var(--theme-color);
    color:#fff;
    font-weight:600;
}

.btn-theme:hover{
    background:var(--theme-hover);
    border-color:var(--theme-hover);
    color:#fff;
}

.btn-outline-theme{
    border:1px solid var(--theme-color);
    color:var(--theme-color);
    background:#fff;
}

.btn-outline-theme:hover{
    background:var(--theme-color);
    color:#fff;
}

/* ACTION BUTTON */

.action-btn{
    width:34px;
    height:34px;
    border-radius:8px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    transition:0.2s;
}

.action-btn i{
    font-size:14px;
}

/* EDIT BUTTON */

.btn-edit{
    border:1px solid var(--theme-color);
    color:var(--theme-color);
    background:#fff;
}

.btn-edit:hover{
    background:var(--theme-color);
    color:#fff;
}

/* DELETE BUTTON */

.btn-delete{
    border:1px solid #dc3545;
    color:#dc3545;
    background:#fff;
}

.btn-delete:hover{
    background:#dc3545;
    color:#fff;
}

/* MODAL */

.modal-content{
    border-radius:14px;
    border:none;
}

.modal-header{
    background:var(--theme-color);
    color:#fff;
    border:none;
}

.modal-header .close{
    color:#fff;
    opacity:1;
}

/* INPUT FOCUS */

.form-control:focus{
    border-color:var(--theme-color);
    box-shadow:0 0 0 0.1rem rgba(145,23,31,0.15);
}

/* MOBILE */

@media(max-width:768px){

    .table thead th,
    .table tbody td{
        padding:10px;
        font-size:13px;
    }

    .action-btn{
        width:30px;
        height:30px;
    }
}
</style>

</head>

<body>

    <main role="main"
        class="col-md-9 ml-sm-auto col-lg-10 px-4"
        style="margin-bottom:100px;">

        <!-- PAGE HEADER -->

        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-3">

            <div>

                <h3 class="pageHeading h2 mb-1 text-nowrap ml-0">
                    Functional Area Master
                </h3>

                <small class="text-muted">
                    Manage all functional areas / departments
                </small>

            </div>

        </div>

        <!-- TABS -->

        <ul class="nav nav-tabs nav-justified">

            <li class="nav-item">
                <a class="nav-link"
                    data-toggle="tab"
                    href="#home">

                    <i class="fas fa-plus-circle"></i>
                    Create Data

                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link active"
                    data-toggle="tab"
                    href="#menu1">

                    <i class="fas fa-database"></i>
                    Existing Data

                </a>
            </li>

        </ul>

        <br>

        <div class="tab-content">

            <!-- CREATE SECTION -->

            <div id="home"
                class="tab-pane fade">

                <div class="form-card">

                    <form action="../controllers/departments_add.php"
                        method="post">

                        <div class="form-group row">

                            <label class="col-md-2 col-form-label font-weight-bold">
                                Functional Area Name
                            </label>

                            <div class="col-md-10">

                                <input type="text"
                                    class="form-control"
                                    placeholder="Enter Functional Area Name"
                                    name="name"
                                    id="name"
                                    required>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-2"></div>

                            <div class="col-md-10">

                                <button type="submit"
                                    class="btn btn-block" style="background:var(--theme-color);color:#fff;font-weight:600;">

                                    <i class="fas fa-save"></i>
                                    Submit

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

            <!-- EXISTING DATA -->

            <div id="menu1" class="tab-pane active">

                <?php
                $sql = "SELECT * FROM departments WHERE status='1'";
                $result = mysqli_query($conn, $sql);
                $total_rows = mysqli_num_rows($result);
                ?>

                <div class="main-card">

                    <!-- CARD HEADER -->

                    <div class="card-header-custom d-flex justify-content-between align-items-center">

                        <h5>

                            <i class="fas fa-layer-group text-secondary"></i>
                            Functional Area List

                        </h5>

                        <span class="badge-total">

                            Total :
                            <?= $total_rows; ?>

                        </span>

                    </div>

                    <!-- TABLE -->

                    <div class="table-responsive">

                        <table class="table table-sm table-hover table-bordered"
                            id="example">

                            <thead>

                                <tr>

                                    <th width="5%">#</th>

                                    <th>
                                        Functional Area
                                    </th>

                                    <th width="10%"
                                        class="text-center">

                                        Edit

                                    </th>

                                    <th width="10%"
                                        class="text-center">

                                        Delete

                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php
                                $c = 1;

                                while ($row = mysqli_fetch_array($result)) {

                                    $id     = $row['id'];
                                    $name   = $row['name'];
                                    $status = $row['status'];

                                    $edit_modal_params_string = "'$id','$name','$status'";
                                    $edit_modal_params = 'openModel(' . $edit_modal_params_string . ')';
                                ?>

                                <tr>

                                    <td class="font-weight-bold">

                                        <?= $c++; ?>

                                    </td>

                                    <td>

                                        <div class="font-weight-bold text-dark">

                                            <?= htmlspecialchars($name); ?>

                                        </div>

                                    </td>

                                    <!-- EDIT -->

                                    <td class="text-center">

                                        <button type="button"
                                            class="action-btn btn-edit"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            onclick="<?= $edit_modal_params; ?>">

                                            <i class="fas fa-edit"></i>

                                        </button>

                                    </td>

                                    <!-- DELETE -->

                                    <td class="text-center">

                                        <a href="../controllers/departments_del.php?id=<?= $id; ?>"
                                            class="action-btn btn-delete"
                                            onclick="return confirm('Are you sure want to delete this Functional Area ?')">

                                            <i class="fas fa-trash"></i>

                                        </a>

                                    </td>

                                </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <!-- EDIT MODAL -->

    <div class="modal fade"
        id="myModal">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">

                <!-- MODAL HEADER -->

                <div class="modal-header">

                    <h5 class="modal-title">

                        <i class="fas fa-edit"></i>
                        Functional Area Edit

                    </h5>

                    <button type="button"
                        class="close"
                        data-dismiss="modal">

                        &times;

                    </button>

                </div>

                <!-- MODAL BODY -->

                <div class="modal-body">

                    <form action="../controllers/departments_update.php"
                        method="POST">

                        <input type="hidden"
                            name="id_E"
                            id="id_E">

                        <div class="form-group row">

                            <label class="col-md-3 col-form-label font-weight-bold">

                                Functional Area

                            </label>

                            <div class="col-md-9">

                                <input type="text"
                                    class="form-control"
                                    placeholder="Enter Functional Area"
                                    name="name_E"
                                    id="name_E"
                                    required>

                            </div>

                        </div>

                        <div class="row mt-4">

                            <div class="col-md-3"></div>

                            <div class="col-md-9">

                                <button type="submit"
                                    class="btn btn-dark btn-block">

                                    <i class="fas fa-save"></i>
                                    Update

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

                <!-- MODAL FOOTER -->

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-danger"
                        data-dismiss="modal">

                        Close

                    </button>

                </div>

            </div>

        </div>

    </div>

    <!-- SCRIPT -->

    <script>
    function openModel(id, name, status) {

        $('#id_E').val(id);
        $('#name_E').val(name);

    }
    </script>

    <?php include '../includes/footer.php'; ?>

</body>

</html>
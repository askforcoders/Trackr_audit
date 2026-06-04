<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="icon" type="image/x-icon" href="../../img/fox.svg">

<style>
    /* Sidebar */
    .sidebar {
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        padding: 16px 0 0;
        background-color: #91171F;
        overflow-y: auto;
        width: 250px;
        transition: all .3s ease;
        margin-bottom: 100px;
    }

    /* Mobile hidden sidebar */
    @media(max-width:768px) {
        .sidebar {
            left: -250px;
        }

        .sidebar.active {
            left: 0;
        }
    }

    /* Mobile toggle button */
    /*.menu-toggle {*/
    /*    position: absolute;*/
    /*    top: 1px;*/
    /*    left: 5px;*/
    /*    z-index: 1100;*/
    /*    background: #91171F;*/
    /*    border: none;*/
    /*    color: #fff;*/
    /*    padding: 2px 5px;*/
    /*    font-size: 20px;*/
    /*    border-radius: 4px;*/
    /*    display: none;*/
    /*}*/


    .menu-toggle {
        position: relative;
        /* FIXED (no absolute) */
        /*margin: 10px;*/
        background: #91171F;
        border: none;
        color: #fff;
        /*padding: 5px 8px;*/
        font-size: 20px;
        border-radius: 4px;
        display: none;
    }

    @media(max-width:768px) {
        .menu-toggle {
            display: inline-block;
        }
    }

    /*@media(max-width:768px) {*/
    /*    .menu-toggle {*/
    /*        display: block;*/
    /*    }*/
    /*}*/

    .nav-link {
        color: #fff;
        font-weight: 400;
    }

    .nav-link:hover {
        color: #410B13;
    }

    .logo {
        display: block;
        margin: 0 auto 1rem;
        width: 60%;
        height: auto;
    }

    .pageHeading {
        font-weight: 600;
        color: #91171F;
        font-size: 25px;
        margin-left: 7%;
    }

    /* DataTable Pagination */
    div.dataTables_wrapper div.dataTables_paginate ul.pagination {
        margin: 0;
        white-space: nowrap;
        justify-content: flex-end;
    }

    div.dataTables_wrapper div.dataTables_paginate ul.pagination li.paginate_button a {
        background-color: #dc3545 !important;
        color: white !important;
        border-radius: 5px;
        margin: 0 2px;
        padding: 10px;
    }

    div.dataTables_wrapper div.dataTables_paginate ul.pagination li.paginate_button.current a {
        background-color: #91171f !important;
        color: white !important;
    }

    div.dataTables_wrapper div.dataTables_paginate ul.pagination li.paginate_button a:hover {
        background-color: #91171f !important;
        color: white !important;
    }

    /* Tabs */
    .nav-tabs .nav-link {
        background-color: #fff;
        color: #454545;
        border-radius: 5px 5px 0 0;
        margin-right: 5px;
    }

    .nav-tabs .nav-link:hover {
        background-color: #e9ecef;
        color: #454545;
    }

    .nav-tabs .nav-link.active {
        background-color: #dc3545 !important;
        color: white !important;
    }

    /* Input focus */
    input:focus,
    textarea:focus,
    select:focus {
        outline: none;
        border-color: #454545 !important;
        box-shadow: 0 0 5px rgba(69, 69, 69, .5) !important;
    }

    body {
        background-color: rgb(255, 251, 251);
    }

    /* Clock */
    .clock-container {
        text-align: center;
        color: #fff;
        padding: 10px 0;
    }

    .digital-clock {
        font-size: 44px;
        margin-bottom: 5px;
    }

    .date-display {
        font-size: 14px;
    }
</style>


</head>

<body>

    <!-- Mobile Menu Button -->
    <!--<button class="menu-toggle" onclick="toggleSidebar()">-->
    <!--    <i class="fas fa-bars"></i>-->
    <!--</button>-->


    <div class="container-fluid">
        <div class="row">

            <nav class="sidebar" style="margin-buttom:50px;">

                <div class="sidebar-sticky">

                    <img src="../img/logo.svg" alt="Logo" class="logo">

                    <hr>

                    <div class="clock-container">
                        <div class="digital-clock" id="digitalClock"></div>
                        <div class="date-display" id="dateDisplay"></div>
                    </div>

                    <div>
                        <center><b style="color:#fff;">Audit Portal</b></center>
                    </div>

                    <hr>

                    <ul class="nav flex-column">

                        <?php if ($_SESSION['user_category'] == 'Auditor'): ?>

                            <li class="nav-item">
                                <a class="nav-link" href="auditor_dashboard.php">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            </li>

                        <?php endif; ?>


                        <?php if ($_SESSION['user_category'] == 'Audit Admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="user_management.php">
                                    <i class="fas fa-user"></i> Users Managment
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="departments.php">
                                    <i class="fas fa-sitemap"></i> Departments
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="audit_parameters.php">
                                    <i class="fas fa-clipboard-list"></i> Audit Parameters
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="audit_servey_setting.php">
                                    <i class="fas fa-tasks"></i> Audit Servey Assignment
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="all_setting.php">
                                    <i class="fas fa-tasks"></i> Admin All Setting
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">

                            <a class="nav-link d-flex justify-content-between align-items-center"
                                href="javascript:void(0);" onclick="toggleAuditMenu()">

                                <span>
                                    <i class="fas fa-poll"></i> Audit Scorecard
                                </span>

                                <i class="fas fa-chevron-down" id="auditArrow"></i>
                            </a>

                            <!-- Sub Menu -->
                            <div id="auditMenu" style="display:none; padding-left:15px;">

                                <a class="nav-link" href="cash_count.php">
                                    <i class="fas fa-clipboard-check"></i>Cash Count
                                </a>
                                <a class="nav-link" href="physical_count.php">
                                    <i class="fas fa-clipboard-check"></i> Physical Count
                                </a>

                                <a class="nav-link" href="fascia_count.php">
                                    <i class="fas fa-calculator"></i> Fascia Count
                                </a>

                                <a class="nav-link" href="register_audit.php">
                                    <i class="fas fa-cash-register"></i> Registers
                                </a>

                                <a class="nav-link" href="power_factor_ratio.php">
                                    <i class="fas fa-bolt"></i> Power Factor
                                </a>

                                <a class="nav-link" href="sensor_tag_affixation.php">
                                    <i class="fas fa-tags"></i> Sensormatic Tags
                                </a>

                                <a class="nav-link" href="non_barcoded_item.php">
                                    <i class="fas fa-barcode"></i> Non-barcoded Item
                                </a>

                            </div>

                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="audit_store_view.php">
                                <i class="fas fa-poll"></i> Audit Survey
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>


                    </ul>

                </div>
            </nav>


            <!-- Employee Modal -->

            <div class="modal fade" id="employeeModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <div class="modal-body">

                            <form id="employeeForm">

                                <div class="form-group">
                                    <label>Employee Code</label>
                                    <input type="text" class="form-control emp_code" id="employeeCode"
                                        name="employeeCode" autocomplete="off" required>

                                    <input type="hidden" id="store_id_for_action" name="store_id_for_action">
                                </div>

                                <input type="hidden" id="registerFileId" name="registerFileId">
                                <input type="hidden" id="registerFile" name="registerFile">

                                <button type="button" class="btn btn-primary btn-block btn-sm"
                                    style="background-color:#CD5D67;color:#fff;" onclick="validateEmployeeCode_nav()">
                                    Submit
                                </button>

                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <script>

        /* Sidebar Toggle */

        function toggleSidebar() {
            document.querySelector(".sidebar").classList.toggle("active");
        }


        /* Clock */

        document.addEventListener('DOMContentLoaded', function () {
            updateClockAndDate();
            setInterval(updateClockAndDate, 1000);
        });

        function updateClockAndDate() {

            const now = new Date();

            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');

            const timeString = `${hours}:${minutes}:${seconds}`;

            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };

            const dateString = now.toLocaleDateString(undefined, options);

            document.getElementById('digitalClock').textContent = timeString;
            document.getElementById('dateDisplay').textContent = dateString;

        }


        /* Employee Validation */

        function showEmployeeModal(registerFileName, registerFileId, store_id) {

            $('#registerFile').val(registerFileName);
            $('#registerFileId').val(registerFileId);
            $('#store_id_for_action').val(store_id);

            $('#employeeModal').modal('show');

        }


        function validateEmployeeCode_nav() {

            const employeeCode = $('#employeeCode').val();
            const registerFileId = $('#registerFileId').val();
            const registerFile = $('#registerFile').val();
            const store_id = $('#store_id_for_action').val();

            if (employeeCode === '') {
                alert('Employee code is required.');
                return;
            }

            $.ajax({
                url: '../controllers/ajax/validate_employee.php',
                type: 'POST',
                data: {
                    employeeCode,
                    registerFileId,
                    store_id,
                    action: "view"
                },

                success: function (response) {

                    if (response == 1) {
                        window.location.href = registerFile;
                    } else {
                        $('#employeeModal').modal('hide');
                        alert('Employee code does not exist.');
                    }

                }

            });

        }


        /* Disable back */

        history.pushState(null, null, window.location.href);

        window.addEventListener('popstate', function () {
            history.pushState(null, null, window.location.href);
        });


        document.getElementById('employeeForm').addEventListener('keydown', function (event) {

            if (event.key === 'Enter') {
                event.preventDefault();
                validateEmployeeCode_nav();
            }

        });

    </script>

    <script>
        function toggleAuditMenu() {

            const menu = document.getElementById('auditMenu');
            const arrow = document.getElementById('auditArrow');

            if (menu.style.display === 'none') {

                menu.style.display = 'block';
                arrow.classList.remove('fa-chevron-down');
                arrow.classList.add('fa-chevron-up');

            } else {

                menu.style.display = 'none';
                arrow.classList.remove('fa-chevron-up');
                arrow.classList.add('fa-chevron-down');
            }
        }
    </script>
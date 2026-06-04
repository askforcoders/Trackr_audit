<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="icon" type="image/x-icon" href="../../img/fox.svg">
<style>
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 250px;
    height: 100vh;
    background: #91171F;
    padding: 15px;
    overflow-y: auto;
    z-index: 1000;
    transition: 0.3s;
}

.nav-link {
    color: #fff;
}

.logo {
    width: 60%;
    display: block;
    margin: auto;
}

/* MOBILE */
@media (max-width: 768px) {
    .sidebar {
        left: -250px;
    }

    .sidebar.active {
        left: 0;
    }
}




/*    .sidebar {*/
/*        height: 100vh;*/
/*        position: fixed;*/
/*        top: 0;*/
/*        left: 0;*/
/*        z-index: 1000;*/
/*        padding: 16px 0 0;*/
/*        box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);*/
/*        background-color: #91171F;*/
/*        overflow-y: scroll;*/
/*    }*/

/*    .nav-link {*/
/*        color: #fff;*/
/*        font-weight: 400;*/
/*    }*/

/*    .nav-link:hover {*/
/*        color: #410B13;*/
/*    }*/

/*    .logo {*/
/*        display: block;*/
/*        margin: 0 auto 1rem;*/
/*        width: 60%;*/
/*        height: auto;*/
/*    }*/

/*    .pageHeading {*/
/*        font-weight: 600;*/
/*        color: #91171F;*/
/*    }*/
    
    
    
/*    #sidebarMenu {*/
/*    transition: all 0.3s;*/
/*}*/

/*@media (max-width: 768px) {*/
/*    #sidebarMenu {*/
/*        position: fixed;*/
/*        left: -250px;*/
/*        width: 250px;*/
/*    }*/

/*    #sidebarMenu.show {*/
/*        left: 0;*/
/*    }*/
/*}*/


</style>



<style>
    /* Specific styles for pagination buttons */
    div.dataTables_wrapper div.dataTables_paginate ul.pagination {
        margin: 0;
        white-space: nowrap;
        justify-content: flex-end;
    }

    /* Normal pagination buttons */
    div.dataTables_wrapper div.dataTables_paginate ul.pagination li.paginate_button a {
        background-color: #dc3545 !important;
        /* Blue background */
        color: white !important;
        /* White text */
        border-radius: 5px;
        margin: 0 2px;
        padding: 10px;
        text-decoration: none;
    }

    /* Active pagination button */
    div.dataTables_wrapper div.dataTables_paginate ul.pagination li.paginate_button.current a {
        background-color: #91171f !important;
        /* Green background for active page */
        color: white !important;
    }

    /* Hover effect on pagination buttons */
    div.dataTables_wrapper div.dataTables_paginate ul.pagination li.paginate_button a:hover {
        background-color: #91171f !important;
        /* Darker blue on hover */
        color: white !important;
    }
</style>




<style>
    /* Normal tab (inactive) color */
    .nav-tabs .nav-link {
        background-color: #fff;
        /* Light grey background */
        color: #454545;
        /* Blue text */
        border-radius: 5px 5px 0 0;
        margin-right: 5px;
    }

    /* Hover effect for inactive tabs */
    .nav-tabs .nav-link:hover {
        background-color: #e9ecef;
        /* Slightly darker grey */
        color: #454545;
        /* Darker blue text */
    }

    /* Active tab heading */
    .nav-tabs .nav-link.active {
        background-color: #dc3545 !important;
        /* Green background for active tab */
        color: white !important;
        /* White text */
    }
    
    #sidebarMenu {
    min-height: 100vh;
}
</style>


<style>
    /* Change the border color when input is focused */
    input:focus,
    textarea:focus,
    select:focus {
        outline: none;
        /* Remove default outline */
        border-color: #454545 !important;
        /* Green border */
        box-shadow: 0 0 5px rgba(69, 69, 69, 0.5) !important;
        /* Green shadow effect */
    }


    body {
        background-color: rgb(255, 251, 251);
    }
</style>





</head>

<body style="">
    <div class="container-fluid">
        <div class="row">
            
            
            
            
            
 <nav id="sidebarMenu" class="sidebar">
    <div class="sidebar-sticky">

        <img src="../img/logo.svg" class="logo">

        <hr>

        <div class="clock-container">
            <div class="digital-clock" id="digitalClock"></div>
            <div class="date-display" id="dateDisplay"></div>
        </div>

        <hr>

        <center><b style="color:#fff;">Audit Portal</b></center>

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
                <li class="nav-item"><a class="nav-link" href="user_management.php"><i class="fas fa-user"></i> Users</a></li>
                <li class="nav-item"><a class="nav-link" href="departments.php"><i class="fas fa-sitemap"></i> Departments</a></li>
                <li class="nav-item"><a class="nav-link" href="audit_parameters.php"><i class="fas fa-clipboard-list"></i> Parameters</a></li>
                <li class="nav-item"><a class="nav-link" href="audit_servey_setting.php"><i class="fas fa-tasks"></i> Assignment</a></li>
            <?php endif; ?>

            <li class="nav-item"><a class="nav-link" href="audit_store_view.php"><i class="fas fa-poll"></i> Audit Survey</a></li>

            <li class="nav-item">
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>

    </div>
</nav>
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
<!--            <nav id="sidebarMenu" class="col-md-2 d-none d-md-block sidebar collapse">-->
<!--                <div class="sidebar-sticky">-->



<!--                    <img src="../img/logo.svg" alt="Logo" class="logo">-->






<!--                    <style>-->
<!--                        .clock-container {-->
<!--                            text-align: center;-->
<!--                            color: #fff-->
<!--                            padding: 10px 0;-->
<!--                        }-->

<!--                        .digital-clock {-->
<!--                            font-size: 44px;-->
<!--                            margin-bottom: 5px;-->
<!--                        }-->

<!--                        .date-display {-->
<!--                            font-size: 14px;-->
<!--                        }-->
<!--                    </style>-->



<!--                    <hr>-->
<!--                    <div class="clock-container">-->
<!--                        <div class="digital-clock" id="digitalClock"></div>-->
<!--                        <div class="date-display" id="dateDisplay"></div>-->
<!--                    </div>





<!--                    <div>-->
<!--                        <center><b style="color:#fff;">Audit Portal </b></center>-->
<!--                    </div>-->







<!--                    <hr>-->
<!--                    <script>-->
<!--                        document.addEventListener('DOMContentLoaded', (event) => {-->

<!--                            updateClockAndDate();-->
<!--                            setInterval(updateClockAndDate, 1000);-->
<!--                        });-->

<!--                        function updateClockAndDate() {-->
<!--                            const now = new Date();-->
<!--                            const hours = String(now.getHours()).padStart(2, '0');-->
<!--                            const minutes = String(now.getMinutes()).padStart(2, '0');-->
<!--                            const seconds = String(now.getSeconds()).padStart(2, '0');-->
<!--                            const timeString = `${hours}:${minutes}:${seconds}`;-->
<!--                            const options = {-->
<!--                                weekday: 'long',-->
<!--                                year: 'numeric',-->
<!--                                month: 'long',-->
<!--                                day: 'numeric'-->
<!--                            };-->
<!--                            const dateString = now.toLocaleDateString(undefined, options);-->

<!--                            document.getElementById('digitalClock').textContent = timeString;-->
<!--                            document.getElementById('dateDisplay').textContent = dateString;-->
<!--                        }-->
<!--                    </script>-->





























<!-- <ul class="nav flex-column">-->
                          <!--   <li class="nav-item">
<!--                                <a class="nav-link active" href="dashboard.php">-->
<!--                                    <i class="fas fa-tachometer-alt"></i> Dashboard-->
<!--                                </a>-->
<!--                            </li>                       -->



<!--<ul class="nav flex-column">-->
<!--    <li class="nav-item">-->
<!--        <a class="nav-link" href="departments.php">-->
<!--            <i class="fas fa-building"></i>   Departments-->
<!--        </a>-->
<!--    </li>-->
<!--    <li class="nav-item">-->
<!--        <a class="nav-link" href="audit_parameters.php">-->
<!--            <i class="fas fa-sliders-h"></i> Audit Parameters-->
<!--        </a>-->
<!--    </li>-->
<!--    <li class="nav-item">-->
<!--        <a class="nav-link" href="audit_reports.php">-->
<!--            <i class="fas fa-poll"></i>   Audit Survey-->
<!--        </a>-->
<!--    </li>-->
<!--</ul> -->


 <!-- Auditor specific -->
<!--            <?php if ($_SESSION['user_category'] == 'Auditor'): ?>-->
<!--                  <li class="nav-item"><a class="nav-link" href="auditor_dashboard.php"><i class="fas fa-tachometer-alt"></i>&nbspDashboard</a></li>-->

    
               
<!--            <?php endif; ?>-->


            <!-- Admin specific -->
<!--            <?php if ($_SESSION['user_category'] == 'Audit Admin'): ?>-->
<!--                  <li class="nav-item"><a class="nav-link" href="user_management.php"><i class="fas fa-user"></i>&nbsp Users Managment</a></li>-->
<!--                <li class="nav-item"><a class="nav-link" href="departments.php"><i class="fas fa-sitemap"></i>&nbsp Departments</a></li>-->
<!--                <li class="nav-item"><a class="nav-link" href="audit_parameters.php"><i class="fas fas fa-clipboard-list"></i>&nbsp Audit Parameters</a></li>-->
<!--                  <li class="nav-item"><a class="nav-link" href="audit_servey_setting.php"><i class="fas fa-tasks"></i>&nbsp Audit Servey Assignment </a></li>-->
                <!--<li class="nav-item"><a class="nav-link" href="reports.php"><i class="fas fas fa-chart-line"></i>&nbsp Reports</a></li>-->
<!--            <?php endif; ?>-->


<!-- <li class="nav-item"><a class="nav-link" href="audit_store_view.php"><i class="fas fa-poll"></i>&nbsp Audit Survey</a></li>-->
 
 
<!--                        <li class="nav-item">-->
<!--                            <a class="nav-link" href="logout.php">-->
<!--                                <i class="fas fa-sign-out-alt"></i>&nbsp Logout-->
<!--                            </a>-->
<!--                        </li>-->
<!--                    </ul>-->
<!--                </div>-->
<!--            </nav>-->
            <!-- Rest of your content -->

            <!-- Modal -->
            <div class="modal fade" id="employeeModal" tabindex="-1" role="dialog" aria-labelledby="employeeModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <!-- <div class="modal-header">
                            <h5 class="modal-title" id="employeeModalLabel">Enter Employee Code</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div> -->
                        <div class="modal-body">
                            <form id="employeeForm">
                                <div class="form-group">
                                    <label for="employeeCode">Employee Code</label>
                                    <input type="text" class="form-control emp_code" id="employeeCode"
                                        name="employeeCode" autocomplete="off" required>
                                    <input type="hidden" class="form-control" id="store_id_for_action"
                                        name="store_id_for_action">
                                </div>
                                <input type="hidden" id="registerFileId" name="registerFileId">
                                <input type="hidden" id="registerFile" name="registerFile">
                                <button type="button" class="btn btn-primary btn-block btn-sm"
                                    style="background-color: #CD5D67; color:#fff;"
                                    onclick="validateEmployeeCode_nav()">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            <script>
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
                    const action = "view";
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
                            action,
                            store_id
                        },
                        success: function (response) {

                            // alert(response);
                            if (response == 1) {
                                window.location.href = registerFile;
                            } else {

                                $('#emp_code').empty();
                                $('#employeeModal').modal('hide');
                                alert('Employee code does not exist.');
                            }
                        },
                        error: function (xhr, status, error) {
                            alert('An error occurred: ' + error);
                        }
                    });
                }


                // Push an initial dummy state to the history stack
                history.pushState(null, null, window.location.href);

                // Disable back and forward navigation
                window.addEventListener('popstate', function (event) {
                    history.pushState(null, null, window.location.href);
                });


                document.getElementById('employeeForm').addEventListener('keydown', function (event) {
                    if (event.key === 'Enter') {
                        event.preventDefault(); // Prevent the default form submission
                        validateEmployeeCode_nav(); // Call your custom function
                    }
                });






            </script>
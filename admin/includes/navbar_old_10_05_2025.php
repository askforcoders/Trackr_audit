<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
.sidebar {
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;
    padding: 16px 0 0;
    box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
    background-color: #91171F;
    overflow-y: scroll;
}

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
}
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
</style>





</head>

<body style="background-color:#faf0f1;">
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block sidebar">
                <div class="sidebar-sticky">
                    <img src="../img/logo.svg" alt="Logo" class="logo">
                    <!-- <center><b><h3>eRegister</h3></b></center> -->






                    <style>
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



                    <hr>
                    <div class="clock-container">
                        <div class="digital-clock" id="digitalClock"></div>
                        <div class="date-display" id="dateDisplay"></div>
                    </div>







                    <div>
                        <center><b style="color:#fff;"><?php echo $account_holder_name;?> </b></center>
                    </div>







                    <hr>
                    <script>
                    document.addEventListener('DOMContentLoaded', (event) => {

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
                    </script>





























                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>







                        <!-- <a class="nav-link" data-toggle="collapse" href="#alterationSubmenu" role="button"
                            aria-expanded="false" aria-controls="alterationSubmenu">
                            <i class="fa-regular fa-window-maximize"></i>


                            All Registers
                        </a>
                        <div class="collapse" id="alterationSubmenu">
                            <ul class="nav flex-column ml-3">


                                <?php

$sql="SELECT * FROM `registers` WHERE  `status`='1'";
$res=mysqli_query($conn,$sql);
while($row=mysqli_fetch_array($res)){
$registerFileId=$row['id'];
$register_name=$row['register_name'];
$register_file_path=$row['file_name'];
$register_icon=$row['icon'];



                        echo '<li class="nav-item">
        <a class="nav-link" href="' . htmlspecialchars($register_file_path, ENT_QUOTES, 'UTF-8') . '">
            <i class="' . htmlspecialchars($register_icon, ENT_QUOTES, 'UTF-8') . '"></i> 
            ' . htmlspecialchars($register_name, ENT_QUOTES, 'UTF-8') . '
        </a>
      </li>';




}
                    ?>


                            </ul>
                        </div> -->


                        <li class="nav-item">
                            <a class="nav-link" href="employee_management.php">
                                <i class="fa-solid fa-user-gear"></i>
                                
                                Employee Management 
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="alteration_report.php">
                                <i class="fa-solid fa-cut"></i>
                                Alteration Report 
                            </a>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link" href="footfall_report.php">
                                <i class="fa-solid fa-shoe-prints"></i>
                                Footfall Report
                            </a>
                        </li> 

                        <li class="nav-item">
                            <a class="nav-link" href="electricity_report.php">
                                <i class="fa-solid fa-bolt"></i>
                                Electricity Report
                            </a>
                        </li> 

                        <li class="nav-item">
                            <a class="nav-link" href="generator_report.php">
                                <i class="fa-solid fa-oil-can"></i>
                                Generator Report
                            </a>
                        </li> 

                        <li class="nav-item">
                            <a class="nav-link" href="global_count_report.php">
                                <i class="fa-solid fa-oil-can"></i>
                                Global Count Report
                            </a>
                        </li> 

                        <li class="nav-item">
                            <a class="nav-link" href="pi_setting.php">
                                <i class="fa-solid fa-oil-can"></i>
                                PI Setting
                            </a>
                        </li> 

                        <li class="nav-item">
                            <a class="nav-link" href="pi_report.php">
                                <i class="fa-solid fa-oil-can"></i>
                                PI Report
                            </a>
                        </li> 

                        <li class="nav-item">
                            <a class="nav-link" href="store_new.php">
                                <i class="fa-solid fa-store"></i>
                                Store Management
                            </a>
                        </li> 

                        <li class="nav-item">
                            <a class="nav-link" href="user_management.php">
                                <i class="fa-solid fa-store"></i>
                                User Management
                            </a>
                        </li> 

                        <li class="nav-item">
                            <a class="nav-link" href="login_history.php">
                                <i class="fa-solid fa-store"></i>
                                Login History
                            </a>
                        </li> 

                        <li class="nav-item">
                            <a class="nav-link" href="report.php">
                            <i class="fa-solid fa-chart-bar"></i>
                                Report
                            </a>
                        </li> 
                        
                        <li class="nav-item">
                            <a class="nav-link" href="register_toggle.php">
                                <i class="fa-solid fa-sliders"></i>
                                Register Toggle
                            </a>
                        </li> 


                        <li class="nav-item">
                            <a class="nav-link" onclick="confirmLogout()">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>



<script>
            // Logout confirmation function
function confirmLogout() {
    Swal.fire({
        title: 'Are you sure?',
        text: "You will be logged out from the system.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#91171f',
        cancelButtonColor: '#9FA6B2',
        confirmButtonText: 'Yes, Logout',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirect to logout page
            window.location.href = 'logout.php'; 
        }
    });
}

            </script>
           
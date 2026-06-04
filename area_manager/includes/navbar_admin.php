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

        .pageHeading{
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
            background-color: #dc3545 !important; /* Blue background */
            color: white !important; /* White text */
            border-radius: 5px;
            margin: 0 2px;
            padding: 10px ;
            text-decoration: none;
        }

        /* Active pagination button */
        div.dataTables_wrapper div.dataTables_paginate ul.pagination li.paginate_button.current a {
            background-color: #91171f !important; /* Green background for active page */
            color: white !important;
        }

        /* Hover effect on pagination buttons */
        div.dataTables_wrapper div.dataTables_paginate ul.pagination li.paginate_button a:hover {
            background-color: #91171f  !important; /* Darker blue on hover */
            color: white !important;
        }
    </style>




<style>
        /* Normal tab (inactive) color */
        .nav-tabs .nav-link {
            background-color: #fff; /* Light grey background */
            color: #454545; /* Blue text */
            border-radius: 5px 5px 0 0;
            margin-right: 5px;
        }

        /* Hover effect for inactive tabs */
        .nav-tabs .nav-link:hover {
            background-color: #e9ecef; /* Slightly darker grey */
            color: #454545; /* Darker blue text */
        }

        /* Active tab heading */
        .nav-tabs .nav-link.active {
            background-color: #dc3545 !important; /* Green background for active tab */
            color: white !important; /* White text */
        }
    </style>


<style>
        /* Change the border color when input is focused */
        input:focus, textarea:focus, select:focus {
            outline: none; /* Remove default outline */
            border-color: #454545 !important; /* Green border */
            box-shadow: 0 0 5px rgba(69, 69, 69, 0.5) !important;  /* Green shadow effect */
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
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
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
                     






                        <a class="nav-link" data-toggle="collapse" href="#alterationSubmenu" role="button" aria-expanded="false" aria-controls="alterationSubmenu">
           <i class="fa-regular fa-window-maximize"></i>
                    
                    
                    All Registers
                </a>
                <div class="collapse" id="alterationSubmenu">
                    <ul class="nav flex-column ml-3">
                       

                        <li class="nav-item">
                            <a class="nav-link" href="alteration.php">
                                <i class="fas fa-edit"></i> Alteration Register
                            </a>
                        </li>
                
                        <li class="nav-item">
                            <a class="nav-link" href="footfall.php">
                                <i class="fas fa-walking"></i> Footfall Register
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="exchange.php">
                                <i class="fas fa-exchange-alt"></i> Exchange Register
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="power.php">
                                <i class="fas fa-bolt"></i> Power
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="grc.php">
                                <i class="fas fa-file-alt"></i> GRC
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="local_procurement.php">
                                <i class="fas fa-shopping-cart"></i> Local Procurement Register
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="key_movement.php">
                                <i class="fas fa-key"></i> Key Movement
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="lost_found.php">
                                <i class="fas fa-search"></i> Lost & Found
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="scrap.php">
                                <i class="fas fa-recycle"></i> Scrap
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="hk_attendance.php">
                                <i class="fas fa-user-check"></i> HK Attendance
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="visitor_register.php">
                                <i class="fas fa-user-friends"></i> Visitor Register
                            </a>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link" href="fuel.php">
                            <i class="fa-solid fa-gas-pump"></i>
                            
                            Fuel
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="grt.php">
                            <i class="fa-solid fa-receipt"></i>
                                 GRT 
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="sg_attendance.php">
                            <i class="fas fa-user-check"></i> SG Attendance
                            </a>
                        </li>




                    </ul>
                </div>

                <li class="nav-item">
                            <a class="nav-link" href="users.php">
                                <i class="fa-regular fa-user"></i> Users
                            </a>
                        </li>
                        <!-- <a class="nav-link" href="register_mappings.php">
                        <i class="fa-regular fa-hand-point-up"></i>
                        
                       Access Control
                            </a> -->


                            <a class="nav-link" href="store_user.php">
                        <i class="fa-regular fa-hand-point-up"></i>
                        
                       Store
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
            <!-- Rest of your content -->


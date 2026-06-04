<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="icon" type="image/x-icon" href="../../img/fox.svg">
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


/* Remove any background color from the navbar */
.navbar {
    background-color: transparent !important; /* No background */
    border: none;
    box-shadow: none;
    margin-top:10px;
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


<style>
/* Remove navbar background */
.no-bg-navbar {
    background-color: transparent !important;
    border: none !important;
    box-shadow: none !important;
    padding: 0.5rem 1rem;
}

/* Custom toggle button box (border same color as lines) */
/* .custom-toggler {
    border: 2px solid #91171F;   
    border-radius: 5px;
    padding: 5px 8px;
    background-color: transparent !important;
} */

/* Hamburger lines (fully 91171F color) */
.custom-toggler-icon {
    display: block;
    width: 22px;
    height: 2px;
    padding-top: 2px;
    background-color: #91171F; 
    position: relative;
}

.custom-toggler-icon::before,
.custom-toggler-icon::after {
    content: '';
    display: block;
    width: 22px;
    height: 2px;
    background-color: #91171F;  /* Line color */
    position: absolute;
    left: 0;
}

.custom-toggler-icon::before {
    top: -8px;
}

.custom-toggler-icon::after {
    top: 8px;
}
</style>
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


</head>

<body style="background-color:#faf0f1;">
    <div class="container-fluid">
        <div class="row">

<!-- ?? Mobile Toggle Button (no color change) -->
        <nav class="navbar d-md-none no-bg-navbar">
    <button class="navbar-toggler custom-toggler" type="button" data-toggle="collapse" data-target="#sidebarMenu"
        aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="custom-toggler-icon"></span>
    </button>
</nav>

<div class="collapse d-md-block col-md-2 sidebar" id="sidebarMenu">
                <div class="sidebar-sticky">

                <!-- <img src="../../img/fox.svg" height="50" alt="Logo" class=""> -->


                    <img src="../img/logo.svg" alt="Logo" class="logo">
                    <!-- <center><b><h3>eRegister</h3></b></center> -->






               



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


  <li class="nav-item">
                            <a class="nav-link" href="footfall.php">
                                <!-- <i class="fas fa-sign-out-alt"></i>  -->
                                <i class="fas fa-walking"></i> Footfall 
                            </a>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link" href="hk_attendance.php">
                                
                                <i class="fa-solid fa-chess-king"> </i>
                                HK & Attendance 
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
            </div>
            </div>

      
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
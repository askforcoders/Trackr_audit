<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - HK & SG Attendance</title>
    <?php include '../includes/functions.php'; ?>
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

        input[type="text"],
        input[type="date"],
        input[type="number"],
        select {
            padding: 10px;
            /* width: 300px; Fixed width for consistency */
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            height: 45px;
            /* Fixed height to ensure consistent size */
            box-sizing: border-box;
            /* Ensures padding doesn't affect size */
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }

        .digit-info {
            font-size: 14px;
            color: #555;
            margin-top: 5px;
        }
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">HK & SG Attendance</h1>
        </div>

                <br>


                <?php

                $sql = "SELECT * FROM housekeeping_records WHERE `store_id`='$current_store_id' AND `status`='3' ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);
                ?>
                <table class="table table-striped table-sm">
                    <thead>
                        <th>#</th>
                        <th>Entry Date</th>
                        <th>House Keeper Name</th>
                        <th>Aadhar NO</th>
                        <th>Designation</th>
                        <th>Agency Name</th>
                        <th>Valuable</th>
                        <th>Duty InTime</th>

                        <th>Duty OutTime</th>
                        <th>Working Hours</th>
                        <th>S1</th>
                        <th>S2</th>
                        <th>Varified By(S3)</th>
                    </thead>
                    <tbody>
                        <?php
                        $c = 0;
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $c++;
                                // $key_movement_id=$row["id"];
                        


                                $total_hour = calculateTotalTime($row['duty_in_time'], $row['duty_out_time']);
                                echo "<tr>";
                                echo "<td>" . $c . "</td>";
                                echo "<td>" . date('d-m-Y', strtotime($row['hk_date'])) . "</td>";
                                echo "<td>" . $row['housekeeper_name'] . "</td>";
                                echo "<td>" . $row['aadhar_no'] . "</td>";
                                echo "<td>" . $row['designation'] . "</td>";
                                echo "<td>" . $row['agency_name'] . "</td>";
                                echo "<td>" . $row['valuable'] . "</td>";
                                echo "<td>" . date('H:i', strtotime($row['duty_in_time'])) . "</td>";

                                echo "<td>" . date('H:i', strtotime($row['duty_out_time'])) . "</td>";
                                echo "<td>" . $total_hour . "</td>";
                                echo "<td>" . $row['s1'] . "</td>";
                                echo "<td>" . $row['s2'] . "</td>";
                                echo "<td>" . $row['s3'] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='12' class='text-center'>No records found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
      







































































































        </div>
    </main>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
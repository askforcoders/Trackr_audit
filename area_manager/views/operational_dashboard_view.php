<?php
include '../includes/check.php';
include '../includes/functions.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Operation Dashboard</title>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        .card {
            border: 2px solid #6e3035;
            border-radius: 5px;
            background-color: white;
            height: 85vh;
            overflow: hidden;
        }
/* 
        .scroll-wrapper {
            position: relative;
            height: 100%;
            width: 100%;
        } */

        .scroll-section {
            overflow-x: auto;
            overflow-y: auto;
            white-space: nowrap;
            height: 100%;
            scroll-behavior: smooth;
            padding: 30px;
        }

        /* .card-track {
            display: flex;
            gap: 20px;
            align-items: flex-start;
        } */

        /* .report-card {
            flex: 0 0 auto;
            width: 300px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(255, 64, 64, 0.1);
            text-align: center;
            padding: 20px 10px;
            transition: box-shadow 0.2s;
            max-height: 440px;
        } */


           .report-card {
            flex: 0 0 auto;
            width: 300px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(255, 64, 64, 0.1);
            text-align: center;
            padding: 20px 10px;
            transition: box-shadow 0.2s;
            max-height: 850px;
            overflow-y: auto;
        }

        .report-card img {
            width: 80px;
            height: 80px;
        }

        .report-card h4 {
            margin: 10px 0 5px;
            font-size: 20px;
            color: #000;
        }

        .report-card p {
            font-size: 14px;
            margin: 5px 0;
            font-weight: bold;
            color: #333;
        }

        .table-container {
            margin-top: 20px;
        }

        .headaer {
            margin-top: 10px;
            margin-left: 18%;
            color: #CD5D67;
        }

        a.card-link {
            text-decoration: none;
            color: inherit;
        }


        .fixed-ytd {
            margin-top: 30px;
    width: 28   0px;
    flex: 0 0 auto;
    background: #fff;
    /* padding: 10px; */
    border-right: 2px solid #ddd;
    height: 100%;
    overflow-y: auto;
    overflow-x: auto;
}

.scroll-wrapper {
    overflow-x: auto;
    overflow-y: hidden;
    white-space: nowrap;
    height: 100%;
}

.card-track {
    display: flex;
    gap: 20px;
}

    </style>
</head>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Operation Dashboard</h1>
        </div>


       <div class="card d-flex flex-row">
            <!-- Fixed YTD Column -->
            <div class="fixed-ytd">
                <?php
               $ytdQuery = "SELECT * FROM operation_dashboard WHERE status = 1 AND (ytd = 1 OR ytd = '1') LIMIT 1";
                $ytdResult = mysqli_query($conn, $ytdQuery);
                if ($ytdRow = mysqli_fetch_assoc($ytdResult)) {
                    $month = $ytdRow['month'];
                    $year = $ytdRow['year'];
                    $remark = html_entity_decode($ytdRow['remark']);
                    $link = $ytdRow['link'];
                    $total = $ytdRow['total'];

                    $zoneQuery = "SELECT * FROM operation_dashboard WHERE status = 1 AND ytd = '1'  AND month = '$month' AND year = '$year'";
                    $zoneResult = mysqli_query($conn, $zoneQuery);

                    echo '<div class="report-card shadow">';
                    echo "<a href='" . htmlspecialchars($link) . "' target='_blank' class='card-link'>";
                    echo '<img src="../../store/img/statistics.png" alt="Statistics Image" />';
                    echo "<h4><b>YTD</b></h4>";
                    echo "<p>$remark</p>";
                    echo '<div class="table-container">';
                    echo '<table class="table table-bordered table-sm shadow">';
                    echo '<tr><th>Zone</th><th>%</th></tr>';

                    while ($zoneRow = mysqli_fetch_assoc($zoneResult)) {
                        echo "<tr><td>{$zoneRow['zone']}</td><td>{$zoneRow['percentage']}</td></tr>";
                    }

                    echo "<tfoot><tr><th>Total</th><th>" . htmlspecialchars($total) . "</th></tr></tfoot>";
  echo "</a>";
                       //chat box start
                    $notes_query = "SELECT chat_box FROM operation_dashboard WHERE month = ? AND year = ? AND ytd = '1'";
                    $stmt = mysqli_prepare($conn, $notes_query);
                    mysqli_stmt_bind_param($stmt, "ss", $month, $year);
                    mysqli_stmt_execute($stmt);
                    $notes_result = mysqli_stmt_get_result($stmt);

                    echo '<div class="mt-2"  style="max-height: 400px; overflow-y: auto;overflow-x: auto;">';

                    echo '<table class="table table-sm table-bordered">';
                    echo '<thead><tr><th>#</th><th>Note</th></tr></thead><tbody>';

                    $noteIndex = 1;
                    $notes_array = [];

                    if ($note = mysqli_fetch_assoc($notes_result)) {
                        if (isset($note['chat_box'])) {
                            $notes_array = json_decode($note['chat_box'], true);
                        }
                    }

                    if (is_array($notes_array)) {
                        foreach ($notes_array as $singleNote) {
                            echo "<tr><td>$noteIndex</td><td>" . html_entity_decode($singleNote) . "</td></tr>";
                            $noteIndex++;
                            if ($noteIndex > 5)
                                break;
                        }
                    }
                    // Fill blank rows if needed
                    for (; $noteIndex <= 5; $noteIndex++) {
                        echo "<tr><td>$noteIndex</td><td></td></tr>";
                    }
                    //chat box End


                    echo '</table>';
                    echo '</div>';
                  
                    echo '</div>';
                }
                ?>
            </div>

            <!-- Scrollable Monthly Cards -->
            <div class="scroll-wrapper flex-grow-1">
                <div class="scroll-section">
                    <div class="card-track">
                        <?php
                        $query = "SELECT * FROM operation_dashboard WHERE status = 1 AND (ytd != 1 OR ytd IS NULL) 
                            ORDER BY year ASC, FIELD(month, 'April', 'May', 'June', 'July', 'August', 'September', 
                            'October', 'November', 'December', 'January', 'February', 'March')";
                        $result = mysqli_query($conn, $query);

                        $data = [];
                        while ($row = mysqli_fetch_assoc($result)) {
                            $month = $row['month'];
                            $year = $row['year'];
                            $key = "$month-$year";

                            $data[$key]['remark'] = html_entity_decode($row['remark']);
                            $data[$key]['total'] = $row['total'];
                            $data[$key]['records'][] = $row;
                            $data[$key]['link'] = $row['link'];
                        }

                        foreach ($data as $key => $info) {
                            $parts = explode('-', $key);
                            $month = $parts[0];
                            $year = $parts[1];
                            $link = $info['link'];
                            $remark = $info['remark'];
                            $total = $info['total'];

                            echo '<div class="report-card shadow">';
                            echo "<a href='" . htmlspecialchars($link) . "' target='_blank' class='card-link'>";
                            echo '<img src="../../store/img/statistics.png" alt="Statistics Image" />';
                            echo "<h4>$month - $year</h4>";
                            echo "<p>$remark</p>";
                            echo '<div class="table-container">';
                            echo '<table class="table table-bordered table-sm shadow">';
                            echo '<tr><th>Zone</th><th>%</th></tr>';

                            foreach ($info['records'] as $record) {
                                echo "<tr><td>{$record['zone']}</td><td>{$record['percentage']}</td></tr>";
                            }

                            echo "<tfoot><tr><th>Total</th><th>" . htmlspecialchars($total) . "</th></tr></tfoot>";
                            echo '</table>';
                            echo '</div>';
 echo "</a>";
 $notes_query = "SELECT chat_box FROM operation_dashboard WHERE month = ? AND year = ?";
                            $stmt = mysqli_prepare($conn, $notes_query);
                            mysqli_stmt_bind_param($stmt, "ss", $month, $year);
                            mysqli_stmt_execute($stmt);
                            $notes_result = mysqli_stmt_get_result($stmt);

                            echo '<div class="mt-2" style="max-height: 400px; overflow-y: auto;">';

                            echo '<table class="table table-sm table-bordered">';
                            echo '<thead><tr><th>#</th><th>Note</th></tr></thead><tbody>';

                            $noteIndex = 1;
                            $notes_array = [];

                            if ($note = mysqli_fetch_assoc($notes_result)) {
                                if (isset($note['chat_box'])) {
                                    $notes_array = json_decode($note['chat_box'], true);
                                }
                            }

                            if (is_array($notes_array)) {
                                foreach ($notes_array as $singleNote) {
                                    echo "<tr><td>$noteIndex</td><td>" . html_entity_decode($singleNote) . "</td></tr>";
                                    $noteIndex++;
                                    if ($noteIndex > 5)
                                        break;
                                }
                            }
                            // Fill blank rows if needed
                            for (; $noteIndex <= 5; $noteIndex++) {
                                echo "<tr><td>$noteIndex</td><td></td></tr>";
                            }

                            echo '</tbody></table>';
                            echo '</div>';

                           
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>


<!-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Operation Dashboard</title>

    <style>
        .card {
            border: 2px solid #6e3035;
            border-radius: 5px;
            background-color: white;
            height: 75vh;
            overflow: hidden;
        }
/* 
        .scroll-wrapper {
            position: relative;
            height: 100%;
            width: 100%;
        } */

        .scroll-section {
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
            height: 100%;
            scroll-behavior: smooth;
            padding: 30px;
        }

        /* .card-track {
            display: flex;
            gap: 20px;
            align-items: flex-start;
        } */

        .report-card {
            flex: 0 0 auto;
            width: 300px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(255, 64, 64, 0.1);
            text-align: center;
            padding: 20px 10px;
            transition: box-shadow 0.2s;
            /* border: 1px solid #ccc; */
            max-height: 440px;
        }

        .report-card img {
            width: 80px;
            height: 80px;
        }

        .report-card h4 {
            margin: 10px 0 5px;
            font-size: 20px;
            color: #000;
        }

        .report-card p {
            font-size: 14px;
            margin: 5px 0;
            font-weight: bold;
            color: #333;
        }

        .table-container {
            margin-top: 20px;
        }

        .headaer {
            margin-top: 10px;
            margin-left: 18%;
            color: #CD5D67;
        }

        a.card-link {
            text-decoration: none;
            color: inherit;
        }


        .fixed-ytd {
            margin-top: 30px;
    width: 28   0px;
    flex: 0 0 auto;
    background: #fff;
    /* padding: 10px; */
    border-right: 2px solid #ddd;
    height: 100%;
    /* overflow-y: auto; */
}

.scroll-wrapper {
    overflow-x: auto;
    overflow-y: hidden;
    white-space: nowrap;
    height: 100%;
}

.card-track {
    display: flex;
    gap: 20px;
}

    </style>
</head>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Operation Dashboard View</h1>
        </div>


       <div class="card d-flex flex-row">
            <div class="fixed-ytd">
                <?php
            //    $ytdQuery = "SELECT * FROM operation_dashboard WHERE status = 1 AND (ytd = 1 OR ytd = '1') LIMIT 1";
            //     $ytdResult = mysqli_query($conn, $ytdQuery);
            //     if ($ytdRow = mysqli_fetch_assoc($ytdResult)) {
            //         $month = $ytdRow['month'];
            //         $year = $ytdRow['year'];
            //         $remark = $ytdRow['remark'];
            //         $link = $ytdRow['link'];
            //         $total = $ytdRow['total'];

            //         $zoneQuery = "SELECT * FROM operation_dashboard WHERE status = 1 AND ytd = '1'  AND month = '$month' AND year = '$year'";
            //         $zoneResult = mysqli_query($conn, $zoneQuery);

            //         echo '<div class="report-card shadow">';
            //         echo "<a href='" . htmlspecialchars($link) . "' target='_blank' class='card-link'>";
            //         echo '<img src="../../store/img/statistics.png" alt="Statistics Image" />';
            //         echo "<h4><b>YTD</b></h4>";
            //         echo "<p>$remark</p>";
            //         echo '<div class="table-container">';
            //         echo '<table class="table table-bordered table-sm shadow">';
            //         echo '<tr><th>Zone</th><th>%</th></tr>';

            //         while ($zoneRow = mysqli_fetch_assoc($zoneResult)) {
            //             echo "<tr><td>{$zoneRow['zone']}</td><td>{$zoneRow['percentage']}</td></tr>";
            //         }

            //         echo "<tfoot><tr><th>Total</th><th>" . htmlspecialchars($total) . "</th></tr></tfoot>";
            //         echo '</table>';
            //         echo '</div>';
            //         echo "</a>";
            //         echo '</div>';
                // }
                ?>
            </div>

         
            <div class="scroll-wrapper flex-grow-1">
                <div class="scroll-section">
                    <div class="card-track">
                        <?php
                        // $query = "SELECT * FROM operation_dashboard WHERE status = 1 AND (ytd != 1 OR ytd IS NULL) 
                        //     ORDER BY year ASC, FIELD(month, 'April', 'May', 'June', 'July', 'August', 'September', 
                        //     'October', 'November', 'December', 'January', 'February', 'March')";
                        // $result = mysqli_query($conn, $query);

                        // $data = [];
                        // while ($row = mysqli_fetch_assoc($result)) {
                        //     $month = $row['month'];
                        //     $year = $row['year'];
                        //     $key = "$month-$year";

                        //     $data[$key]['remark'] = $row['remark'];
                        //     $data[$key]['total'] = $row['total'];
                        //     $data[$key]['records'][] = $row;
                        //     $data[$key]['link'] = $row['link'];
                        // }

                        // foreach ($data as $key => $info) {
                        //     $parts = explode('-', $key);
                        //     $month = $parts[0];
                        //     $year = $parts[1];
                        //     $link = $info['link'];
                        //     $remark = $info['remark'];
                        //     $total = $info['total'];

                        //     echo '<div class="report-card shadow">';
                        //     echo "<a href='" . htmlspecialchars($link) . "' target='_blank' class='card-link'>";
                        //     echo '<img src="../../store/img/statistics.png" alt="Statistics Image" />';
                        //     echo "<h4>$month - $year</h4>";
                        //     echo "<p>$remark</p>";
                        //     echo '<div class="table-container">';
                        //     echo '<table class="table table-bordered table-sm shadow">';
                        //     echo '<tr><th>Zone</th><th>%</th></tr>';

                        //     foreach ($info['records'] as $record) {
                        //         echo "<tr><td>{$record['zone']}</td><td>{$record['percentage']}</td></tr>";
                        //     }

                        //     echo "<tfoot><tr><th>Total</th><th>" . htmlspecialchars($total) . "</th></tr></tfoot>";
                        //     echo '</table>';
                        //     echo '</div>';
                        //     echo "</a>";
                        //     echo '</div>';
                        // }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html> -->
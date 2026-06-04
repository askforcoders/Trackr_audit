<?php
include '../includes/connection.php';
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
            height: 75vh;
            overflow: hidden;
        }

        .scroll-wrapper {
            position: relative;
            height: 100%;
            width: 100%;
        }

        .scroll-section {
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
            height: 100%;
            scroll-behavior: smooth;
            padding: 30px;
        }

        .card-track {
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }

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
            margin-top: 10px;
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
    </style>
</head>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Operation Dashboard View</h1>
        </div>
        <div class="card ">
            <div class="scroll-wrapper">
                <div class="scroll-section">
                    <div class="card-track">
                        <?php
                        $query = "SELECT * FROM operation_dashboard WHERE status = 1 ORDER BY year ASC, FIELD(month, 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December', 'January', 'February', 'March')";
                        $result = mysqli_query($conn, $query);

                        $data = [];
                        while ($row = mysqli_fetch_assoc($result)) {
                            $month = $row['month'];
                            $year = $row['year'];
                            $key = "$month-$year";
                            // $remark = $row['remark'];

                            $data[$key]['records'][] = $row;
                            $data[$key]['link'] = $row['link'];
                            $data[$key]['remark'] = $row['remark'];

                            // Only set total once per key (month-year)
if (!isset($data[$key]['total'])) {
    $data[$key]['total'] = $row['total'];
}


                        }

                        foreach ($data as $key => $info) {
                            $parts = explode('-', $key);
                            $month = $parts[0];
                            $year = $parts[1];
                            $link = $info['link'];
                           $remark = $info['records'][0]['remark'];

                            echo '<div class="report-card shadow">';
                            echo "<a href='" . htmlspecialchars($link) . "' target='_blank' class='card-link'>";
                            echo '<img src="../../store/img/statistics.png" alt="Statistics Image" />';
                            echo "<h4>$month - $year</h4>";
                            //   echo "<p>$remark</p>";
                            echo "<p>" . htmlspecialchars($remark) . "</p>";
                            echo '<div class="table-container" style="border-radious:10px;">';
                            echo '<table class="table table-bordered table-sm shadow"><tbody>';
                            echo '<tr><th>Zone</th><th>%</th></tr>';
                            // $total = 0;
                            foreach ($info['records'] as $record) {
                                echo "<tr><td>{$record['zone']}</td><td>{$record['percentage']}</td></tr>";
                                // $total += $record['percentage'];
                            }
                        
                            echo '</tbody>';
                                // echo "<tfoot><tr><th>Total</th><th>$total</th></tr></tfoot><br>";
                                $total = $info['total'];
echo "<tfoot><tr><th>Total</th><th>" . htmlspecialchars($total) . "</th></tr></tfoot>";
                                echo '</table>';
                            echo '</div>';
                            echo "</a>";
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
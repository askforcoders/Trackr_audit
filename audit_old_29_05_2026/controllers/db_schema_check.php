<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');
include '../includes/check.php';

$checks = [
    'audit_scorecard_table' => [
        'query' => "SHOW TABLES LIKE 'audit_scorecard'",
        'expected' => 'audit_scorecard exists'
    ],
    'audit_scorecard_details_table' => [
        'query' => "SHOW TABLES LIKE 'audit_scorecard_details'",
        'expected' => 'audit_scorecard_details exists'
    ],
    'audit_scorecard_columns' => [
        'query' => "DESCRIBE audit_scorecard",
        'expected' => 'List of columns in audit_scorecard'
    ],
    'audit_scorecard_details_columns' => [
        'query' => "DESCRIBE audit_scorecard_details",
        'expected' => 'List of columns in audit_scorecard_details'
    ]
];

$results = [];

foreach ($checks as $check_name => $check) {
    $result = mysqli_query($conn, $check['query']);
    
    if (!$result) {
        $results[$check_name] = [
            'status' => 'ERROR',
            'error' => mysqli_error($conn),
            'query' => $check['query']
        ];
    } else {
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        $results[$check_name] = [
            'status' => 'SUCCESS',
            'data' => $rows,
            'query' => $check['query']
        ];
    }
}

echo json_encode($results, JSON_PRETTY_PRINT);
?>

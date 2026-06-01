<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_GET['action'] == 'create_audit')
{

    $store_id   = sanitize_input($conn,$_POST['store_id']);
    $audit_date = mysqli_real_escape_string($conn,$_POST['audit_date']);
     $auditor_id = sanitize_input($conn,$_POST['auditor_id']);

    // DATE CONVERT
    // 18-05-2026 → 2026-05-18

    $audit_date = date(
        'Y-m-d',
        strtotime(str_replace('/','-',$audit_date))
    );

    // CHECK DUPLICATE AUDIT

    $checkAudit = mysqli_query($conn,"
    
        SELECT id
        FROM audit_master
        WHERE store_id   = '$store_id'
        AND audit_date   = '$audit_date'
    
    ");

    if(mysqli_num_rows($checkAudit) > 0)
    {

        echo "
        
        <script>

            alert('Audit already created for this store and date');

            window.history.back();

        </script>
        
        ";

        exit;

    }

    // GENERATE AUDIT CODE

    $audit_code = 'AUD'.date('ymdHis');

    // TOTAL CATEGORY

    $categoryCountQuery = mysqli_query($conn,"
    
        SELECT COUNT(id) as total_category
        FROM audit_categories
        WHERE status = 1
    
    ");

    $categoryCountData = mysqli_fetch_assoc($categoryCountQuery);

    $total_categories = $categoryCountData['total_category'];

    // INSERT MASTER

    mysqli_query($conn,"
    
        INSERT INTO audit_master
        (
            audit_code,
            store_id,
            auditor_id,
            audit_date,
            total_categories,
            completed_categories,
            in_progress_categories,
            pending_categories,
            progress_percentage,
            status
        )

        VALUES
        (
            '$audit_code',
            '$store_id',
            '$auditor_id',
            '$audit_date',
            '$total_categories',
            0,
            0,
            '$total_categories',
            0,
            'Pending'
        )

    ");

    $audit_id = mysqli_insert_id($conn);

    // FETCH CATEGORIES

    $categoryQuery = mysqli_query($conn,"
    
        SELECT id
        FROM audit_categories
        WHERE status = 1
        ORDER BY id ASC
    
    ");

    // INSERT CATEGORY STATUS

    while($category = mysqli_fetch_assoc($categoryQuery))
    {

        $category_id = $category['id'];

        mysqli_query($conn,"
        
            INSERT INTO audit_category_status
            (
                audit_master_id,
                category_id,
                status
            )

            VALUES
            (
                '$audit_id',
                '$category_id',
                'Pending'
            )

        ");

    }

 
    header('Location: ../views/audit_view.php?id='.$audit_id);
    exit;
}
?>
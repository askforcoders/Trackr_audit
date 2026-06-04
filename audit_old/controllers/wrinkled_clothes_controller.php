
<?php
include '../includes/check.php';
include '../includes/functions.php';

if($_POST['action'] == 'save_data'){

    $audit_date = sanitize_input($conn,$_POST['audit_date']);
    $total_sample = sanitize_input($conn,$_POST['total_sample']);
    $total_gap = sanitize_input($conn,$_POST['total_gap']);
    $net_variance = sanitize_input($conn,$_POST['net_variance']);
    $compliance = sanitize_input($conn,$_POST['compliance']);
    $ironing_score = sanitize_input($conn,$_POST['ironing_score']);
    $steamer_working = sanitize_input($conn,$_POST['steamer_working']);
    $final_score = sanitize_input($conn,$_POST['final_score']);
    $audit_status = sanitize_input($conn,$_POST['audit_status']);

    function generateAuditCode($conn){

        $prefix = 'WC'.date('ym');

        $query = mysqli_query($conn,"
        SELECT audit_code
        FROM wrinkled_clothes_master
        ORDER BY id DESC
        LIMIT 1
        ");

        if(mysqli_num_rows($query) > 0){
            $row = mysqli_fetch_assoc($query);
            $lastCode = $row['audit_code'];
            $lastNumber = (int)substr($lastCode,-3);
            $newNumber = $lastNumber + 1;

        }else{

            $newNumber = 1;

        }

        return $prefix . str_pad($newNumber,3,'0',STR_PAD_LEFT);

    }

    $audit_code = generateAuditCode($conn);

    mysqli_query($conn,"

    INSERT INTO wrinkled_clothes_master
    (
        audit_code,
        audit_date,
        total_sample,
        total_gap,
        net_variance,
        compliance,
        ironing_score,
        steamer_working,
        final_score,
        audit_status,
        auditor_id,
        status
    )
    VALUES
    (
        '$audit_code',
        '$audit_date',
        '$total_sample',
        '$total_gap',
        '$net_variance',
        '$compliance',
        '$ironing_score',
        '$steamer_working',
        '$final_score',
        '$audit_status',
        '$employee_code',
        '1'
    )

    ");

    $master_id = mysqli_insert_id($conn);

    $division = $_POST['division'];
    $section = $_POST['section'];
    $department = $_POST['department'];
    $sample_checked = $_POST['sample_checked'];
    $gaps_noted = $_POST['gaps_noted'];

    for($i=0; $i<count($division); $i++){

        $division_val = sanitize_input($conn,$division[$i]);
        $section_val = sanitize_input($conn,$section[$i]);
        $department_val = sanitize_input($conn,$department[$i]);
        $sample_val = sanitize_input($conn,$sample_checked[$i]);
        $gap_val = sanitize_input($conn,$gaps_noted[$i]);

        $sample = (float)$sample_checked[$i];
        $gap = (float)$gaps_noted[$i];

        $rowCompliance = 0;

        if($sample > 0){
            $rowCompliance = 100 - (($gap / $sample) * 100);
        }

        mysqli_query($conn,"

        INSERT INTO wrinkled_clothes_details
        (
            master_id,
            division,
            section,
            department,
            sample_checked,
            gaps_noted,
            compliance
        )
        VALUES
        (
            '$master_id',
            '$division_val',
            '$section_val',
            '$department_val',
            '$sample_val',
            '$gap_val',
            '$rowCompliance'
        )

        ");

    }

    echo 1;

}

elseif($_POST['action'] == 'save_settings'){

    $id = $_POST['id'];
    $division = $_POST['division'];
    $section = $_POST['section'];
    $department = $_POST['department'];
    $sample_checked = $_POST['sample_checked'];
    $sort_order = $_POST['sort_order'];

    for($i=0; $i<count($division); $i++){

        $id_val = sanitize_input($conn,$id[$i]);
        $division_val = sanitize_input($conn,$division[$i]);
        $section_val = sanitize_input($conn,$section[$i]);
        $department_val = sanitize_input($conn,$department[$i]);
        $sample_val = sanitize_input($conn,$sample_checked[$i]);
        $sort_val = sanitize_input($conn,$sort_order[$i]);

        if($id_val == 0){

            mysqli_query($conn,"

            INSERT INTO audit_settings
            (
                category,
                category_1,
                category_2,
                category_3,
                category_4,
                sequence_no,
                status
            )
            VALUES
            (
                'wrinkled_clothes',
                '$division_val',
                '$section_val',
                '$department_val',
                '$sample_val',
                '$sort_val',
                '1'
            )

            ");

        }else{

            mysqli_query($conn,"

            UPDATE audit_settings
            SET
            category_1='$division_val',
            category_2='$section_val',
            category_3='$department_val',
            category_4='$sample_val',
            sequence_no='$sort_val'
            WHERE id='$id_val'

            ");

        }

    }

    echo 1;

}
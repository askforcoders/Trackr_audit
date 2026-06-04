<?php
include '../includes/check.php';
include '../includes/functions.php';


$action = $_POST['action'];

switch ($action) {

    case 'save_audit':

        $audit_date = sanitize_input($conn, $_POST['audit_date']);
        $store_id = sanitize_input($conn, $_POST['store_id']);
        $status = '1';

        mysqli_query($conn, "
        INSERT INTO fascia_count_master(
            audit_date,
            store_id,
            status
        ) VALUES(
            '$audit_date',
            '$store_id',
            '$status'
        )
        ");

        $master_id = mysqli_insert_id($conn);
        foreach ($_POST['division_group'] as $key => $value) {
            $division_group = sanitize_input($conn, $_POST['division_group'][$key]);
            $division = sanitize_input($conn, $_POST['division'][$key]);
            $plan_fascia = sanitize_input($conn, $_POST['plan_fascia'][$key]);
            $actual_fascia = sanitize_input($conn, $_POST['actual_fascia'][$key]);
            $variance_percent = sanitize_input($conn, $_POST['variance_percent'][$key]);
            $max_marks = sanitize_input($conn, $_POST['max_marks'][$key]);
            $marks = sanitize_input($conn, $_POST['marks'][$key]);
            mysqli_query($conn, "
            INSERT INTO fascia_count_details(
                master_id,
                division_group,
                division_name,
                plan_fascia,
                actual_fascia,
                variance_percent,
                max_marks,
                obtained_marks
            ) VALUES(
                '$master_id',
                '$division_group',
                '$division',
                '$plan_fascia',
                '$actual_fascia',
                '$variance_percent',
                '$max_marks',
                '$marks'
            )
            ");

        }

        echo 1;

        break;
    case 'update_audit':
        $id = sanitize_input($conn, $_POST['id']);
        $audit_date = sanitize_input($conn, $_POST['edit_audit_date']);
        $store_id = sanitize_input($conn, $_POST['edit_store_id']);
        $division_group = sanitize_input($conn, $_POST['edit_division_group']);
        $division = sanitize_input($conn, $_POST['edit_division']);
        $plan_fascia = sanitize_input($conn, $_POST['edit_plan']);
        $actual_fascia = sanitize_input($conn, $_POST['edit_actual']);
        $variance_percent = sanitize_input($conn, $_POST['edit_variance']);
        $max_marks = sanitize_input($conn, $_POST['edit_max_marks']);
        $marks = sanitize_input($conn, $_POST['edit_marks']);
        mysqli_query($conn, "
    UPDATE fascia_count_master
    SET
        audit_date='$audit_date',
        store_id='$store_id'
    WHERE id='$id'
    ");

        mysqli_query($conn, "
    UPDATE fascia_count_details
    SET
        division_group='$division_group',
        division_name='$division',
        plan_fascia='$plan_fascia',
        actual_fascia='$actual_fascia',
        variance_percent='$variance_percent',
        max_marks='$max_marks',
        obtained_marks='$marks'
    WHERE master_id='$id'
    ");

        echo 1;

        break;






    case 'delete_audit':
        $id = $_POST['id'];
        mysqli_query($conn, "
        DELETE FROM fascia_count_master
        WHERE id='$id'
        ");
        mysqli_query($conn, "
        DELETE FROM fascia_count_details
        WHERE master_id='$id'
        ");

        echo 1;

        break;

}
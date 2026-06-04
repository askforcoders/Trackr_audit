<?php
include 'connection.php';

$id = $_POST['id'];
$db_name = $_POST['db_name'];

$select = mysqli_query($conn, "
    SELECT 
        denomination,
        qty,
        amount
    FROM cash_physical_details
    WHERE main_id='$id'
");

if (mysqli_num_rows($select) > 0) {

    while ($row = mysqli_fetch_assoc($select)) {

        echo "
            <tr>
                <td>{$row['denomination']}</td>
                <td>{$row['qty']}</td>
                <td>{$row['amount']}</td>
            </tr>
        ";
    }

} else {

    echo "
        <tr>
            <td colspan='3' class='text-center'>
                No Record Found
            </td>
        </tr>
    ";
}
?>
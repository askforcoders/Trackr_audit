<?php
include '../includes/check.php';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['category_id'];
    $name = trim($_POST['category_name']);

    $stmt = $conn->prepare("UPDATE registers SET register_name = ? WHERE id = ?");
    $stmt->bind_param("si", $name, $id);

    if ($stmt->execute()) {
        header("Location:../views/festive_checklist_category.php");
    } else {
        echo "Update failed.";
    }

    $stmt->close();
    $conn->close();
}
?>

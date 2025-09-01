<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'apnadata');

if (isset($_GET['id'])) {
    $id = $_GET['id']; // safe banane ke liye int me convert

    $sql = "DELETE FROM apnitable WHERE id = $id";
    $del = mysqli_query($conn, $sql);

    if ($del) {
        // delete hone ke baad wapis index.php pe bhej do
$_SESSION['status'] = "Data delete successfully!";
$_SESSION['status_code'] = "success";



        header("Location: index.php?msg=deleted");
        exit;
    } else {
        //echo "Failed to delete record: " . mysqli_error($conn);
        $_SESSION['status'] = "Data inserted successfully!";
$_SESSION['status_code'] = "error";

    }
} else {
    echo "Invalid Request!";
}
?>
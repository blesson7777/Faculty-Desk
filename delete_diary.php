<?php
include "connection.php";
include "header.php";

$fid = $_SESSION['fid']; // Logged-in faculty ID

// Check if diary_id is provided
if (!isset($_GET['id'])) {
    echo "<script>alert('Invalid access'); window.location='view_diary.php';</script>";
    exit;
}

$diary_id = $_GET['id'];

// Delete the diary entry
$qry = "DELETE FROM faculty_diary WHERE diary_id='$diary_id' AND fid='$fid'";
if (mysqli_query($conn, $qry)) {
    echo "<script>alert('Diary entry deleted successfully.'); window.location='view_diary.php';</script>";
} else {
    echo "<script>alert('Error deleting diary entry.'); window.location='view_diary.php';</script>";
}
?>


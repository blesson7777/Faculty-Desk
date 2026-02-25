<?php
include "../connection.php"; 

if(isset($_GET['cid'])){
    $cid = $_GET['cid'];
    $data = [];

    // Get department id of the course
    $courseQry = "SELECT did FROM course WHERE cid='$cid'";
    $courseRes = mysqli_query($conn, $courseQry);
    $course = mysqli_fetch_assoc($courseRes);
    $did = $course['did'];

    // Fetch faculties for that department
    $qry = "SELECT fid, name FROM faculty WHERE did='$did' AND status=1";
    $result = mysqli_query($conn, $qry);

    while($row = mysqli_fetch_assoc($result)){
        $data[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($data);
}
?>

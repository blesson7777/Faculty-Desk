<?php
include "../connection.php";

if(isset($_GET['cid'])) {
    $cid = (int)$_GET['cid'];
    $res = mysqli_query($conn, "SELECT * FROM semester WHERE cid='$cid' AND status=1");
    $semesters = [];
    while($row = mysqli_fetch_assoc($res)) {
        $semesters[] = $row;
    }
    echo json_encode($semesters);
}
?>

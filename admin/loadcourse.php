<?php
include "../connection.php";

if(isset($_GET['did'])) {
    $did = (int)$_GET['did'];
    $res = mysqli_query($conn, "SELECT * FROM course WHERE did='$did' AND status=1");
    $courses = [];
    while($row = mysqli_fetch_assoc($res)) {
        $courses[] = $row;
    }
    echo json_encode($courses);
}
?>

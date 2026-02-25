<?php
include "../connection.php";

if(isset($_GET['cid'])){
    $cid = $_GET['cid'];

    // Fetch semesters for this course
    $query = "SELECT * FROM semester WHERE cid='$cid' AND status=1 ORDER BY sem_id";
    $res = mysqli_query($conn, $query);

    $semesters = [];
    while($row = mysqli_fetch_assoc($res)){
        $semesters[] = [
            'sem_id' => $row['sem_id'],
            'sem_name' => $row['sem_name']
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($semesters);
}
?>


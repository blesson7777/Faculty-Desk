<?php
include "../connection.php";

$cid = isset($_GET['cid']) ? (int)$_GET['cid'] : 0;
$sem_id = isset($_GET['sem_id']) ? (int)$_GET['sem_id'] : 0;

if($cid) {
    $query = "SELECT subject.subid, subject.subject, subject.type, semester.sem_name, faculty.name AS faculty_name
              FROM subject
              INNER JOIN semester ON subject.sem_id = semester.sem_id
              LEFT JOIN faculty ON subject.fid = faculty.fid
              WHERE subject.cid='$cid' AND subject.status=1";

    if($sem_id) {
        $query .= " AND subject.sem_id='$sem_id'";
    }

    $res = mysqli_query($conn, $query);
    $subs = [];
    while($row = mysqli_fetch_assoc($res)) {
        $subs[] = [
            'subid' => $row['subid'],
            'subject' => $row['subject'],
            'type' => $row['type'],
            'sem' => $row['sem_name'],
            'faculty' => $row['faculty_name'] ?? 'N/A'
        ];
    }
    echo json_encode($subs);
}
?>

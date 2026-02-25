<?php
include "../connection.php";

if(isset($_POST['cid'], $_POST['type'])){ // type: odd or even
    $cid = $_POST['cid'];
    $type = $_POST['type']; // 'odd' or 'even'

    $res = mysqli_query($conn, "SELECT * FROM semester WHERE cid='$cid' AND status=1");
    if(mysqli_num_rows($res) > 0){
        echo '<option value="">Select Semester</option>';
        while($row = mysqli_fetch_assoc($res)){
            // Extract number from sem_name (e.g., "Semester 1" => 1)
            preg_match('/\d+/', $row['sem_name'], $matches);
            $sem_number = (int)$matches[0];

            if(($type == 'odd' && $sem_number % 2 == 1) || ($type == 'even' && $sem_number % 2 == 0)){
                echo "<option value='{$row['sem_id']}'>{$row['sem_name']}</option>";
            }
        }
    } else {
        echo '<option value="">No semesters found</option>';
    }
}
?>

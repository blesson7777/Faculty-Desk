<?php
include "../connection.php";

if(isset($_POST['did'])){
    $did = $_POST['did'];
    
    $res = mysqli_query($conn, "SELECT * FROM course WHERE did='$did' AND status=1");
    
    if(mysqli_num_rows($res) > 0){
        echo '<option value="">Select Course</option>';
        while($row = mysqli_fetch_assoc($res)){
            echo "<option value='{$row['cid']}'>{$row['course']}</option>";
        }
    } else {
        echo '<option value="">No courses found</option>';
    }
}
?>

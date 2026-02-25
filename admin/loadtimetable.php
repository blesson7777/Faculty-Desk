<?php
include "../connection.php";

if(isset($_POST['did'], $_POST['cid'], $_POST['sem'])){
    $did = $_POST['did'];
    $cid = $_POST['cid'];
    $sem = $_POST['sem'];

    // Fetch subjects for this course + semester
    $res = mysqli_query($conn, "SELECT * FROM subject WHERE cid='$cid' AND sem_id='$sem' AND status=1");

    if(mysqli_num_rows($res) == 0){
        echo "<div class='alert alert-warning'>No subjects found for this course & semester.</div>";
        exit;
    }

    echo "<table class='table table-bordered'>
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Hour</th>
                    <th>Subject</th>
                </tr>
            </thead>
            <tbody>";

    $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
    $hours = range(1,6); // assuming 6 hours/day

    foreach($days as $day){
        foreach($hours as $hour){
            echo "<tr>
                    <td>$day <input type='hidden' name='day[]' value='$day'></td>
                    <td>$hour <input type='hidden' name='hour[]' value='$hour'></td>
                    <td>
                        <select name='sid[]' class='form-select' required>
                            <option value=''>Select Subject</option>";
            mysqli_data_seek($res, 0); // reset pointer
            while($sub = mysqli_fetch_assoc($res)){
                echo "<option value='{$sub['subid']}'>{$sub['subject']}</option>";
            }
            echo "      </select>
                    </td>
                </tr>";
        }
    }

    echo "</tbody></table>";
}
?>

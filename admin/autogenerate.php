<?php
include "../connection.php";

$did = $_POST['did'];
$cid = $_POST['cid'];
$sem = $_POST['sem'];

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
$hours = [1, 2, 3, 4, 5];

// Fetch subjects for the selected course and semester
$subjects = mysqli_query($conn, "SELECT * FROM subject WHERE cid='$cid' AND sem_id='$sem' AND status=1");

$subject_list = [];
while ($row = mysqli_fetch_assoc($subjects)) {
    $subject_list[] = $row;
}

if (empty($subject_list)) {
    echo "<div class='alert alert-warning'>No subjects found for this course & semester!</div>";
    exit;
}

// Remove existing timetable for this sem
mysqli_query($conn, "DELETE FROM timetable WHERE cid='$cid' AND sem_id='$sem'");

// Initialize timetable
$timetable = [];
foreach ($days as $day) {
    foreach ($hours as $hour) {
        $timetable[$day][$hour] = "";
    }
}

// Separate labs and theory subjects
$labs = [];
$theory = [];
foreach ($subject_list as $sub) {
    if (strtolower($sub['type']) == 'lab') $labs[] = $sub;
    else $theory[] = $sub;
}

// ---------------- LAB ALLOCATION ----------------
foreach ($labs as $lab) {
    $fid = $lab['fid'];
    $sid = $lab['subid'];
    $lab_name = $lab['subject'] . " (Lab)";
    $lab_slots_needed = 4; // total 4 periods per week (2x2-hour blocks)

    $possible_blocks = [
        [1, 2], // morning lab block
        [3, 4], // mid-day lab block
    ];

    $used_days = []; // track which days already assigned

    while ($lab_slots_needed > 0) {
        $day = $days[array_rand($days)];

        // avoid same lab twice same day
        if (in_array($day, $used_days)) continue;

        $block = $possible_blocks[array_rand($possible_blocks)];
        $h1 = $block[0];
        $h2 = $block[1];

        // ensure both periods empty
        if ($timetable[$day][$h1] == "" && $timetable[$day][$h2] == "") {
            // assign lab
            $timetable[$day][$h1] = $lab_name;
            $timetable[$day][$h2] = $lab_name;

            mysqli_query($conn, "INSERT INTO timetable (did,cid,sem_id,day,hour,fid,sid) 
                                 VALUES ('$did','$cid','$sem','$day','$h1','$fid','$sid')");
            mysqli_query($conn, "INSERT INTO timetable (did,cid,sem_id,day,hour,fid,sid) 
                                 VALUES ('$did','$cid','$sem','$day','$h2','$fid','$sid')");

            $lab_slots_needed -= 2;
            $used_days[] = $day;
        }

        if (count($used_days) >= count($days)) break; // avoid infinite loop
    }
}

// ---------------- THEORY ALLOCATION ----------------
$max_periods_per_subject = 4; // 4 theory periods per week

foreach ($theory as $sub) {
    $fid = $sub['fid'];
    $sid = $sub['subid'];
    $subject_name = $sub['subject'];

    $periods_assigned = 0;

    while ($periods_assigned < $max_periods_per_subject) {
        $day = $days[array_rand($days)];
        $hour = $hours[array_rand($hours)];

        // Skip if lab occupies that slot
        if (strpos($timetable[$day][$hour], "(Lab)") !== false) continue;

        // Avoid same subject twice a day
        if (in_array($subject_name, $timetable[$day])) continue;

        if ($timetable[$day][$hour] == "") {
            $timetable[$day][$hour] = $subject_name;

            mysqli_query($conn, "INSERT INTO timetable (did,cid,sem_id,day,hour,fid,sid)
                                 VALUES ('$did','$cid','$sem','$day','$hour','$fid','$sid')");
            $periods_assigned++;
        }
    }
}

// ---------------- SEMESTER RANDOMIZATION ----------------
// To avoid identical timetable patterns between 1st & 2nd semesters
// Shuffle rows for odd semesters
if ($sem % 2 == 1) {
    shuffle($days);
}

// ---------------- DISPLAY TIMETABLE ----------------
echo "<table class='table table-bordered'>";
echo "<thead><tr><th>Day</th>";
foreach ($hours as $h) echo "<th>Hour $h</th>";
echo "</tr></thead><tbody>";

foreach ($days as $day) {
    echo "<tr><td>$day</td>";
    foreach ($hours as $h) {
        $value = $timetable[$day][$h];
        if ($value == "" || $value == "-") {
            echo "<td>-</td>";
        } else {
            // find the subject ID for hidden field
            $sid = '';
            foreach ($subject_list as $s) {
                if (strpos($value, $s['subject']) !== false) {
                    $sid = $s['subid'];
                    break;
                }
            }

            echo "<td>
                $value
                <input type='hidden' name='day[]' value='$day'>
                <input type='hidden' name='hour[]' value='$h'>
                <input type='hidden' name='sid[]' value='$sid'>
            </td>";
        }
    }
    echo "</tr>";
}
echo "</tbody></table>";


?>

<?php
include "../connection.php";

// Example: Hardcoded course & semester (make dynamic later)
$cid = 2; // BCA
$sem = "Semester 5";

// Clear old timetable for this course + sem
mysqli_query($conn, "DELETE FROM timetable WHERE cid=$cid");

// Fetch subjects
$subjects = mysqli_query($conn, "SELECT * FROM subject WHERE cid=$cid AND sem='$sem' AND status=1");

// Days & Hours
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday'];
$hours = [1,2,3,4,5];

// Build timetable slots
$timetable = [];
foreach ($days as $day) {
    foreach ($hours as $hour) {
        $timetable[$day][$hour] = null;
    }
}

// Assign subjects
while ($row = mysqli_fetch_assoc($subjects)) {
    // Default hours/week (you can replace with $row['hours_per_week'] if you add column)
    $remaining = ($row['type'] == "Lab") ? 2 : 4;

    while ($remaining > 0) {
        $day = $days[array_rand($days)];
        $hour = $hours[array_rand($hours)];

        // ---------- For LAB subjects ----------
        if ($row['type'] == "Lab") {
            // Lab must fit within available slots (not last period)
            if ($hour == max($hours)) continue;

            // Check if two consecutive slots are free
            if ($timetable[$day][$hour] == null && $timetable[$day][$hour+1] == null) {
                $timetable[$day][$hour]   = $row['subject'] . " (Lab - Faculty " . $row['fid'] . ")";
                $timetable[$day][$hour+1] = $row['subject'] . " (Lab - Faculty " . $row['fid'] . ")";

                // Save to DB
                mysqli_query($conn, "INSERT INTO timetable (did,cid,day,hour,fid,sid) 
                    VALUES ('".$row['cid']."','$cid','$day','$hour','".$row['fid']."','".$row['subid']."')");
                mysqli_query($conn, "INSERT INTO timetable (did,cid,day,hour,fid,sid) 
                    VALUES ('".$row['cid']."','$cid','$day','".($hour+1)."','".$row['fid']."','".$row['subid']."')");

                $remaining -= 2; // reduce by 2 slots
            }
        } 
        // ---------- For THEORY subjects ----------
        else {
            if ($timetable[$day][$hour] == null) {
                $timetable[$day][$hour] = $row['subject'] . " (Theory - Faculty " . $row['fid'] . ")";

                mysqli_query($conn, "INSERT INTO timetable (did,cid,day,hour,fid,sid) 
                    VALUES ('".$row['cid']."','$cid','$day','$hour','".$row['fid']."','".$row['subid']."')");
                $remaining--;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Generated Timetable</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        table { text-align: center; }
        th, td { padding: 15px; }
    </style>
</head>
<body class="container mt-5">
    <h2 class="mb-4">Auto-Generated Timetable (Course ID: <?php echo $cid; ?>, <?php echo $sem; ?>)</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Day</th>
                <?php foreach ($hours as $h) { echo "<th>Hour $h</th>"; } ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($days as $day) { ?>
                <tr>
                    <td><?php echo $day; ?></td>
                    <?php foreach ($hours as $h) { ?>
                        <td><?php echo ($timetable[$day][$h] ?? ""); ?></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <a href="admin_dashboard.php" class="btn btn-primary mt-3">Back to Dashboard</a>
</body>
</html>

<?php
session_start();
include "connection.php";
include "header.php";

// Redirect if not logged in
if (!isset($_SESSION['faculty'])) {
    echo "<script>window.location='index.php';</script>";
    exit;
}

$fid = $_SESSION['fid'];
$fname = $_SESSION['fname'];

// Fetch total subjects assigned to this faculty
$res_subjects = mysqli_query($conn, "SELECT COUNT(*) AS total FROM subject WHERE fid='$fid'");
$row_subjects = mysqli_fetch_assoc($res_subjects);
$total_subjects = $row_subjects['total'];

// Fetch total diary entries
$res_diary = mysqli_query($conn, "SELECT COUNT(*) AS total FROM faculty_diary WHERE fid='$fid'");
$row_diary = mysqli_fetch_assoc($res_diary);
$total_diary = $row_diary['total'];

// Fetch total leaves applied
$res_leaves = mysqli_query($conn, "SELECT COUNT(*) AS total FROM faculty_leave WHERE fid='$fid'");
$row_leaves = mysqli_fetch_assoc($res_leaves);
$total_leaves = $row_leaves['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Faculty Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">

    <style>
        /* Sidebar width */
        .sidebar {
            width: 220px; /* adjust according to your sidebar */
        }

        /* Main content next to sidebar */
        .main-content {
            margin-left: 230px; /* slightly more than sidebar width */
            padding: 20px;
        }

        /* Cards height */
        .card.h-100 {
            min-height: 150px;
        }

        /* Table responsiveness */
        .table-responsive {
            max-height: 400px;
            overflow-y: auto;
        }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->

    <!-- Main content -->
    <div class="main-content container-fluid">
        <h2>Welcome, <?php echo $fname; ?>!</h2>

        <div class="row mt-4">
            <!-- Subjects Card -->
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-primary h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Total Subjects</h5>
                        <p class="card-text fs-3"><?php echo $total_subjects; ?></p>
                    </div>
                </div>
            </div>

            <!-- Diary Card -->
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-success h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Diary Entries</h5>
                        <p class="card-text fs-3"><?php echo $total_diary; ?></p>
                    </div>
                </div>
            </div>

            <!-- Leaves Card -->
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-warning h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Leaves Applied</h5>
                        <p class="card-text fs-3"><?php echo $total_leaves; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Diary Table -->
        <div class="card mt-4">
            <div class="card-header">
                Recent Diary Entries
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Subject</th>
                            <th>Topic</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT fd.date, s.subject, fd.topic, fd.remarks 
                                                FROM faculty_diary fd 
                                                JOIN subject s ON fd.subject_id = s.subid 
                                                WHERE fd.fid='$fid' 
                                                ORDER BY fd.date DESC 
                                                LIMIT 5");
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>
                                <td>{$row['date']}</td>
                                <td>{$row['subject']}</td>
                                <td>{$row['topic']}</td>
                                <td>{$row['remarks']}</td>
                              </tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>



<?php
include "footer.php";
?>

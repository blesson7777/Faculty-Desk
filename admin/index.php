<?php
session_start();
include "../connection.php";
include "header.php";

// Redirect if not logged in as admin
if (!isset($_SESSION['admin'])) {
    echo "<script>window.location='index.php';</script>";
    exit;
}


// Fetch totals
$total_departments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM department"))['total'];
$total_courses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM course"))['total'];
$total_faculty = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM faculty"))['total'];
$total_subjects = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM subject"))['total'];

// Fetch recent leaves (latest 5)
$recent_leaves = mysqli_query($conn, "SELECT f.name, fl.leave_type, fl.from_date, fl.to_date, fl.status 
                                      FROM faculty_leave fl 
                                      JOIN faculty f ON fl.fid=f.fid 
                                      ORDER BY fl.leave_id DESC 
                                      LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">

    <style>
        .sidebar { width: 220px; }
        .main-content { margin-left: 230px; padding: 20px; }
        .card.h-100 { min-height: 150px; }
        .table-responsive { max-height: 400px; overflow-y: auto; }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Main content -->
    <div class="main-content container-fluid">
        <h2>Welcome, !</h2>

        <div class="row mt-4">
            <!-- Departments Card -->
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-primary h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Departments</h5>
                        <p class="card-text fs-3"><?php echo $total_departments; ?></p>
                    </div>
                </div>
            </div>

            <!-- Courses Card -->
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-success h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Courses</h5>
                        <p class="card-text fs-3"><?php echo $total_courses; ?></p>
                    </div>
                </div>
            </div>

            <!-- Faculty Card -->
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-warning h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Faculty</h5>
                        <p class="card-text fs-3"><?php echo $total_faculty; ?></p>
                    </div>
                </div>
            </div>

            <!-- Subjects Card -->
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-info h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Subjects</h5>
                        <p class="card-text fs-3"><?php echo $total_subjects; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Leaves Table -->
        <div class="card mt-4">
            <div class="card-header">Recent Faculty Leaves</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Faculty Name</th>
                            <th>Leave Type</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = mysqli_fetch_assoc($recent_leaves)) { ?>
                        <tr>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['leave_type']; ?></td>
                            <td><?php echo $row['from_date']; ?></td>
                            <td><?php echo $row['to_date']; ?></td>
                            <td><?php echo $row['status']; ?></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include "footer.php"; ?>

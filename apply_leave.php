<?php
include "header.php";
include "connection.php";

$fid = $_SESSION['fid']; // logged-in faculty
$message = "";

// Handle leave submission
if(isset($_POST['apply'])) {
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $leave_type = $_POST['leave_type'];
    $reason = $_POST['reason'];

    $qry = "INSERT INTO faculty_leave(fid, from_date, to_date, leave_type, reason, status)
            VALUES('$fid', '$from_date', '$to_date', '$leave_type', '$reason', 'Pending')";

    if(mysqli_query($conn, $qry)) {
        $message = "Leave applied successfully.";
    } else {
        $message = "Error applying leave.";
    }
}
?>

<main id="main" class="main">

<div class="pagetitle">
  <h1>Apply Leave</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="home.php">Home</a></li>
      <li class="breadcrumb-item active">Apply Leave</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-8">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Leave Application</h5>

          <?php if($message != ""): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
          <?php endif; ?>

          <form method="post">

            <!-- From Date -->
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">From</label>
              <div class="col-sm-10">
                <input type="date" name="from_date" class="form-control" required>
              </div>
            </div>

            <!-- To Date -->
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">To</label>
              <div class="col-sm-10">
                <input type="date" name="to_date" class="form-control" required>
              </div>
            </div>

            <!-- Leave Type -->
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Type</label>
              <div class="col-sm-10">
                <select name="leave_type" class="form-select" required>
                  <option value="">Select Type</option>
                  <option value="Casual Leave">Casual Leave</option>
                  <option value="Sick Leave">Sick Leave</option>
                  <option value="Earned Leave">Earned Leave</option>
                </select>
              </div>
            </div>

            <!-- Reason -->
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Reason</label>
              <div class="col-sm-10">
                <textarea name="reason" class="form-control" rows="3" required></textarea>
              </div>
            </div>

            <!-- Submit -->
            <div class="row mb-3">
              <div class="col-sm-10">
                <button type="submit" name="apply" class="btn btn-primary">Apply Leave</button>
              </div>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>
</section>

</main>

<?php include "footer.php"; ?>

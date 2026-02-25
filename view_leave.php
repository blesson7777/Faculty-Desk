<?php
include "header.php";
include "connection.php";

$fid = $_SESSION['fid']; // logged-in faculty

// Fetch all leaves for this faculty
$qry = "SELECT * FROM faculty_leave WHERE fid='$fid' ORDER BY from_date DESC";
$result = mysqli_query($conn, $qry);
?>

<main id="main" class="main">

<div class="pagetitle">
  <h1>My Leaves</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="home.php">Home</a></li>
      <li class="breadcrumb-item active">View Leaves</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Leave Status</h5>

          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>From Date</th>
                  <th>To Date</th>
                  <th>Leave Type</th>
                  <th>Reason</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php if(mysqli_num_rows($result) > 0): ?>
                  <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                      <td><?php echo $row['from_date']; ?></td>
                      <td><?php echo $row['to_date']; ?></td>
                      <td><?php echo $row['leave_type']; ?></td>
                      <td><?php echo $row['reason']; ?></td>
                      <td>
                        <?php
                          $status = $row['status'];
                          if($status == 'Pending') echo "<span class='badge bg-warning text-dark'>Pending</span>";
                          else if($status == 'Approved') echo "<span class='badge bg-success'>Approved</span>";
                          else if($status == 'Rejected') echo "<span class='badge bg-danger'>Rejected</span>";
                        ?>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="5" class="text-center">No leave applications found.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

</main>

<?php include "footer.php"; ?>

<?php
include "header.php";
include "../connection.php";

// Handle approve/reject actions via POST
if(isset($_POST['action']) && isset($_POST['leave_id'])) {
    $leave_id = (int)$_POST['leave_id'];
    $status = ($_POST['action'] === 'approve') ? 'Approved' : 'Rejected';
    mysqli_query($conn, "UPDATE faculty_leave SET status='$status' WHERE leave_id='$leave_id'");
    header("Location: view_leave.php"); // refresh the page
    exit;
}

// Fetch all leave requests with faculty names
$qry = "SELECT fl.*, f.name AS faculty_name 
        FROM faculty_leave fl
        JOIN faculty f ON fl.fid = f.fid
        ORDER BY fl.from_date DESC";
$result = mysqli_query($conn, $qry);
?>

<main id="main" class="main">

<div class="pagetitle">
  <h1>Faculty Leaves</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="home.php">Home</a></li>
      <li class="breadcrumb-item active">View Leave Requests</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12"> 

    

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Leave Requests</h5>

          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Faculty Name</th>
                  <th>From Date</th>
                  <th>To Date</th>
                  <th>Leave Type</th>
                  <th>Reason</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if(mysqli_num_rows($result) > 0): ?>
                  <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                      <td><?php echo $row['faculty_name']; ?></td>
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
                      <td>
                        <?php if($status == 'Pending'): ?>
                          <form method="post" style="display:inline">
                              <input type="hidden" name="leave_id" value="<?php echo $row['leave_id']; ?>">
                              <button type="submit" name="action" value="approve" class="btn btn-success btn-sm" onclick="return confirm('Approve this leave?')">Approve</button>
                              <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm" onclick="return confirm('Reject this leave?')">Reject</button>
                          </form>
                        <?php else: ?>
                          <span class="text-muted">No actions</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="7" class="text-center">No leave requests found.</td>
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

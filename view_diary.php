<?php
include "header.php";
include "connection.php";

$fid = $_SESSION['fid']; // logged-in faculty

// Get selected subject filter
$filter_subject = isset($_GET['subject_id']) ? $_GET['subject_id'] : '';

// Fetch subjects of this faculty for filter dropdown
$subjects = mysqli_query($conn, "SELECT * FROM subject WHERE fid='$fid' AND status=1");

// Build diary query
$query = "SELECT fd.*, s.subject 
          FROM faculty_diary fd
          JOIN subject s ON fd.subject_id = s.subid
          WHERE fd.fid='$fid'";

if($filter_subject != '' && is_numeric($filter_subject)){
    $query .= " AND fd.subject_id='$filter_subject'";
}

$query .= " ORDER BY fd.date DESC";

$diary_entries = mysqli_query($conn, $query);
?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>View Diary</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="home.php">Home</a></li>
          <li class="breadcrumb-item active">View Diary</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Filter Diary by Subject</h5>

              <form method="get" class="row g-3 mb-3">
                <div class="col-md-4">
                  <select name="subject_id" class="form-select" onchange="this.form.submit()">
                      <option value="">All Subjects</option>
                      <?php while($s = mysqli_fetch_assoc($subjects)): ?>
                          <option value="<?php echo $s['subid']; ?>" <?php if($filter_subject == $s['subid']) echo 'selected'; ?>>
                              <?php echo $s['subject']; ?>
                          </option>
                      <?php endwhile; ?>
                  </select>
                </div>
              </form>

              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Date</th>
                      <th>Subject</th>
                      <th>Topic</th>
                      <th>Remarks</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if(mysqli_num_rows($diary_entries) > 0): ?>
                        <?php while($entry = mysqli_fetch_assoc($diary_entries)): ?>
                            <tr>
                                <td><?php echo $entry['date']; ?></td>
                                <td><?php echo $entry['subject']; ?></td>
                                <td><?php echo $entry['topic']; ?></td>
                                <td><?php echo $entry['remarks']; ?></td>
                                <td>
                                    <a href="edit_diary.php?id=<?php echo $entry['diary_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="delete_diary.php?id=<?php echo $entry['diary_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this entry?');">Delete</a>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center">No diary entries found.</td></tr>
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

<?php
include "header.php";
include "connection.php";

$message = "";
$fid = $_SESSION['fid']; // logged-in faculty ID

// Save diary entry
if(isset($_POST['save'])) {
    $date = $_POST['date'];
    $subject_id = $_POST['subject_id'];
    $topic = $_POST['topic'];
    $remarks = $_POST['remarks'];

    $qry = "INSERT INTO faculty_diary(fid, date, subject_id, topic, remarks) 
            VALUES('$fid', '$date', '$subject_id', '$topic', '$remarks')";
    if(mysqli_query($conn, $qry)) {
        $message = "Diary entry added successfully.";
    } else {
        $message = "Error adding diary entry.";
    }
}

// Fetch diary entries for this faculty
$diary_entries = mysqli_query($conn, "SELECT fd.*, s.subject 
                                      FROM faculty_diary fd
                                      JOIN subject s ON fd.subject_id = s.subid
                                      WHERE fd.fid='$fid'
                                      ORDER BY fd.date DESC");
?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Faculty Diary</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="home.php">Home</a></li>
          <li class="breadcrumb-item active">Add Faculty Diary</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-8">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Add Diary Entry</h5>

              <?php if($message != ""): ?>
                  <div class="alert alert-info"><?php echo $message; ?></div>
              <?php endif; ?>

              <form method="post">

                <!-- Date -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Date</label>
                  <div class="col-sm-10">
                    <input type="date" name="date" class="form-control" required>
                  </div>
                </div>

                <!-- Subject -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Subject</label>
                  <div class="col-sm-10">
                    <select name="subject_id" class="form-select" required>
                        <option value="">Select Subject</option>
                        <?php
                        $subs = mysqli_query($conn, "SELECT * FROM subject WHERE status=1 AND fid='$fid'");
                        while($s = mysqli_fetch_assoc($subs)){
                            echo "<option value='{$s['subid']}'>{$s['subject']}</option>";
                        }
                        ?>
                    </select>
                  </div>
                </div>

                <!-- Topic -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Topic</label>
                  <div class="col-sm-10">
                    <input type="text" name="topic" class="form-control" required>
                  </div>
                </div>

                <!-- Remarks -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Remarks</label>
                  <div class="col-sm-10">
                    <textarea name="remarks" class="form-control"></textarea>
                  </div>
                </div>

                <div class="row mb-3">
                  <div class="col-sm-10">
                    <button type="submit" name="save" class="btn btn-primary">Save</button>
                  </div>
                </div>

              </form>

              <!-- Diary Entries Table -->
              <h5 class="card-title mt-4">Your Diary Entries</h5>
              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Date</th>
                      <th>Subject</th>
                      <th>Topic</th>
                      <th>Remarks</th>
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

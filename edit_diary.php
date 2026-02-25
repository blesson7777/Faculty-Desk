<?php
include "header.php";
include "connection.php";

$message = "";
$fid = $_SESSION['fid']; // logged-in faculty ID

// Get diary_id from URL
if (!isset($_GET['id'])) {
    echo "<script>alert('Invalid access'); window.location='view_diary.php';</script>";
    exit;
}
$diary_id = $_GET['id'];

// Fetch the existing diary entry
$entry_qry = mysqli_query($conn, "SELECT * FROM faculty_diary WHERE diary_id='$diary_id' AND fid='$fid'");
if (mysqli_num_rows($entry_qry) == 0) {
    echo "<script>alert('Diary entry not found'); window.location='view_diary.php';</script>";
    exit;
}
$entry = mysqli_fetch_assoc($entry_qry);

// Update diary entry
if (isset($_POST['update'])) {
    $date = $_POST['date'];
    $subject_id = $_POST['subject_id'];
    $topic = $_POST['topic'];
    $remarks = $_POST['remarks'];

    $qry = "UPDATE faculty_diary 
            SET date='$date', subject_id='$subject_id', topic='$topic', remarks='$remarks'
            WHERE diary_id='$diary_id' AND fid='$fid'";
    if (mysqli_query($conn, $qry)) {
        $message = "Diary entry updated successfully.";
        // Reload updated data
        $entry_qry = mysqli_query($conn, "SELECT * FROM faculty_diary WHERE diary_id='$diary_id'");
        $entry = mysqli_fetch_assoc($entry_qry);
    } else {
        $message = "Error updating diary entry.";
    }
}
?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Edit Faculty Diary</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="home.php">Home</a></li>
          <li class="breadcrumb-item"><a href="faculty_diary.php">Faculty Diary</a></li>
          <li class="breadcrumb-item active">Edit Diary</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-8">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Edit Diary Entry</h5>

              <?php if($message != ""): ?>
                  <div class="alert alert-info"><?php echo $message; ?></div>
              <?php endif; ?>

              <form method="post">

                <!-- Date -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Date</label>
                  <div class="col-sm-10">
                    <input type="date" name="date" class="form-control" required value="<?php echo $entry['date']; ?>">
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
                            $sel = ($s['subid'] == $entry['subject_id']) ? "selected" : "";
                            echo "<option value='{$s['subid']}' $sel>{$s['subject']}</option>";
                        }
                        ?>
                    </select>
                  </div>
                </div>

                <!-- Topic -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Topic</label>
                  <div class="col-sm-10">
                    <input type="text" name="topic" class="form-control" required value="<?php echo $entry['topic']; ?>">
                  </div>
                </div>

                <!-- Remarks -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Remarks</label>
                  <div class="col-sm-10">
                    <textarea name="remarks" class="form-control"><?php echo $entry['remarks']; ?></textarea>
                  </div>
                </div>

                <!-- Buttons -->
                <div class="row mb-3">
                  <div class="col-sm-10">
                    <button type="submit" name="update" class="btn btn-success">Update</button>
                    <a href="faculty_diary.php" class="btn btn-secondary">Cancel</a>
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

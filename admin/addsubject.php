<?php
include "../connection.php"; 
include "header.php";

$message = ""; 
$message_type = "";

if(isset($_POST['save']))
{
    $subject = $_POST['subject'];
    $cid = $_POST['cid'];
    $sem = $_POST['sem'];
    $type = $_POST['type'];
    $fid = $_POST['fid'];

    // Check if the subject already exists for this course and semester
    $check = "SELECT * FROM subject WHERE subject='$subject' AND cid='$cid' AND sem_id='$sem'";
    $rs = mysqli_query($conn, $check);

    if(mysqli_num_rows($rs) > 0)
    {
        $message = "Subject already exists for this course and semester.";
        $message_type = "error";
    }
    else
    {
        $qry = "INSERT INTO subject(cid, sem_id, subject, fid, type, status) 
                VALUES('$cid','$sem','$subject','$fid','$type',1)";
        if(mysqli_query($conn, $qry)){
            $message = "Subject added successfully.";
            $message_type = "success";
        } else {
            $message = "Error adding subject.";
            $message_type = "error";
        }
    }
}
?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Subjects</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">Subjects</li>
          <li class="breadcrumb-item active">Add Subject</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-8">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Add Subject</h5>

              <?php if($message != ""): ?>
                <div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?>" role="alert">
                    <?php echo $message; ?>
                </div>
              <?php endif; ?>

              <form action="#" method="post">
                <!-- Course -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Course</label>
                  <div class="col-sm-10">
                    <select name="cid" class="form-select" id="cid" required>
                      <option value="" selected disabled>Select Course</option>
                      <?php
                        $q1 = "SELECT * FROM course WHERE status=1";
                        $rr = mysqli_query($conn,$q1);
                        while($data = mysqli_fetch_array($rr)){
                      ?>
                        <option value="<?php echo $data['cid'] ?>"><?php echo $data['course'] ?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>

                <!-- Semester -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Semester</label>
                  <div class="col-sm-10">
                    <select name="sem" class="form-select" id="sem" required>
                      <option value="">Select Semester</option>
                    </select>
                  </div>
                </div>

                <!-- Subject -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Subject</label>
                  <div class="col-sm-10">
                    <input type="text" name="subject" class="form-control" required>
                  </div>
                </div> 

                <!-- Type -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Type</label>
                  <div class="col-sm-10">
                    <select name="type" class="form-select" id="type" required>
                      <option value="Theory">Theory</option>
                      <option value="Lab">Lab</option>
                    </select>
                  </div>
                </div> 

                <!-- Faculty -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Faculty</label>
                  <div class="col-sm-10">
                    <select name="fid" class="form-select" id="fid" required>
                      <option value="">Select Faculty</option>
                    </select>
                  </div>
                </div>

                <div class="row mb-3">
                  <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary" name="save">Save</button>
                  </div>
                </div>

              </form>

            </div>
          </div>

        </div>
      </div>
    </section>

</main>

<script>
    document.getElementById('cid').addEventListener('change', function () {
        let courseId = this.value;

        // Load semesters
        if(courseId){
            fetch(`loadsem.php?cid=${courseId}`)
            .then(response => response.json())
            .then(data => {
                let semSelect = document.getElementById('sem');
                semSelect.innerHTML = '<option value="">Select Semester</option>';
                data.forEach(sem => {
                    let option = document.createElement('option');
                    option.value = sem.sem_id;
                    option.textContent = sem.sem_name;
                    semSelect.appendChild(option);
                });
            });
        } else {
            document.getElementById('sem').innerHTML = '<option value="">Select Semester</option>';
        }

        // Load faculties
        if(courseId){
            fetch(`loadfid.php?cid=${courseId}`)
            .then(response => response.json())
            .then(data => {
                let fidSelect = document.getElementById('fid');
                fidSelect.innerHTML = '<option value="">Select Faculty</option>';
                data.forEach(f => {
                    let option = document.createElement('option');
                    option.value = f.fid;
                    option.textContent = f.name;
                    fidSelect.appendChild(option);
                });
            });
        } else {
            document.getElementById('fid').innerHTML = '<option value="">Select Faculty</option>';
        }
    });
</script>

<?php
include "footer.php";
?>

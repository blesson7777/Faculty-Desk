<?php
include "../connection.php";
include "header.php";
?>

<main id="main" class="main">
    <div class="pagetitle">
      <h1>View Timetable</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">View Timetable</li>
        </ol>
      </nav>
    </div>
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Select Department, Course and Semester Type</h5>

              <form method="post">
                <!-- Department -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Department</label>
                  <div class="col-sm-10">
                    <select name="did" id="did" class="form-select" onchange="loadCourses()" required>
                        <option value="">Select</option>
                        <?php
                        $q1 = "SELECT * FROM department WHERE status=1";
                        $rr = mysqli_query($conn,$q1);
                        while($data = mysqli_fetch_array($rr)){
                            echo "<option value='{$data['did']}'>{$data['name']}</option>";
                        }
                        ?>
                    </select>
                  </div>
                </div>

                <!-- Course -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Course</label>
                  <div class="col-sm-10">
                    <select name="cid" id="cid" class="form-select" required>
                        <option value="">Select Course</option>
                    </select>
                  </div>
                </div>

                <!-- Odd / Even -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Semester Type</label>
                  <div class="col-sm-10">
                    <select name="sem_type" id="sem_type" class="form-select" required>
                        <option value="">Select</option>
                        <option value="odd">Odd</option>
                        <option value="even">Even</option>
                    </select>
                  </div>
                </div>

                <div class="row mb-3">
                  <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary" name="view">View Timetable</button>
                  </div>
                </div>
              </form>

              <?php
              if(isset($_POST['view'])){
                  $did = $_POST['did'];
                  $cid = $_POST['cid'];
                  $type = $_POST['sem_type'];

                  // Determine semesters based on odd/even
                  $semesters = ($type == 'odd') ? [1,3,5] : [2,4,6];

                  $days = ['Monday','Tuesday','Wednesday','Thursday','Friday'];

                  foreach($semesters as $sem){
                      echo "<h4 class='mt-4'>Semester $sem</h4>";

                      foreach($days as $day){
                          echo "<h5 class='mt-2'>$day</h5>";
                          $query = "SELECT t.*, s.subject, f.name as faculty_name 
                                    FROM timetable t
                                    JOIN subject s ON t.sid=s.subid
                                    JOIN faculty f ON t.fid=f.fid
                                    WHERE t.did='$did' AND t.cid='$cid' AND t.sem_id='$sem' AND t.day='$day'
                                    ORDER BY t.hour";

                          $res = mysqli_query($conn,$query);

                          if(mysqli_num_rows($res) > 0){
                              echo '<table class="table table-bordered">';
                              echo '<tr><th>Hour</th><th>Subject</th><th>Faculty</th></tr>';
                              while($row = mysqli_fetch_assoc($res)){
                                  echo "<tr>
                                          <td>{$row['hour']}</td>
                                          <td>{$row['subject']}</td>
                                          <td>{$row['faculty_name']}</td>
                                        </tr>";
                              }
                              echo '</table>';
                          } else {
                              echo "<p>No classes scheduled for $day.</p>";
                          }
                      }
                  }
              }
              ?>

            </div>
          </div>
        </div>
      </div>
    </section>
</main>

<script src="jquery.min.js"></script>
<script>
function loadCourses(){
    const did = $("#did").val();
    if(!did) return;
    $.ajax({
        type: "post",
        url: "loadcourses.php",
        data: { did: did },
        success: function(response){
            $("#cid").html(response);
        }
    });
}
</script>

<?php include "footer.php"; ?>


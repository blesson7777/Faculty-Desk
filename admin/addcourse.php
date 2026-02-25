<?php
include "header.php";
include "../connection.php"; // ensure db connection is here

if (isset($_POST['save'])) {
    $course = trim($_POST['course']);
    $did    = $_POST['did'];
    $sem    = $_POST['sem'];

    // Check duplicate in same department
    $check = "SELECT * FROM course WHERE course='$course' AND did='$did'";
    $rs    = mysqli_query($conn, $check);

    if (mysqli_num_rows($rs) > 0) {
        echo "<script>alert('Course already exists in this Department');</script>";
    } else {
        // Insert into course table
        $qry = "INSERT INTO course(did, course, status) VALUES('$did', '$course', 1)";
        if (mysqli_query($conn, $qry)) {
            // Get inserted course id
            $cid = mysqli_insert_id($conn);

            // Insert semesters for this course
            for ($i = 1; $i <= $sem; $i++) {
                $sem_name = "Semester " . $i;
                $sql = "INSERT INTO semester(cid, sem_name, status) VALUES('$cid', '$sem_name', 1)";
                mysqli_query($conn, $sql);
            }

            echo "<script>alert('Course & Semesters Added Successfully'); window.location.href='addcourse.php';</script>";
        } else {
            echo "<script>alert('Error while adding course');</script>";
        }
    }
}
?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Course Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">Files</li>
          <li class="breadcrumb-item active">Add Course</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-8">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Add Course</h5>

              <!-- Add Course Form -->
              <form action="" method="post">
                <!-- Department -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Department</label>
                  <div class="col-sm-10">
                    <select name="did" class="form-select" required>
                      <option value="">-- Select Department --</option>
                      <?php
                        $q1 = "SELECT * FROM department WHERE status=1";
                        $rr = mysqli_query($conn, $q1);
                        while ($data = mysqli_fetch_assoc($rr)) {
                            echo "<option value='".$data['did']."'>".$data['name']."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>

                <!-- Course -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Course</label>
                  <div class="col-sm-10">
                    <input type="text" name="course" class="form-control" placeholder="Enter Course Name" required>
                  </div>
                </div>

                <!-- Number of Semesters -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">No. of Semesters</label>
                  <div class="col-sm-10">
                    <input type="number" name="sem" class="form-control" placeholder="Enter Number of Semesters" min="1" required>
                  </div>
                </div>

                <!-- Save button -->
                <div class="row mb-3">
                  <div class="col-sm-10 offset-sm-2">
                    <button type="submit" class="btn btn-primary" name="save">Save</button>
                  </div>
                </div>
              </form>
              <!-- End Add Course Form -->

            </div>
          </div>

        </div>
      </div>
    </section>

</main>

<?php
include "footer.php";
?>

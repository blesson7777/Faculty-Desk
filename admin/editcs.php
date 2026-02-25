<?php
include "header.php";
include "../connection.php";

// Get course ID from URL
if(!isset($_GET['cid'])) {
    echo "<script>alert('No course selected'); window.location.href='view_course.php';</script>";
    exit;
}

$cid = (int)$_GET['cid'];

// Handle delete
if(isset($_POST['delete'])) {
    mysqli_query($conn, "DELETE FROM course WHERE cid='$cid'");
    echo "<script>alert('Course Deleted.'); window.location.href='view_course.php';</script>";
    exit;
}

// Handle update
$message = "";
if(isset($_POST['save'])) {
    $course_name = $_POST['course'];
    $did = $_POST['did'];

    // Check if course name already exists (excluding current)
    $check = mysqli_query($conn, "SELECT * FROM course WHERE course='$course_name' AND cid!='$cid'");
    if(mysqli_num_rows($check) > 0) {
        $message = "Course name already exists.";
    } else {
        mysqli_query($conn, "UPDATE course SET course='$course_name', did='$did' WHERE cid='$cid'");
        echo "<script>alert('Course Updated.'); window.location.href='viewcs.php';</script>";
        exit;
    }
}

// Fetch course details
$course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM course WHERE cid='$cid'"));

// Fetch all departments
$departments = mysqli_query($conn, "SELECT * FROM department WHERE status=1");
?>

<main id="main" class="main">

<div class="pagetitle">
  <h1>Edit Course</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Home</a></li>
      <li class="breadcrumb-item"><a href="view_course.php">Courses</a></li>
      <li class="breadcrumb-item active">Edit Course</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-6">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Edit Course</h5>

          <?php if($message != ""): ?>
              <div class="alert alert-warning"><?php echo $message; ?></div>
          <?php endif; ?>

          <form method="post">
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Course Name</label>
              <div class="col-sm-10">
                <input type="text" name="course" class="form-control" value="<?php echo $course['course']; ?>" required>
              </div>
            </div>

            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Department</label>
              <div class="col-sm-10">
                <select name="did" class="form-select" required>
                    <option value="">Select Department</option>
                    <?php while($dep = mysqli_fetch_assoc($departments)): ?>
                        <option value="<?php echo $dep['did']; ?>" <?php if($dep['did']==$course['did']) echo 'selected'; ?>>
                            <?php echo $dep['name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-sm-10 offset-sm-2">
                <button type="submit" name="save" class="btn btn-primary">Update</button>
                <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Are you sure to delete this course?')">Delete</button>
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

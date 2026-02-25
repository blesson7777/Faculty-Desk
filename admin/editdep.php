<?php
include "header.php";
include "../connection.php";

// Get department ID from URL
if(!isset($_GET['did'])) {
    echo "<script>alert('No department selected'); window.location.href='viewdeps.php';</script>";
    exit;
}

$did = (int)$_GET['did'];

// Handle delete
if(isset($_POST['delete'])) {
    mysqli_query($conn, "DELETE FROM department WHERE did='$did'");
    echo "<script>alert('Department Deleted.'); window.location.href='viewdeps.php';</script>";
    exit;
}

// Handle update
$message = "";
if(isset($_POST['save'])) {
    $name = $_POST['name'];

    // Check if department name already exists (excluding current)
    $check = mysqli_query($conn, "SELECT * FROM department WHERE did!='$did'");
    if(mysqli_num_rows($check) > 0) {
        $message = "Department name already exists.";
    } else {
        mysqli_query($conn, "UPDATE department SET name='$name' WHERE did='$did'");
        echo "<script>alert('Department Updated.'); window.location.href='viewdeps.php';</script>";
        exit;
    }
}

// Fetch department details
$dep = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM department WHERE did='$did'"));
?>

<main id="main" class="main">

<div class="pagetitle">
  <h1>Edit Department</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Home</a></li>
      <li class="breadcrumb-item"><a href="view_dep.php">Departments</a></li>
      <li class="breadcrumb-item active">Edit Department</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-6">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Edit Department</h5>

          <?php if($message != ""): ?>
              <div class="alert alert-warning"><?php echo $message; ?></div>
          <?php endif; ?>

          <form method="post">
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label">Name</label>
              <div class="col-sm-10">
                <input type="text" name="name" class="form-control" value="<?php echo $dep['name']; ?>" required>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-sm-10 offset-sm-2">
                <button type="submit" name="save" class="btn btn-primary">Update</button>
                <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Are you sure to delete this department?')">Delete</button>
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

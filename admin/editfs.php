<?php
include "../connection.php"; 
include "header.php";

$message = ""; // Initialize message variable
$message_type = ""; // "success" or "error"

$fid = $_GET['fid']; // Get faculty ID

// Fetch current faculty data
$result = mysqli_query($conn, "SELECT * FROM faculty WHERE fid='$fid'");
$faculty = mysqli_fetch_assoc($result);

if(isset($_POST['save'])) {
    $did = $_POST['did'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mob = $_POST['mob'];

    // Check if email already exists for other faculty
    $check = "SELECT * FROM faculty WHERE email='$email' AND fid!='$fid'";
    $rs = mysqli_query($conn, $check);

    if(mysqli_num_rows($rs) > 0) {
        $message = "Email already exists.";
        $message_type = "error";
    } else {
        // Update faculty without changing password
        $qry = "UPDATE faculty SET did='$did', name='$name', email='$email', mob='$mob' WHERE fid='$fid'";
        if(mysqli_query($conn, $qry)){
            $message = "Faculty updated successfully.";
            $message_type = "success";
        } else {
            $message = "Error updating faculty.";
            $message_type = "error";
        }
        // Refresh data
        $result = mysqli_query($conn, "SELECT * FROM faculty WHERE fid='$fid'");
        $faculty = mysqli_fetch_assoc($result);
    }
}
?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Faculty</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">Faculty</li>
          <li class="breadcrumb-item active">Edit Faculty</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-8">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Edit Faculty</h5>

              <?php if($message != ""): ?>
                <div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?>" role="alert">
                    <?php echo $message; ?>
                </div>
              <?php endif; ?>

              <!-- General Form Elements -->
              <form action="#" method="post">
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Department</label>
                  <div class="col-sm-10">
                    <select name="did" id="did" class="form-select" required>
                        <option value="" disabled>Select</option>
                        <?php
                            $q1 = "SELECT * FROM department WHERE status=1";
                            $rr = mysqli_query($conn, $q1);
                            while($data = mysqli_fetch_array($rr)) {
                                $selected = $data['did'] == $faculty['did'] ? "selected" : "";
                        ?>
                        <option value="<?php echo $data['did']; ?>" <?php echo $selected; ?>><?php echo $data['name']; ?></option>
                        <?php } ?>
                    </select>
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Name</label>
                  <div class="col-sm-10">
                    <input type="text" name="name" class="form-control" value="<?php echo $faculty['name']; ?>" required>
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">E-Mail</label>
                  <div class="col-sm-10">
                    <input type="email" name="email" class="form-control" value="<?php echo $faculty['email']; ?>" required>
                  </div>
                </div>       

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Mobile</label>
                  <div class="col-sm-10">
                    <input type="tel" name="mob" class="form-control" value="<?php echo $faculty['mob']; ?>" required>
                  </div>
                </div> 

                <div class="row mb-3">
                  <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary" name="save">Save</button>
                  </div>
                </div>

              </form><!-- End General Form Elements -->

            </div>
          </div>

        </div>
      </div>
    </section>

</main>

<?php
include "footer.php";
?>

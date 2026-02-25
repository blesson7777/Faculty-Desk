<?php
include "header.php";
include "connection.php";

$message = "";
$message_type = "";

// Assuming faculty is logged in and their ID is stored in session
$fid = $_SESSION['fid'];

// Fetch current faculty details
$res = mysqli_query($conn, "SELECT * FROM faculty WHERE fid='$fid'");
$faculty = mysqli_fetch_assoc($res);

if(isset($_POST['update'])) {
    $did = $_POST['did'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mob = $_POST['mob'];

    // Optional: check if email is already used by another faculty
    $check = mysqli_query($conn, "SELECT * FROM faculty WHERE email='$email' AND fid != '$fid'");
    if(mysqli_num_rows($check) > 0) {
        $message = "Email already exists.";
        $message_type = "error";
    } else {
        $qry = "UPDATE faculty SET did='$did', name='$name', email='$email', mob='$mob' WHERE fid='$fid'";
        if(mysqli_query($conn, $qry)) {
            $message = "Profile updated successfully.";
            $message_type = "success";
            // Refresh faculty details
            $res = mysqli_query($conn, "SELECT * FROM faculty WHERE fid='$fid'");
            $faculty = mysqli_fetch_assoc($res);
        } else {
            $message = "Error updating profile.";
            $message_type = "error";
        }
    }
}
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Faculty Profile</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Profile</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Update Details</h5>

                        <?php if($message != ""): ?>
                        <div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?>" role="alert">
                            <?php echo $message; ?>
                        </div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label">Department</label>
                                <div class="col-sm-9">
                                    <select name="did" class="form-select" required>
                                        <?php
                                        $dept_res = mysqli_query($conn, "SELECT * FROM department WHERE status=1");
                                        while($dept = mysqli_fetch_assoc($dept_res)) {
                                            $selected = $faculty['did'] == $dept['did'] ? "selected" : "";
                                            echo "<option value='{$dept['did']}' $selected>{$dept['name']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label">Name</label>
                                <div class="col-sm-9">
                                    <input type="text" name="name" class="form-control" value="<?php echo $faculty['name']; ?>" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label">Email</label>
                                <div class="col-sm-9">
                                    <input type="email" name="email" class="form-control" value="<?php echo $faculty['email']; ?>" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label">Mobile</label>
                                <div class="col-sm-9">
                                    <input type="tel" name="mob" class="form-control" value="<?php echo $faculty['mob']; ?>" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-9 offset-sm-3">
                                    <button type="submit" name="update" class="btn btn-primary">Update</button>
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

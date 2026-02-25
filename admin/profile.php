<?php
include "header.php";
include "../connection.php";

$message = "";
$message_type = "";

// Assuming admin is logged in and admin ID is stored in session
$admin_id = $_SESSION['admin_id'];

if(isset($_POST['update_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Fetch current password from database
    $res = mysqli_query($conn, "SELECT password FROM admin WHERE id='$admin_id'");
    $admin = mysqli_fetch_assoc($res);

    if($current_password != $admin['password']) {
        $message = "Current password is incorrect.";
        $message_type = "error";
    } elseif($new_password != $confirm_password) {
        $message = "New password and confirm password do not match.";
        $message_type = "error";
    } else {
        // Update password
        mysqli_query($conn, "UPDATE admin SET password='$new_password' WHERE id='$admin_id'");
        $message = "Password updated successfully.";
        $message_type = "success";
    }
}
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Admin Profile</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Update Password</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-6">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Change Password</h5>

                        <?php if($message != ""): ?>
                        <div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?>" role="alert">
                            <?php echo $message; ?>
                        </div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="row mb-3">
                                <label class="col-sm-4 col-form-label">Current Password</label>
                                <div class="col-sm-8">
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-4 col-form-label">New Password</label>
                                <div class="col-sm-8">
                                    <input type="password" name="new_password" class="form-control" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-4 col-form-label">Confirm Password</label>
                                <div class="col-sm-8">
                                    <input type="password" name="confirm_password" class="form-control" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-8 offset-sm-4">
                                    <button type="submit" name="update_password" class="btn btn-primary">Update Password</button>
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

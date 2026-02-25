<?php
session_start();
include "connection.php";

$error = ""; // Initialize error message

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $qry_admin = "SELECT * FROM admin WHERE email='$email' AND password='$password'";
    $result_admin = mysqli_query($conn, $qry_admin);
    $row_admin = mysqli_fetch_array($result_admin);
    $count_admin = mysqli_num_rows($result_admin);

    $qry_faculty = "SELECT * FROM faculty WHERE email='$email' AND password='$password'";
    $result_faculty = mysqli_query($conn, $qry_faculty);
    $row_faculty = mysqli_fetch_array($result_faculty);
    $count_faculty = mysqli_num_rows($result_faculty);

    if ($count_admin > 0) {
        $_SESSION['admin'] = 1;
        $_SESSION['admin_id'] = $row_admin['id'];
        echo "<script>window.location='admin/';</script>";
        exit;
    } elseif ($count_faculty > 0) {
        $_SESSION['faculty'] = 1;
        $_SESSION['fid'] = $row_faculty['fid'];
        $_SESSION['fname'] = $row_faculty['name'];
        echo "<script>window.location='home.php';</script>";
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Faculty Desk | Login</title>
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
    <main>
        <div class="container">
            <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

                            <div class="d-flex justify-content-center py-4">
                                <a href="login.php" class="logo d-flex align-items-center w-auto">
                                    <img src="assets/img/logo.png" alt="">
                                    <span class="d-none d-lg-block">Faculty Desk</span>
                                </a>
                            </div>

                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="pt-4 pb-2">
                                        <h5 class="card-title text-center pb-0 fs-4">Login</h5>
                                    </div>

                                    <!-- Show error message -->
                                    <?php if ($error != "") { ?>
                                        <div class="alert alert-danger text-center">
                                            <?php echo $error; ?>
                                        </div>
                                    <?php } ?>

                                    <form class="row g-3 needs-validation" action="#" method="post">

                                        <div class="col-12">
                                            <label for="yourUsername" class="form-label">E-Mail</label>
                                            <div class="input-group has-validation">
                                                <span class="input-group-text">@</span>
                                                <input type="text" name="email" class="form-control" id="yourUsername" required>
                                                <div class="invalid-feedback">Please enter your email.</div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label for="yourPassword" class="form-label">Password</label>
                                            <input type="password" name="password" class="form-control" id="yourPassword" required>
                                            <div class="invalid-feedback">Please enter your password!</div>
                                        </div>

                                        <div class="col-12">
                                            <button class="btn btn-primary w-100" type="submit" name="login">Login</button>
                                        </div>
                                    </form>

                                </div>
                            </div>

                            <div class="credits text-center">
                                Designed by <a href="#">Faculty Desk</a>
                            </div>

                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

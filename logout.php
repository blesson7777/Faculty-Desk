<?php
    session_start();
    $_SESSION['fname'] = "";
    $_SESSION['fid'] = "";
    $_SESSION['faculty'] = "";
    session_unset();
    session_destroy();
    echo "<script>window.location='index.php';</script>";
?>
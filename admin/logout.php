<?php
    session_start();
    $_SESSION['admin']="";
    session_unset();
    session_destroy();
    echo "<script>window.location='../index.php';</script>";
?>
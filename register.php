<?php
include "connection.php";
if(isset($_POST['save']))
{
    $username=$_POST['username'];
    $phoneno=$_POST['phoneno'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $sql="insert into user (username,phoneno,email,password,status)
    values('$username','$phoneno','$email','$password',1)";
    $result=mysqli_query($conn,$sql);
    if($result)
        {
        echo"register successfull";

    }
    else{
        echo"registration unsuccessfull";
    }
}
?>
<html>
    <head>
        <title>register</title>
</head>
<body>
    <h2>register</h2>
    <form method="post">
        <label>enter username</label><br>
        <input type="text" name="username"><br>
        <label>enter phone number</label><br>
        <input type="text" name="phoneno"><br>
        <label>enter email</lable><br>
        <input type="email" name="email"><br>
        <label>enter password</label><br>
        <input type="password" name="password"><br>
        <input type="submit"name="save"> 
        <a href ="login.php">already have an account? login</a>
</form>
</html>
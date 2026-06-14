<?php
session_start();

if(!isset($_SESSION['username']))
{
    header("Location: loginApp.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" href="styleApp.css">
</head>
<body>

<div class="container">

    <div class="header">
        Username : <?php echo $_SESSION['username']; ?>
    </div>

    <div class="menu">
        <a href="link1.php">Link 1</a> |
        <a href="link2.php">Link 2</a> |
        <a href="link3.php">Link 3</a> |
        <a href="logoutApp.php">Logout</a>
    </div>

    <div class="content">
        Anda telah berhasil login
    </div>

    <div class="footer">
        Wahyumasrun_
    </div>

</div>

</body>
</html>
<?php
session_start();

if(!isset($_SESSION['username']))
{
    header("Location: Login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menu</title>
</head>
<body>

<h2>Selamat Datang,
<?php echo $_SESSION['username']; ?>
</h2>

<a href="Logout.php">Logout</a>

</body>
</html>
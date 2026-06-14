<?php
session_start();

if (isset($_SESSION['login'])) {
    $nama = $_SESSION['username'];

    echo "<center>";
    echo "<h2>MENU 3</h2>";
    echo "<p>Selamat Datang <b>$nama</b></p>";
    echo "<p>Anda sedang berada di halaman Menu 3</p>";
    echo "<p><a href='submit_formlogin.php'>Kembali</a></p>";
    echo "<p><a href='Proses_login.php'>Logout</a></p>";
    echo "</center>";
} else {
    header("location:proses_login.php");
}
?>
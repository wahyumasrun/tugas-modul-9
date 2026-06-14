<?php
session_start();

if ((isset($_GET['aksi'])) and ($_GET['aksi'] == "logout")) {
    session_destroy();
    header("refresh:3;proses_radio.php");
}

if (isset($_SESSION['login'])) {
    $nama = $_SESSION['username'];

    echo "<center>";
    echo "<p>Selamat Datang <b>" . $nama . "</b></p>";
    echo "<p>Berikut ini menu navigasi anda</p>";
    echo "<p><a href='Menu.php'>Menu 1&nbsp;</a><a href='Menu2.php'>Menu 2&nbsp;</a><a href='Menu3.php'>Menu 3&nbsp;</a></p>";
    ?>
    
    <a href="Proses_login.php">Logout</a>
    
    </body>
    </center>

<?php
} else {
    header("location:proses_login.php");
}
?>
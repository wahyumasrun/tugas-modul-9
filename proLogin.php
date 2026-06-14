<?php
session_start();

$users = [
    "Ali" => "password1",
    "Bona" => "password2",
    "Charlie" => "password3",
    "Dede" => "password4",
    "Emon" => "password5"
];

$username = $_POST['username'];
$password = $_POST['password'];

if(isset($users[$username]) && $users[$username] == $password)
{
    $_SESSION['username'] = $username;

    header("Location: MenuLogin.php");
}
else
{
    echo "Username atau Password salah!";
}

/*Program ini menggunakan SESSION untuk menyimpan status login pengguna. Data username dan password disimpan dalam array PHP. Saat pengguna login, sistem mencocokkan username dan password dengan data pada array. Jika cocok, username disimpan ke dalam session dan pengguna diarahkan ke halaman menu. Jika tidak cocok, login ditolak. Session juga digunakan untuk membatasi akses halaman sehingga hanya pengguna yang sudah login yang dapat membuka halaman menu.*/
?>

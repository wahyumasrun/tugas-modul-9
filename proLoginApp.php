<?php
session_start();

$user = [
    "Ali" => "password1",
    "Bona" => "password2",
    "Charlie" => "password3",
    "Dede" => "password4",
    "Emon" => "password5"
];

$username = $_POST['username'];
$password = $_POST['password'];

if(isset($user[$username]) && $user[$username] == $password)
{
    $_SESSION['username'] = $username;

    header("Location: home.php");
}
else
{
    echo "
    <script>
        alert('Username atau Password salah!');
        window.location='loginApp.php';
    </script>
    ";
}
?>
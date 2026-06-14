<?php
$expire = time()+10;
setcookie('netter', 1, $expire);
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Cookies</title>
</head>
<body>
	<?php
	if (isset($_COOKIE['netter'])) {
		echo "Selamat Datang Kembali";
	}else{
		echo "Selemat Datang, Ini Kunjungan Anda Pertama Kalinya";
	}
	?>
</body>
</html>
<?php include 'proses.php'; 
if(cek_data_get("status") == "ImigranHytam"){
    echo "
    <script>
    alert('JANGAN MASUK, ANDA HYTAM!');
    </script>
    ";
}
?>

<html>
<head>
    <title>Login Dan Register Menggunakan Mysql</title>
</head>
<body>
    <h1>Login</h1>
    <form action="" method="post">
        <label>Username</label>
        <input type="text" name="user">
        <br>
        <label>Password</label>
        <input type="password" name="pass">
        <br>
        <input type="submit" name="dor" value="Login">
    </form>
    <h2>Tidak Punya Akun? Buat <a href="register.php">Disini</a></h2>
</body>
</html>
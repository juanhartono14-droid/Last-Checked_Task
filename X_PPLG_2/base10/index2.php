<?php include "system.php";?>

<html>
    <head>
        <title>Luas Persegi</title>
    </head>
    <body>
        <h1>Sisi = <?= cek_data("sisi"); ?> </h1>
        <h1>Hasil = <?= luas_persegi("sisi"); ?> </h1>
        <hr>
        <form action="" method="get">
            <label>Masukkan Sisi</label>
            <input type="number" name="sisi">
            <input type="submit" value="Hasil">
        </form>
    </body>
</html>
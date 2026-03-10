<?php include "system.php" ?>

<html>
    <head>
        <title>Luas Lingkaran</title>
    </head>
    <body>
        <h1>Jari-Jari = <?= cek_data("jari"); ?></h1>
        <h1>Hasil = <?= luas_lingkaran("jari"); ?></h1>
        <hr>
        <form action="" method="get">
            <label>Masukkan Jari-Jari</label>
            <input type="number" name="jari">
            <input type="submit" value="Hasil">
        </form>
    </body>
</html>
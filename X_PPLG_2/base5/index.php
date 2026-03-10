<?php
// include = ambil file php, dari mulai variabel
// sampai outputnya

include "db.php";

$data = mysqli_query(
    $db_connect,
    "SELECT * FROM tabel"
);
  
?>

<html>
  <head>
    <title>Guru Kesayanngan</title>
  </head>  
    <body>
        <h1>Daftar Guru</h1>
        <a href="tambah.php">Tambah Data</a>
        <table border = 1>
            <tr>
                <th>NO</th>
                <th>Mata Pelajaran</th>
                <th>Nama Guru</th>
                <th>Hari</th>
            </tr>
            <?php
            foreach ($data as $x){
                 ?>
                 <tr>
                    <td><?=$x["NO"]?></td>
                    <td><?=$x["Mata Pelajaran"]?></td>
                    <td><?=$x["Guru"]?></td>
                    <td><?=$x["Hari"]?></td>
                 </tr>
               <?php
            };
            ?>
        </table>
    </body>
</html>
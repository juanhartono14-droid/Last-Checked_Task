<?php
    // function
    function box($a){
        echo $a;
    }

    // data = parameter mengambil data dari luar 
    function tampil($data){
        // isset = berguna untul memastikan
        // apakah sudah ada data nya atau belum
        // $_GET($data) = manggil data
        // dari form dengan method get
    if(isset($_GET[$data]) == true){
        echo $_GET[$data];
    }else{
        echo "Kata belum ada";
    }
    }
?>

<html>
    <head>
        <title>index3</title>
    </head>
    <body>
        <h1>
            <?php tampil('kata'); ?>
        </h1>
        <hr>
        <form action="" method="get">
            <label>Nama</label>
            <input type="text" name="kata">
            <input type="submit" value="kirim">
        </form>
        
    </body>
</html>
<?php
function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] >= 18){
            echo($_GET[$data]);
            echo " Dewasa";
        }else{
            echo($_GET[$data]);
            echo " Kecil";
        }
    }else{
        echo "Belum Ada Data";
    }
}
?>
<html>
    <head>
        <title></title>
    </head>
    <body>
        <h1>
            <?php cek_data('number') ?>
        </h1>
        <form action="" method="get">
            <label>Umur</label>
            <input type="number" name="number">
            <input type="submit" value="Cek Umur">
        </form>
    </body>
</html>
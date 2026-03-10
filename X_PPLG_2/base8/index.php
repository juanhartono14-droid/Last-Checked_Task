<?php
    function cek_data($data){
        if (isset($_GET[$data]) == true){
            if($_GET[$data] == NULL){
                return "Tombol Sudah Di Klik, Tapi Belum Isi";
            }else{
                return $_GET[$data];
            }
    }else{
        return "Anda Belum Mengisi Dan Klik Tombol";
    }
}
?>

<html>
    <head>
        <title>Kalkulator</title>
    </head>
    <h1>
        <?php echo cek_data('angka1'); ?>
    </h1>
    <hr>
    <body>
        <form action="" method="get">
            <label>Angka Pertama</label>
            <input type="number" name="angka1">
            <input type="submit" value="cek_angka">
        </form>
    </body>
</html>
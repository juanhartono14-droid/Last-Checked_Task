<?php
function db(){
    global $koneksi;
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root",
        "umkm"
    );
    return $koneksi;
}

function tambah($tgl, $nom, $ket, $jen){
    // Sesuaikan dengan 5 kolom di tabel db_esteh kamu
    $query = "INSERT INTO db_esteh VALUES(NULL, '$tgl', '$nom', '$ket', '$jen')";
    mysqli_query(db(), $query);
    ?>
    <script>
        alert("Data Telah Ditambahkan!");
        location.href = "index.php";
    </script>
    <?php
}

function rubah($id, $tgl, $nom, $ket, $jen){
    $query = "UPDATE db_esteh SET 
              tanggal = '$tgl', 
              nominal = '$nom', 
              keterangan = '$ket', 
              jenis = '$jen' 
              WHERE id = $id";
    mysqli_query(db(), $query);
    ?>
    <script>
        alert("Data telah dirubah!");
        location.href = "index.php";
    </script>
    <?php
}

function tampil(){
    $query = "SELECT * FROM db_esteh ORDER BY id ASC";
    $source = mysqli_query(db(), $query);
    return $source;
}

function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == null){
            return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}


if (cek_data("dor") == "tambah"){
    tambah(
        cek_data("tanggal"),
        cek_data("nominal"),
        cek_data("keterangan"),
        cek_data("jenis")
    );
} else if(cek_data("dor") == "rubah"){
    rubah(
        cek_data("id"),
        cek_data("tanggal"),
        cek_data("nominal"),
        cek_data("keterangan"),
        cek_data("jenis")
    );
}
?>
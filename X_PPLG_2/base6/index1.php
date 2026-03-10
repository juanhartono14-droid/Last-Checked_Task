<?php
// fungsi nama (parameter)
function best_moment(){
    echo "Dapet Angpao";
}
function best_of_month($bulan){
    echo $bulan, " adalah bulan terbaik";
}

function tambah($a, $b){
    echo $a, "+" ,$b, "=" ,($a+$b);
}
?>

<html>
<head>
    <title>Function</title>
</head>
<body>
    <h1><?php best_moment();?></h1>
    <h1><?php best_of_month("febuari");?></h1>
    <h1><?php tambah(6, 6);?></h1>
</body>
</html>
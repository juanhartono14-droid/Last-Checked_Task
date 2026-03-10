<?php

// super global variable
// $_GET['nama input'] = ambil data get
// $_POST['nama input'] = ambil data post 

// shorthand if else

$umur = 17;
if ($umur < 18){
    echo "Tidak dapat KTP";
}else{
    echo "Dapat KTP";
}

// shorthand if else

$ya = ($umur < 18) ? "Tidak dapat KTP" : "Dapat KTP":
echo $ya;

?>
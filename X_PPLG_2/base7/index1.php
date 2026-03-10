<?php

function angka2(){
    echo 16; // echo = hanya menamplikan
}

function angka3(){
    return 16; //return = sama kaya variabel
    // mengisi nilai fungsinya
    // jika di panggil fungsinya
    // fungsinya akan memberikan nilai return
}

$angka1 = 16;

if (angka3() >= 15){
    echo "Dewasa";
}
else{
    echo "bocil";
}

?>
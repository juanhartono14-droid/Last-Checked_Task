<?php
function oke(){
    return 10;
}
function yakali(){
    echo 10;
}
?>

<html>
    <head>
        <title>Return and OG</title>
    </head>
    <body>
        <h1>
            <?php
            if (oke()==10){
            echo "Behasil";
            }
            ?>
        </h1>
    </body>
</html>
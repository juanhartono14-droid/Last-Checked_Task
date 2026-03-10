<?php
// looping for using list 

$sayur = ["jagung","asem","melinjo","labu siam"];

// for (start from, boolean, step)
for ($a = 0; $a <= 3; $a++){
    echo $sayur[$a];
    echo "<br>";
}

// foreach (target as alias)
foreach($sayur as $a){
    echo $a;
    echo "<br";
}

?>
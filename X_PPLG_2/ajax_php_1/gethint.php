<?php
// Array with names
$a[] = "Aerizt";
$a[] = "Aprillana";
$a[] = "Ahmad Faruk";
$a[] = "Caroline";
$a[] = "Dave";
$a[] = "Dennis";
$a[] = "Depin";
$a[] = "Dharmma";
$a[] = "Felix";
$a[] = "Fenny";
$a[] = "Forbe";
$a[] = "Gabriel";
$a[] = "Geraldio";
$a[] = "Jo Calvin";
$a[] = "John";
$a[] = "Jordan";
$a[] = "Joshua";
$a[] = "Juan";
$a[] = "Keyleen";
$a[] = "Lovieko";
$a[] = "Marvel";
$a[] = "Moshe";
$a[] = "Nathan";
$a[] = "Nicholas";
$a[] = "Nur";
$a[] = "Puspita";
$a[] = "Quincey";
$a[] = "Radithya";
$a[] = "Regina";
$a[] = "Reynald";
$a[] = "Ryo";
$a[] = "Samuel";
$a[] = "Valentino";
$a[] = "Zanfield";

// get the q parameter from URL
$q = $_REQUEST["q"];

$hint = "";

// lookup all hints from array if $q is different from ""
if ($q !== "") {
  $q = strtolower($q);
  $len=strlen($q);
  foreach($a as $name) {
    if (stristr($q, substr($name, 0, $len))) {
      if ($hint === "") {
        $hint = $name;
      } else {
        $hint .= ", $name";
      }
    }
  }
}

// Output "no suggestion" if no hint was found or output correct values
echo $hint === "" ? "no suggestion" : $hint;
?>
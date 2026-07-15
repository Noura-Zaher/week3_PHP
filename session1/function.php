<?php

function calc(){
    echo "Hello world";
}
calc();

function Sum($num1=34,$num2=56):int|float{
$sum = $num1 + $num2;
$Result=$sum + 100 ;
return $Result;
}

echo Sum($num2=40);


$X = 13; 
function Test(){
    global $X;
    echo $X;
    echo "<br>";
}
Test();

function counter(){
   static $count = 0;
    $count++;
    echo $count;
}
counter();
echo "<br>";
counter();
echo "<br>";
counter();
echo "<br>";

const PI = 3.14;
define(PI,3.14);
echo PI;

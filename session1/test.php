<?php

echo "Hello world";

$a = 10;
$b = 20;
echo $a + $b;

$num=20;

if($num > 0){
    echo "number is positive .";
}else if ($num < 0){
    echo " number is negative .";
}else{
    echo " number is zero .";
}

if($num % 2 == 0){
    echo " the number is even . ";
}else{
    echo " the number is odd . ";
}

$age = 19;
if($age >= 18 )
{
    echo " Eligible ";
}else{
    echo "not eligible";
}

$dayNum = 4;

switch($dayNum){
    case 1 :
        echo "Monday";
        break;
    case 2 :
        echo "Tues";
        break;
    case 3 :
        echo "Thrus";
        break;
    case 4 :
        echo "wednesday";
        break;
    case 5 :
        echo "friday";
        break;
    case 6 :
        echo "satr";
        break;
    case 7 :
        echo "sun";
        break;
    default:
    echo "invalid day";
}

for($i=0 ; $i <= 10 ; $i++){
    echo $i;
    echo "<br>";
}

//even number 
for($i=0 ; $i <= 10 ; $i+=2){
    echo $i;
    echo "<br>";
}
$count = 0;
for($i=0 ; $i <= 10 ; $i++){
    if($i % 2 ==0 && $count <= 5){
        echo $i;
        echo "<br>";
        $count++;
    }
    
}

$n = 5;
$i = 1;
do{

    echo $i . "<br>";
    $i++;

}while($i <= $n);

/*    ***
      ***
      ***    */

for($i =0 ;$i <3 ;$i++){
    for($j=0; $j<3 ;$j++){
        echo "*";
    }
    echo "<br>";
}

function greet($name){
    echo "Hello, $name";
}
greet("Noura");
echo "<br>";

function Sum(int $num1,int $num2):int{
    $sum = $num1 + $num2;
    return $sum;
}
echo Sum(30,45);
echo "<br>";

function EvenNum($num){
    if($num % 2==0){
        return true;
    }else{
        return false;
    }
}

// function EvenNum($num):bool{
//     return $num % 2 == 0;
// }
// echo EvenNum(38);

function factorial($n){
    $result = 1;
    for($i=1; $i<=$n; $i++){
        $result *=$i;
    }
    return $result;
}
echo factorial(5);
// 5*4*3*2*1

function fizzBuzz(){
for($i=1 ; $i<=20 ; $i++){
    if($i % 15==0){
        echo "FizzBuzz";
    }else if($i % 3 == 0){
        echo "Fizz";
    }else if($i % 5 == 0){
        echo "Buzz";
    }
    echo "<br>";
}
}
fizzBuzz();

function largest($array){
    $num=$array[0];
    for($i=0 ; $i<count($array); $i++){
        if($array[$i]>$num){
            $num=$array[$i];
        }

    }
    echo $num;
}

largest([23,34,54,20,45]);

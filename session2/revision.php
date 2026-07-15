<?php

//      *
//     *** 
//    ***** 
//   ******* 

// stars =>> row * 2 -1
// row => 1      space=> 5   *
//row => 2      space=> 4   ***
//row => 3      space=> 3   *****
// row => 4      space=> 2  *******

$row = 5;
for($i =1 ; $i <= $row ; $i++){

    for($space=1 ; $space <= $row - $i ; $space ++){
        echo "&nbsp";
    }

        for($star=1 ;$star <=( $i * 2 -1) ;$star++){

            echo "*";
        }
    
    echo"<br>";
}

echo "<hr>";
//leep year 
//or not leep year

$year=2024;
if($year % 400 ==0){
    echo"leep year";
}elseif($year % 4==0 && $year %100 != 0){
    echo"leep year";
}else{
    echo"not leep year";
}

echo "<hr>";
$arr = [5,21,8,2,7];

$max2=$arr[0];
$max=$arr[0];
for($i=1 ; $i<count($arr);$i++){
    if($max<$arr[$i]){
        $max2 = $max; 
        $max = $arr[$i];

    }elseif($arr[$i] > $max2 && $arr[$i] <= $max){
        $max2 =$arr[$i];
    }

}

echo "Large number ".$max."<br>";
echo "Second Large number ".$max2."<br>";
echo "<hr>";
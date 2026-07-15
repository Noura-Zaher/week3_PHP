<?php

//array index == numeric

$student =["noura","hasan",20];
// print_r($student);
// echo "<br>";
// var_dump($student);
// $student[]= "ahmed";
// echo $student[3];
// $student[5]=7;
// print_r($student);
// echo $student[4];

//Associate Array

$students=
[
   [ "name"=>"noura",
    "age"=>24,
    "phone"=>[
        "23456",
        "23456789",
        "132435"
    ]],
    [
    "name"=>"hasan",
    "age"=>22,
    "phone"=>"01090626124"
    ]
];

foreach($students as $student){
    foreach($student as $key => $value){
        if(is_array($value) ){
            foreach($value as $val){
                echo $val;
                echo"<br>";
            }
        }else{
                echo $key ." : ".$value;
                echo"<br>";
            }
    }
}

// print_r($students);
// echo "<br>";
// echo $students[0]["name"];
// $students["gender"]="Female";
// echo "<br>";
// print_r($students);
// echo "<br>";  

//for
// for($i=0;$i<count($student);$i++)
// {
//     echo $student[$i];
//     echo "<br>";
// }

// //while
// $i = 0;
// while($i<count($student)){
//     echo "<br>";
//     $i++;
// }

// //do while
// $active = true;
// do {
//     echo "system is active . ";
//     echo "<br>";b  

// }while($active=true)

//foreach
foreach($student as $key => $value){
    echo $key . " : ". $value;
    echo"<br>";
}

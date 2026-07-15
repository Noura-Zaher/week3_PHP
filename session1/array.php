<?php

// $names=["Ali","noura",4,"hassan"];

// //index array

// echo $names[0];
// echo "<hr>";

// var_dump(value:$names);

// //count
// echo count($names);

// echo "<hr>";

// var_dump(value:$names);
// //append ->> creat

// $names[4]="azzat";

// $names[]="Ahmed";

// echo "<hr>";

// var_dump(value:$names);

// //Update

// $names[2]=true;
// echo "<hr>";

// var_dump(value:$names);

// //delete  (unset)

// unset($names[3] );
// echo "<hr>";

// var_dump(value:$names);

// for($i=0;$i<count($names);$i++){
//     echo "index [$i]".$names[$i]."<br>";
// }

// //assoclative array

// $users=[
//     "name"=>"noura",
//     "age"=>22,
//     "email"=>"@gamil.com"
// ];

// echo $users["name"];

// var_dump(value:$users);
// echo "<hr>";

// //creat

// $users["city"]="alismailia";

// var_dump(value:$users);

// echo "<hr>";

// //Update

// $users["age"]=20;

// var_dump(value:$users);
// echo "<hr>";

// //foreach
// foreach($users as $key => $users){
//     echo $key ."=>". $users."<br>";
// }

// //delete

// unset($user["age"]);


//mult array

// $users=[
//     "user1"=>[
//     "name"=>"noura",
//     "age"=>22,
//     "email"=>"@gamil.com"]
//     ,
//     "user2"=>[
//     "name"=>"hassan",
//     "age"=>20,
//     "email"=>"@gamil.com"]
// ];

// echo $users["user1"]["name"];

// foreach($users as $key => $users){
//     echo $key ."=>"."<br>";
//     foreach($users as $key => $users){
//         echo $key ."=>". $users."<br>";
//     }
//     echo "<hr>";
// }

// //create
// $users['user1']['courses']="php";
// var_dump(value:$users);
// echo "<hr>";

//  //delete
// unset( $users["user1"]["name"]);
// var_dump(value:$users);
// echo "<hr>";

// function sum($x,$y){
//     echo $x+$y."<br>";
// }
// Sum(1,3);

// echo "<br>";
// // function sum($x,$y,$z=0){
// //     echo $x+$y+$z."<br>";
// // }
// // Sum(1,3,3);

// //const
// const PI=3.14;
// echo PI;

//Example
$arr=["ahmed","ali","noura","esraa","Ezzat"];

//search  "Ezzat"
// founded -> msg founded
//not founted -> add to array -> print name
print_r($arr);
echo "<hr>";
$is_founded=true;
$name="Ezzat";
for($i=0;$i<count($arr);$i++){
    if($arr[$i] == $name){
        $is_founded=true;
}}

if($is_founded=true){
    echo "founded";
}else{
    echo "not founded";
    $arr[]=$name;
}

print_r($arr);

echo "<hr>";


$numbers=[1,2,3,4,5,6,7];
//odd % 2 =1
//even %2=0
$even=[];
$odd=[];
for($i=0;$i<count($numbers);$i++){
    if($numbers[$i] % 2 == 0){
        echo $numbers[$i]." is even.";
        $even[]=$numbers[$i];
        echo "<br>";
    }else{
        echo $numbers[$i]." is odd.";
        $odd[]=$numbers[$i];
        echo "<br>";
    }
}
echo "<hr>";

foreach($even as $key => $even){
    echo "$even <br>";
}
echo "<hr>";
foreach($odd as $key => $odd){
    echo "$odd <br>";
}
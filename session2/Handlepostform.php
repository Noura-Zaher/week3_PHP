<?php

if(isset($_POST["submit"])){  //check (isset)
    trim(htmlspecialchars(extract($_POST))); //catch
    //print
    // echo $name;
    // echo $email;
    // $id=$_GET["id"];
    // echo $id;

//Validation
//name (REquired ,string , 25)
$errors=[];

if(empty($name)){
    $errors[]="name is required .";
}elseif(!ctype_alpha($name)){
    $errors[]="name must be string";
}elseif(strlen($name)>25){
    $errors[]="name must be less than 25";
}

//name (REquired ,string , 25)
if(empty($email)){
    $errors[]="email is required .";
}elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    $errors[]="email not correct .";
}elseif(strlen($email)>25){
    $errors[]="email must be less than 25";
}

//password (REquired ,string , min 6)
if(empty($password)){
    $errors[]="password is required .";
}elseif(!ctype_alpha($password)){
    $errors[]="password must be string";
}elseif(strlen($password)<6){
    $errors[]="password must be more than 6";
}

//age (REquired ,number , 18-50)
if(empty($age)){
    $errors[]="age is required .";
}elseif(!is_numeric($age)){
    $errors[]="age is must be numeric .";
}elseif($age<18 ||$age>50 ){
    $errors[]="age is must be between 18 and 50 years .";
}

//gender(required ,[male,female])
$type=["male","female"];
if(empty($gender)){
    $errors[]="gender is required .";
}elseif(!in_array($gender,$type)){
    $errors[]="gender must be male or female value .";
}


if(empty($errors)){
    echo "sucsess";
}else{
    var_dump($errors);
}
}else{
    header("location: postform.php");
}
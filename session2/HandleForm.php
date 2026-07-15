<?php

var_dump($_GET);
echo "<hr>";

if(isset($_GET["submit"])){
$name=$_GET["name"];
$email=$_GET["email"];
//trim
$name = trim(htmlspecialchars($name));
$email=trim(htmlspecialchars($email));
echo "hello $name your email is $email ."."<hr>";
  
}else{
    header(header:"lacation : form.php");
}



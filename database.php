<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "concdb";
$conn = "";

$conn = mysqli_connect($servername , $username , $password , $database );

if(!$conn){
    echo "failed conection";
}
else{
     echo "";
}
?>
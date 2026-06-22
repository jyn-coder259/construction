<?php
session_start();

if($_SESSION['role'] !='admin'){
    die("Access Denied");
}
?>

<?php

include("database.php");

$id = $_GET['id'];

$sql = "DELETE FROM employee where id = $id";
$run = mysqli_query($conn , $sql);

if($run){
    header(" location:  index.php");
    exit();
}
else{
    header("location:  delete.php");
}
?>
<?php

include("database.php");

if(isset($_POST['Add'])){

    $Name = $_POST['Name'] ?? "";
    $Id_number = $_POST['Id_number'] ?? "";
    $Phone_number = $_POST['Phone_number'] ?? "";
    $Work_description = $_POST['Work_description'] ?? "";

    if(!empty($Name) && !empty($Id_number) && !empty($Phone_number) && !empty($Work_description)){

        $sql = "INSERT INTO employee (Name, Id_number, Phone_number, Work_description)
                VALUES ('$Name', '$Id_number', '$Phone_number', '$Work_description')";

        $run = mysqli_query($conn, $sql);

        if($run){
            echo "Record inserted successfully";
        }
        else{
            echo "SQL Error: " . mysqli_error($conn);
        }
    }
    else{
        echo "Please fill all the fields";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <h1> form</h1>
    <form action="" method="post">
    <label for="Name">Name:</label>
    <input  type="text" name="Name">
    <br><br>
    <label for="Id_number">Id_number:</label>
    <input  type="text" name="Id_number">
    <br><br>
    <label for="Phone_number">Phone_number:</label>
    <input  type="text" name="Phone_number">
    <br><br>
     <label for="Work_description">Work_description:</label>
    <input  type="text" name="Work_description">
    <br><br>
    <button class="btn btn-success"name ="Add">Add</button>
    </form>
    </div>
</body>
</html>
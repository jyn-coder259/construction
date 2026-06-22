<?php
session_start();

if($_SESSION['role'] !='admin'){
    die("Access Denied");
}
?>

<?php
include("database.php");

$id = (int)($_GET['id'] ?? 0);

$Name = "";
$Id_number = "";
$Phone_number = "";
$Work_description = "";

$sql = "SELECT * FROM employee WHERE id = $id";
$run = mysqli_query($conn, $sql);

if(!$run){
    die("SQL Error: " . mysqli_error($conn));
}

if($row = mysqli_fetch_assoc($run)){

    $id = $row['id'];
    $Name = $row['Name'];
    $Id_number = $row['Id_number'];
    $Phone_number = $row['Phone_number'];
    $Work_description = $row['Work_description'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container w-50" style="height:100vh;">
        <h1> Edit Form</h1>
    <form action="update.php" method="post">
    <input type="hidden" name= "id" value = "<?php echo $id?>">
    <label for="Name">Name:</label>
    <input  class= "form-control border-secondary" type="text"  value = "<?php echo $Name;?>" name="Name">
    <br><br>
    <label for="Id_number">Id_number:</label>
    <input  class= "form-control border-secondary"  type="text"value = "<?php echo $Id_number;?>" name="Id_number">
    <br><br>
    <label for="Phone_number">Phone_number:</label>
    <input class= "form-control border-secondary"   type="text" value = "<?php echo $Phone_number;?>" name="Phone_number">
    <br><br>
     <label for="Work_description">Work_description:</label>
    <input class= "form-control border-secondary"   type="text" value = "<?php echo $Work_description;?>" name="Work_description">
    <br><br>
    <button class="btn btn-success"name ="Edit">Edit</button>
    </form>
    </div>
</body>
</html>
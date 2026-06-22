<?php
session_start();
if(isset($_POST['login'])){

 include("database.php");
    $Name = $_POST['Name'] ?? "";
    $Password = $_POST['Password'] ?? "";

    $sql = "SELECT * FROM users 
    WHERE Name = '$Name' 
    AND Password = '$Password'";

    $run = mysqli_query($conn , $sql);
    if(!$run){
    die("Query failed: " . mysqli_error($conn));
}

    if(mysqli_num_rows($run) == 1){
        $row = mysqli_fetch_assoc($run);

        $_SESSION['user_id'] = $row['id'];
        $_SESSION['Name'] = $row['Name'];
        $_SESSION['role'] = $row['role'];

        header("location:  index.php");
        exit();
    }
    else{
        $error = "invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
</head>
<body>
    <div class="container w=50" style="justify-content:center; padding:50px;background:lightgray;">
    <h1 style="font-family:Times New Roman;text-align:center;">login form</h1>
    <form action="" method="post">
        <label for="Name">Name</label>
        <input class="form-control" type="text" name ="Name">
        <br><br>
        <label for="Password">Password</label>
        <input class="form-control" type="text" name ="Password">
        <br><br>
        <button type="submit" name = "login">login</button>
    </form>
    </div>
</body>
</html>
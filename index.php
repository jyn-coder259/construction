<?php
 session_start();
 $role = $_SESSION['role'] ?? '';

 if(!isset($_SESSION['role'])){
    header("location: login.php");
    exit();
 }

include("database.php");
$sql = "SELECT * FROM employee";
$run = mysqli_query( $conn , $sql);

if(!$run){
    die(mysqli_error($conn));
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee list</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
        <h1 style="text-align:center; background:lightblue;font-family:Times New Roman;">Edge construction employees list</h1>

        <div class="cards" style="display:grid;grid-template-columns: repeat(autofit , minmax(250px 1fr));">

            <div class="card">
             <h2>50</h2>
             <p>Total employees</p>
            </div>
           <div class="card">
           <h2>2</h2>
           <p>Supervisors</p>
           </div>
           <div class="card">
           <h2>1</h2>
           <p>Engineer</p>
           </div>
           <div class="card">
           <h2>10</h2>
           <p>New Employee</p>
           </div>
        </div>
        <a href="form.php" class="btn btn-primary">Register</a>
        <br>
          <form action="login.php"method ="post">
            <br>
            <input class="btn btn-primary" type="submit" name ="logout" value="logout">
          </form> 
        <table class =" table table-hover">
        <thead>
            <tr>
                <td><strong>id</strong></td>
                <td><strong>Name</strong></td>
                <td><strong>Phone_number</strong></td>
                <td><strong>Work_description</strong></td>
                <td><strong>Date_hired</strong></td>
                <td><strong>Actions</strong></td>
            </tr>
        </thead>
        <tbody>
            <?php
            while($row = mysqli_fetch_assoc($run)){
                ?>
                <tr>
                    <td><?php echo $row ['id'];?></td>
                    <td><?php echo $row ['Name'];?></td>
                    <td><?php echo $row ['Id_number'];?></td>
                    <td><?php echo $row ['Phone_number'];?></td>
                    <td><?php echo $row ['Work_description'];?></td>
                    <td><?php echo $row ['Date_hired'];?></td>
                    <td>
                      
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-success">
                              Edit
                              </a>
                              <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){ ?>
                               <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">
                              Delete
                              </a> 
                              <?php }?>
                              
                             
                              
                    </td>
                </tr>
                
                <?php
            }
            ?>
           
        </tbody>
        </table>
    </div>
</body>
</html>




 


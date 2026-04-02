<?php
   include "connection.php"; 
   // search
   if (isset($_POST['search'])) {
    $searchId = $_POST['searchId'];
    $sql = "SELECT * FROM plan WHERE id = $searchId";
    $result = mysqli_query($conn, $sql);

    if ($result->num_rows > 0) {
        
      $row = mysqli_fetch_assoc($result);
      $planduration = $row['planduration'];
      $amount = $row['amount'];

    } else {
        echo "Record not found";
        exit;
    }
}


   $sql = "SELECT * FROM plan";
    $result = mysqli_query($conn, $sql);

    if(isset($_POST['delete'])){
      $id = $_POST['id'];
      $sql = "Delete from plan where id = $id ";

        mysqli_query($conn, $sql);
        header('location: viewPlan.php');
    }



    
    
  ?>

<!-- search -->

<!DOCTYPE html>
<html lang="en">
<head>
    <title> Plan </title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    
    <h2> <a class="btn btn-primary" href="index.html" role="button"> BACK</a> </h2>

    
    <form method="post" action="">
        <div class="form-group">
            <h2><label for="searchId">Search Plan Details:</label></h2>
            <input type="text" class="form-control" name="searchId">
        </div>
        <button type="submit" name="search" class="btn btn-primary">Search</button>
    </form>

    <?php if (isset($row)) : ?>
        
      <div class="card">
        <div class="card-body">
            <h5 class="card-title"> Plan Information</h5>
            <div class="form-group">
                <label for="duration"> Duration: </label>
                <input type="text" class="form-control" value="<?php echo $planduration ?>" readonly>
            </div>
            <div class="form-group">
                <label for="amount"> Amount: </label>
                <input type="text" class="form-control" value="<?php echo $amount ?>" readonly>
            </div>

            
            
        </div>
    </div>
    <?php endif; ?>

    
    <form method="post" action="">
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
        
    </form>
    
</div>

</body>
</html>



<!DOCTYPE html>
<html lang="en">
<head>
  <title> Plan Details</title>
  <!-- <link rel = "stylesheet" href="viewMember.css"> -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> -->
  <link rel = "stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
    
<div class="container">




  <h1><strong> plan details </strong></h1><br>

  
  <table class="table table-success table-striped">
  
    <thead>
      <tr>
        
        <th> ID </th>
        <th> PLANDURATION </th>
        <th> AMOUNT </th>
        <th> OPERATION </th>
        
        
      </tr>
    </thead>
    <tbody>
      <tr>
          
      <?php
          if (mysqli_num_rows($result) > 0){ 
           while($row = mysqli_fetch_assoc($result))
           {
        
?>
            <td><?php echo $row['id']; ?> </td>
            <td><?php echo $row['planduration']; ?> </td>
            <td><?php echo $row['amount']; ?> </td>
        
           
           <!-- <td> <button class = "btn btn-warning"> <a href = "B2.php? id=
           <?php echo $row['id']; ?>"  > Delete </a> </button>  </td> -->
           
           <td>
           <form action="editPlan.php" method="post">
                            <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
                           <input type="submit" class="btn btn-secondary" value="Edit">
                        </form>
           
           <form action = "" method = "post">
           <input type = "hidden" name = "id" value= "<?php echo $row['id'] ?>" >
           <input type = "submit" name = "delete" class = "btn btn-primary" value = "Delete" >

           </form>
           
           </td>
              
        
 
           
        
      </tr>
      <?php
           }}
          else {
            
            echo "<td> No registered plan available </td>" ;
          
          
          
            }
            ?>


           
            
         

    </tbody>
  </table>
</div>

</body>
</html>





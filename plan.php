

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PLAN FORM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="package.css">

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </head>
  <body>
    <div class="container">
    <form action="" method ="post" >
        <div class="title"> Plan form</div>
        <h2> <a class="btn btn-primary" href="index.html" role="button"> BACK</a> </h2>
       
            <div class="user-details">
                <div class="input-box">
                    <span class="detail">Plan (months)</span>
                    <input type="text" name ="time" placeholder="Enter plan duration" required>                    
                </div>
               
                <div class="input-box">
                    <span class="detail">Amount</span>
                    <input type="text" name="amount" placeholder="Enter plan amount" required>                    
                </div>
               
                
                
            </div>
           
            <div class="button">
              <!-- <input type="submit" name="register " value= "Register" >  -->
              <input type="submit" name = "planregister"  value="Save">
              
            </div>
             <!-- <input type="submit" name = "register" value ="Register" > -->


        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
  

<?php
        include "connection.php";

        if(isset($_POST["planregister"])){
            // if($_SERVER['request_method'] == 'post'){
                
            
            // $Fullname = $_POST["fullName"];
            $planduration = $_POST["time"];
            $amount =  $_POST["amount"];
            // $password =  $_POST["password"];
            // $packagename =  $_POST["packagename"];

            // $conpass =  $_POST["confirmpassword"];

            //  $count = 0;
            //     $sql = "select name from package";
            //     $result = mysqli_query($conn, $sql);
            //     while($row = mysqli_fetch_assoc($result)){
            //         if($row["name"] == $_POST["name"]){
            //             $count = $count+1;
            //         }
            //     }
            
        $sql = "INSERT INTO plan(planduration, amount ) VALUES ('$planduration', '$amount')";
        if(mysqli_query($conn, $sql)){
           ?>
           <script type = "text/javascript">
        alert("registration successful");
        </script>
          <?php  
        }

        else{

            ?>
            <script type = "text/javascript">
              window.location= "gym.php";
            
        </script>
        <?php
        }

            }
            ?>
        <!-- if($count == 0){
     mysqli_query($conn, $sql);
        
    
        
          header('location: login.php'); -->
    
    
     <script type = "text/javascript">
    //     alert("registration successful");
    //     </script>
        
     <?php
    //     }
    //     else{
    // ?>
         <script type = "text/javascript">
    //      alert("user already registered");
    //      </script>
          <?php
    //     }
    //  }  
    //     ?>


    








</body>
</html>

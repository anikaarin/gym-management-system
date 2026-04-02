

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PACKAGE FORM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="package.css">

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </head>
  <body>
    <div class="container">
    <form action="" method ="post" >
        <div class="title"> Package form</div>
        <h2> <a class="btn btn-primary" href="index.html" role="button"> BACK</a> </h2>
       
            <div class="user-details">
                <div class="input-box">
                    <span class="detail">package name</span>
                    <input type="text" name ="name" placeholder="Enter package name" required>                    
                </div>
                <!-- <div class="input-box">
                    <span class="detail">Username</span>
                    <input type="text" name="username" placeholder="Enter your username" require>                    
                </div> -->
                <div class="input-box">
                    <span class="detail">Description</span>
                    <input type="text" name="des" placeholder="Enter package description" required>                    
                </div>
                <div class="input-box">
                    <span class="detail">Amount</span>
                    <input type="text" name ="amount" placeholder="Enter amount" required>                    
                </div>
                <!-- <div class="input-box">
                    <span class="detail">Password</span>
                    <input type="text" name="password" placeholder="Enter your password" required>                    
                </div> -->
                <!-- <div class="input-box">
                    <span class="detail">Confirm Password</span>
                    <input type="text" name="confirmpassword" placeholder="Confirm your password" require>                    
                </div> -->

                <!-- <div class="input-box">
                    <span class="detail">Package type</span>
                    <input type="text" name="packagename" placeholder="Enter package name" required>                    
                </div> -->
            </div>
            <!-- <div class="gender-details">
                <input type="radio" name="gender" id="dot-1">
                <input type="radio" name="gender" id="dot-2">
                <input type="radio" name="gender" id="dot-3">
                <span class="gender-title">Gender</span>
                <div class="category">
                  <label for="dot-1">
                    <span class="dot one"></span>
                    <span class="gender">Male</span>
                  </label>
                  <label for="dot-2">
                    <span class="dot two"></span>
                    <span class="gender">Female</span>
                  </label>
                  <label for="dot-3">
                    <span class="dot three"></span>
                    <span class="gender">Prefer not to say</span>
                  </label>  
                </div>
            </div> -->
            <div class="button">
              <!-- <input type="submit" name="register " value= "Register" >  -->
              <input type="submit" name = "packageregister"  value="Save">
              
            </div>
             <!-- <input type="submit" name = "register" value ="Register" > -->


        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
  

<?php
        include "connection.php";

        if(isset($_POST["packageregister"])){
            // if($_SERVER['request_method'] == 'post'){
                
            
            // $Fullname = $_POST["fullName"];
            $packagename = $_POST["name"];
            $description =  $_POST["des"];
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
            
        $sql = "INSERT INTO package (packagename, description, amount ) VALUES ('$packagename', '$description', '$amount')";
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

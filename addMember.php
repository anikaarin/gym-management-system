

<!DOCTYPE html>
    <html lang = "en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name = "viewport" content = "width= device-width, initial-scale= 1.0">
        
        <title>Member Entry </title>
        <link rel = "stylesheet" href="login.css">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    
    </head>

    <body>
        

        
        <div class="wrapper">
        <form action="" method="post">
        <h2> <a class="btn btn-primary" href="index.html" role="button"> BACK</a> </h2>
                <h1> Add Members</h1>
                
                <div class="input-box">
                    <input type="text" name= "name" placeholder="Enter name"
                    required>
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="email" name = "email" placeholder="Enter email"
                    required>
                    <i class='bx bxs-envelope'></i>
                </div>

                <div class="input-box">
                    <input type="text" name = "contact" placeholder="Enter contact"
                    required>
                    <i class='bx bxs-contact'></i>
                </div>


                    <!-- <div class="input-box">
                        <input type="password" name = "password" placeholder="password"
                        required>
                        <i class='bx bxs-lock-alt'></i>
                </div>  -->
                
                <div class="input-box">
                        <input type="address" name = "address" placeholder="Enter address"
                        required>
                        <i class='bx bx-current-location'></i>
                </div> 

               

                
                <button type="submit" name = "submit" class="btn"  > Save </button>
                
                

                <!-- <input type = "submit" name = "submit" class = "btn btn-primary" value = "Sign Up" > -->
                
                

        

                <!-- <div class="register-link">
                    <p> Already have an account? <a
                    href="login.php"> Login</a></p>
                </div> -->
            </form>
            

        </div>

        

        <?php
        include "connection.php";

        if(isset($_POST["submit"])){
            // if($_SERVER['request_method'] == 'post'){
            
            $name = $_POST["name"];
            // $password =  $_POST["password"];
            $email =  $_POST["email"];
            $contact =  $_POST["contact"];
            $address = $_POST["address"];

            $count = 0;
                $sql = "select name from users";
                $result = mysqli_query($conn, $sql);
                while($row = mysqli_fetch_assoc($result)){
                    if($row["name"] == $_POST["name"]){
                        $count = $count+1;
                    }
                }
            
        $sql = "INSERT INTO users (name,  email, contact, address) VALUES ('$name' , '$email', '$contact','$address')";
    if($count == 0){
        mysqli_query($conn, $sql);
        
    
        
        // header('location: login.php');
    ?>
    
    <script type = "text/javascript">
        alert("registration successful");
        </script>
        
    <?php
        }
        else{
    ?>
        <script type = "text/javascript">
        alert("user exists");
        </script>
        <?php
        }
    }  
        ?>

    
     
     



</body>

</html>
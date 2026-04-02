

<!DOCTYPE html>
<html lang = "en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name = "viewport" content = "width= device-width, initial-scale= 1.0">
    <title> login form  </title>
    <link rel = "stylesheet" href="login.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</head>

<body>
    <div class="wrapper">
        <form action="" method = "post">
            <h1> login</h1>
            <div class="input-box">
                <input type="text" placeholder="enter username" name ="name"
                required>
                <i class='bx bxs-user'></i>
            </div>

                <div class="input-box">
                    <input type="password" placeholder="enter password" name = "password"
                    required>
                    <i class='bx bxs-lock-alt'></i>
            </div>

            <div class="remember-forget">
                <label> <input type="checkbox"> Remember me</label>
                <a href="#"> forgot password?</a>
            </div>

            <button type="submit" name = "submit" class="btn"> login </button>

            <!-- <div class="register-link">
                <p> Don't have an account? <a
                href="signup.php"> Register</a></p>
            </div> -->
        </form>
    </div>

    <?php
    include "connection.php";

    if(isset($_POST["submit"])){
        
            $name = $_POST["name"];
            $password =  $_POST["password"];
            $count = 0;
         $sql = "SELECT * FROM admin WHERE name = '$name' and password= '$password' ";

        $result = mysqli_query($conn, $sql);
        $count = mysqli_num_rows($result);

        if($count == 0){
            ?>

        <script type = "text/javascript">
        alert("username and password doesn't match ");
        </script>
          
          <?php
        }
        else{

            ?>
            
            <script type = "text/javascript">
              window.location= "index.html";
            
        </script>
        <?php
        }

    }
    


    ?>
</body>

</html>
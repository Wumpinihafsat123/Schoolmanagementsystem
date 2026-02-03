<?php
    session_start();
    error_reporting(1);
    include('includes/connect.php');
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $email=$_POST['email'];
        $password=md5( $_POST['password']);
        $login = mysqli_query($conn, "SELECT * FROM users WHERE email ='$email' && password = '$password'");

        if(mysqli_num_rows($login) == 1){
            $user = mysqli_fetch_assoc($login);
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
             $_SESSION['user_id'] = $user['User_id'];


            header('location:dashboard.php');
            exit();
        }else{
            echo "<script>alert ('Something went wrong')</script>";
        }
    }
   

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/name.css">
    <style>
        .login_btn{
             background-color: blue;
             color:white;
             
        }
    .login_btn:hover{
        background-color: white ;
        color:gray ;
        cursor: pointer;
    }
    </style>
</head>
<body>
    
   <div class="login_form"> 
    <form action="" method="post">
        <h3>Login Form</h3>
        <input type="text" name="email" placeholder= "Enter Email Address:" ><br>
        <input type="text" name="password" placeholder= "Enter Password:" ><br>
        <input class="login_btn" type= "submit" value="Login">
                   
        
    </form>    
</div>

</body>
</html>


<?php
    session_start();

    include'includes/connect.php';

    if ($_SERVER["REQUEST_METHOD"]=="POST"){
        $full_name =$_POST['full_name'];
        $role =$_POST['role'];
        $email =$_POST['email'];
        $password =MD5($_POST['password']);
        $contact =$_POST['contact'];
        $identification_number =$_POST['identification_number'];
        $dob =$_POST['dob'];
        $image ="";

        if(!empty($_FILES['image']['name'])){
            $target_dir = "uploads/";

            if(!is_dir($target_dir)){
                mkdir($target_dir, 0777, true);
            }

            $filename = time()."_".basename($_FILES['image']['name']);

            $target_file = $target_dir . $filename;

            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            $allowed = ['jpg', 'jpeg', 'png', 'git'];

            if(in_array($imageFileType, $allowed)){
                move_uploaded_file($_FILES['image']['tmp_name'],$target_file);
                $image = $target_file;


            }else{
               echo "<script>alert ('invalid file extension.Allowed extensions: jpg, jpeg, png& git')</script>";
            }
        }else{
            echo "<script>alert ('No file submitted')</script>";
        }
        $check =mysqli_query($conn, "SELECT * FROM users WHERE email ='$email'");
        if (mysqli_num_rows($check) > 0){
            echo "<script>alert('Email already exist. Please change another one')</script>";
            exit();
        } 
        $add_user =$conn->prepare("INSERT INTO users(full_name , role, email, password, contact, identification_Number, dob, image ) VALUES(?,?,?,?,?,?,?,?)");
        $add_user->bind_param("ssssssss", $full_name, $role, $email, $password, $contact, $identification_number, $dob, $image);

        if($add_user->execute()){
            echo "<script>alert ('User added successfully')</script>";
            
        }else{
                "<script>alert ('User not added')</script>";
            }


        
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/name.css">
    <style>
        

    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar"><?php include 'includes/sidebar.php'?></div>
        <div class="content"><h3>Fill in user information.</h3>
        <form action="" method="post"enctype= "multipart/form-data">
            <div class="form-control">
            <label for="full_name">Fullname:</label>
            <input type = "text" name="full_name">
            <label for="role">Role: </label>
            <select name="role" id="role">
                <option value="">Select User Role</option>
                <option value="admin">Administrator</option>
                <option value="client">Client</option>

          </select>
        </div>
            <div class="form-control">
                <label for="email">Email:</label>
                <input type = "text" name="email">
                <label for="password">Password:</label>
                <input type = "text" name="password">
            </div>
            <div class="form-control">
                <label for="contact">Phone Number:</label>
                <input type = "text" name="contact">
                <label for="identification_number">ID Number:</label>
                <input type = "text" name="identification_number">
            </div>
        <div class="form-control">
                <label for="dob">Date of Birth:</label>
                <input type = "date" name="dob">
                <label for="image">User Photo:</label>
                <input type = "file" name="image">
        </div>
            <div class="submit_btn">
                <input type = "submit" name="Add User">
            </div>
            
            
        </form></div>
        

    </div>
</body>
</html>

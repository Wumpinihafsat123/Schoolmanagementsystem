<?php session_start();

    include 'includes/connect.php';
    $user_id = $_GET['id'];
    // ?? $_POST['id'] ?? null; 
    // if (!$user_id){
    //     echo "User ID is required.";
    // }

     $sql=mysqli_query($conn, "select * from users where user_id = '$user_id'" );
        if(mysqli_num_rows($sql)==1){
            $user_data= mysqli_fetch_assoc($sql);
        }


    if ($_SERVER["REQUEST_METHOD"]=="POST"){
        $full_name =$_POST['full_name'];
        $role =$_POST['role'];
        $email =$_POST['email'];
        $password =MD5($_POST['password']);
        $contact =$_POST['contact'];
        $identification_number =$_POST['identification_number'];
        $dob =$_POST['dob'];
        $password = $user_data['password'];
        if(!empty($_POST['password'])){
            $password=MD5($_POST['password']);
        }
        $image =$user_data['image'];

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
        }
        $upd = $conn->prepare("UPDATE users SET full_name=?, role=?, email=?, password=?, contact=?, identification_number=?, dob=?, image=? WHERE user_id =?");
        $upd->bind_param("ssssssssi", $full_name,$role, $email,$password,$contact,$identification_number,$dob,$image,$user_id);
        
        if($upd->execute()){
            echo "<script>alert('User data updated successfully!'); window.location='users.php'</script>";
        }else{
             echo "<script>alert('User not updated')</script>";
        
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
        label{
            width: 150px;
            margin-left: 12px;
        }
        .form-control{
            display: flex;
        }
        input{
            flex: 1;
            padding: 8px;
            margin: 4px;
        }
        select{
            flex:1;
            padding: 8px;
            margin: 4px;
        }
        form{
            margin:40px
        }
        h3{
            text-align: center;
        }
        .submit_btn{
            padding: 20px;
            margin-left: 500px;
            
        }
        .submit_btn input{
            padding: 8px 15px;
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">><?php include 'includes/sidebar.php'?></div>
        <div class="content">   <h3>Fill in user information.</h3>
        <form action="" method="post"enctype= "multipart/form-data">
            <input type = "hidden" name = "user_id"value= "<?= htmlspecialchars($user_data['user_id'])?>">
            <div class="form-control">
            <label for="full_name">Fullname:</label>
            <input type = "text" name="full_name" value= "<?= htmlspecialchars($user_data['full_name'])?>">
            <label for="role">Role: </label>
            <select name="role" id="role">
                <option value=" <?= htmlspecialchars($user_data['role'])?>"> <?= htmlspecialchars($user_data['role'])?></option>
                <option value="admin">Administrator</option>
                <option value="client">Client</option>

          </select>
        </div>
            <div class="form-control">
                <label for="email">Email:</label>
                <input type = "text" name="email"value= "<?= htmlspecialchars($user_data['email'])?>">
                <label for="password">Password:</label>
                <input type = "text" name="password" placeholder = "Leave empty if you don't want to change password "
            >
            </div>
            <div class="form-control">
                <label for="contact">Phone Number:</label>
                <input type = "text" name="contact"value= "<?= htmlspecialchars($user_data['contact'])?>">
                <label for="identification_number">ID Number:</label>
                <input type = "text" name="identification_number"value= "<?= htmlspecialchars($user_data['identification_number'])?>">
            </div>
        <div class="form-control">
                <label for="dob">Date of Birth:</label>
                <input type = "date" name="dob"value= "<?= htmlspecialchars($user_data['dob'])?>">
                <label for="image">User Photo:</label>
                <img src="<?= htmlspecialchars($user_data['image'])?>" alt=""style = "width:50px ; height:50px;" >
                <input type = "file" name="image">
        </div>
            <div class="submit_btn">
                <input type = "submit" name="Update User">
            </div>
            <a href="users.php">Back</a></div>
     
            
        </form>

    </div>
</body>
</html>

   
    
<?php 
session_start();
include 'includes/connect.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users Page</title>
     <link rel="stylesheet" href="css/name.css">
    <style>

      
        table{
            border-collapse: collapse;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar"><?php include 'includes/sidebar.php'?></div>
        <div class="content"> <table border="1">
            <thead>
                <th>Full Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>ID Number</th>
                <th>User Photo</th>
                    <?php

        if($_SESSION['role']=='admin'){
            ?>
           <th>Action</th>
            <?php
        }
        ?>
                
            </thead>
            <tbody>
                <?php

                $users = mysqli_query($conn, "SELECT * FROM users");
                if(mysqli_num_rows($users) > 0){
                    // $users = mysqli_fetch_assoc($data);
                    foreach($users as $user){
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($user['full_name']);?></td>
                            <td><?= htmlspecialchars($user['email']);?></td>
                            <td><?= htmlspecialchars($user['contact']);?></td>
                            <td><?= htmlspecialchars($user['identification_number']);?></td>
                            <td>
                                <img src="<?= htmlspecialchars($user['image']);?>" alt="" style="width:50px;height:50px;">
                            </td>
                            <?php

        if($_SESSION['role']=='admin'){
            ?>
           <td>
                                <a href ="edit_user.php?id=<?= htmlspecialchars($user['user_id']);?>">Edit User</a>
                                <a href ="delete_user.php?id=<?= htmlspecialchars($user['user_id'])?>"
                                onclick="return confirm('Are you sure you want to delete this user?')">Delete User</a>
                            </td>
            <?php
        }
        ?>
                            
                        </tr>
                        <?php
                    }
                }


                ?>
                
            </tbody>
        </table>
        
    </div>
</body></div>

<style>
   
</style>
</html>
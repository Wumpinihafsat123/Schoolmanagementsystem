<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            /* background-color: gray; */
        }
        li{
            margin:80px;
            list-style: none;
        }
        a{
            background-color:aliceblue;
            text-decoration:none;
            border: 2px white solid;
            border-radius: 15px;
            padding:8px 15px;

        }
        a:hover {
            background :blue;
            color: aliceblue;
            opacity: 0.3;
        }
    </style>
</head>
<body>
      <?php

        if($_SESSION['role']=='admin'){
            ?>
           <li><a href="add-user.php">Add User</a></li> 
            <?php
        }
        ?>
    <li><a href="users.php">View Users</a> </li>
    <li> <a href="logout.php">Logout</a></li>
 
</body>
</html>
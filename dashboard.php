<?php
session_start();
include 'includes/connect.php';
if(!isset($_SESSION ['email'])){
    header ('location:index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/name.css">
    <!-- <style>
        h2{
            text-align: center;
            color: gold;
        }
        a{
            color: black;
            border: 2px solid blue;
            padding: 8px 12px;
            background-color: white; 
            text-decoration: none;
            font-weight: bold;
            border-radius: 10px;
            
        }
        a:active{
            text-decoration: underline;
            color: blue;
        }
        a:hover{
            background-color: gray;
            color: white;
            cursor: pointer;
        }
        body{
            background-color: teal;
        }
    </style> -->
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <?php
                include 'includes/sidebar.php';
                
            ?>
        </div>
       
       <div class="content">
                    <h2>Welcome: <?= htmlspecialchars( $_SESSION['full_name']);?></h2>
                </div>
   

    </div>
      
</body>
</html>

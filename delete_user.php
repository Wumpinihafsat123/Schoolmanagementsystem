<?php

session_start();
include 'includes/connect.php';

$user_id = $_GET['id'];
$sql = mysqli_query($conn,"SELECT * FROM users WHERE user_id='$user_id'");
if(mysqli_num_rows($sql)==1){
    $del= mysqli_fetch_assoc($sql);
}else{
    echo "<script> alert('User not selected')</script>";
}

$delete=$conn->prepare("DELETE FROM users WHERE user_id =?");
$delete->bind_param("i",$user_id);
if($delete->execute()){
    echo "<script>alert('User data  deleted successfully!');window.location='users.php'</script>"; 
}else{
    echo "<script>alert('User data not deleted!');window.location='users.php'</script>";

}
?>
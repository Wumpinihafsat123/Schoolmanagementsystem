<?php
session_start();

// If the user already confirmed logout
if (isset($_GET['confirm']) && $_GET['confirm'] == 1) {

    // Destroy session
    session_unset();
    session_destroy();

    // After logout, show message and redirect
    echo "
    <script>
        alert('You have been logged out.');
        window.location.href = 'index.php';
    </script>";
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Logout</title>
</head>
<body>

<script>
// Ask for confirmation before logging out
if (confirm('Are you sure you want to logout?')) {
    window.location.href = 'logout.php?confirm=1';
} else {
    window.location.href = 'index.php';
}
</script>

</body>
</html>

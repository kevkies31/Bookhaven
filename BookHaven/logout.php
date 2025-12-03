<?php
session_start();          // resume the session
$_SESSION = [];           // remove all session variables
session_destroy();        // destroy the session

header("Location: login.php");  // go back to login page
exit();
?>
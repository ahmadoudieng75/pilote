<?php
include('./config.php');
$login=$_SESSION['thmane'];
session_unset();
session_destroy();
header('Location:login.php');
exit();




?>
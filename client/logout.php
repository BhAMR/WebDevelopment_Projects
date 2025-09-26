<?php
session_start();
unset($_SESSION['Username']);
unset($_SESSION['user_id']);

session_destroy();

header("Location:index.php");
exit;

?>

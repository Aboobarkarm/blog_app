<?php 
session_start(); 


unset($_SESSION['id']);
unset($_SESSION['name']);
unset($_SESSION['email']);
unset($_SESSION['user']); 

session_destroy();


header('Location: login_form.php');
exit;
?>

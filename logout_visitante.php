<?php
session_start();
unset($_SESSION['visitante']);
header("Location: inicio.php");
exit();
?>

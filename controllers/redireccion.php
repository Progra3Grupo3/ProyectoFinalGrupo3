<?php
session_start();

if (!isset($_SESSION['username'], $_SESSION['rol'])) {
header("Location: ../views/login.html");
exit(); }

switch ($_SESSION['rol']) {

case "Administrador":
header("Location: ../views/dashboardAdmin.php");
exit();

case "Operario":
header("Location: ../views/dashboardOperario.php");
exit();

case "Cliente":
header("Location: ../views/dashboardCliente.php");
exit();

default:
header("Location; ../views/login.html");
exit(); }
?>

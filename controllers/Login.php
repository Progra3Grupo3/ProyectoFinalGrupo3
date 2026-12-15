<?php

   session_start();
    $username = $_POST['user'] ?? '';
    $password = $_POST['clave'] ?? '';
    $rol = $_POST['rol'] ?? '';

    if ($username === "Melany" && $password === "2367" && $rol === "Administrador") {

      session_regenerate_id(true);
      $_SESSION['username'] = $username;
      $_SESSION['rol'] = $rol;
      
        header("Location: ../views/login.html#exitoso");
        exit();

   } else if ($username === "Marcos" && $password === "4963" && $rol === "Operario") {

      session_regenerate_id(true);
      $_SESSION['username'] = $username;
      $_SESSION['rol'] = $rol;

        header("Location: ../views/login.html#exitoso");
        exit (); 

   } else if ($username === "Jorge" && $password === "7436" && $rol === "Cliente") {

      session_regenerate_id(true);
      $_SESSION['username'] = $username;
      $_SESSION['rol'] = $rol;
        header("Location: ../views/login.html#exitoso");
        exit ();

   } else {

      header("Location: ../views/login.html?error=1");
      exit(); }
?>
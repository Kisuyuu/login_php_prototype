<?php
  $host = "localhost";
  $user = "root";
  $pass = "";
  $db = "usuarios_db";

  $conn = mysqli_connect($host, $user, $pass, $db);

  if(!$conn){
    die("Erro na conexão: " . mysqli_connect_error());
  }
?>
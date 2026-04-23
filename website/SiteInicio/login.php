<?php
session_start(); 
include("../config/conexao.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Usando Prepared Statements para segurança
    $stmt = mysqli_prepare($conn, "SELECT nome_usuario, senha_usuario FROM usuario WHERE email_usuario = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($senha, $user['senha_usuario'])) {
            $_SESSION['usuario'] = $user['nome_usuario'];
            header("Location: ../SiteMeio/dashboard.php");
            exit();
        }
    }
    echo "Email ou senha incorretos!";
}
?>
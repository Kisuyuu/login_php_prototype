<?php

include("../config/conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $senha = $_POST["senha"];
    $confirmar = $_POST["confirmar_senha"];

    if ($senha != $confirmar) {
        echo "As senhas não coincidem";
    } else {
        $email = $_POST['email'];
        $nome = $_POST['nome']; 

        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        
        $sql = "INSERT INTO usuario (email_usuario, nome_usuario, senha_usuario) 
                VALUES ('$email', '$nome', '$senhaHash')";

        
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php");
            exit();
        } else {
            echo "Erro: " . mysqli_error($conn); 
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="cadastro.php" method="post">
        <input type="text" name="nome" placeholder="Insira o Nome"><br><br>
        <input type="email" name="email" placeholder="Insira o Email"><br><br>
        <input type="password" name="senha" placeholder="insira a Senha"><br><br>
        <input type="password" name="confirmar_senha" placeholder="confirme a Senha"><br><br>

        <button type="submit">cadastrar</button>
    </form>
</body>
</html>
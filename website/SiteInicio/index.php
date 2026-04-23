<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>site</title>
    <link rel="stylesheet" href="../assets/style_index.css">
</head>
<body>

    <div class="main-container">
        <h1 class="titulo-topo">Seja bem vindo ao site</h1>

        <div class="content-wrapper">
            <div class="secao-imagem">
                <img src="../assets/background.png" alt="Grupo de trabalhadores">
            </div>

            <div class="secao-login">
                <div class="card-login">
                    <h2>Entre em sua conta e comece hoje a usar o site</h2>

                    <form action="login.php" method="post">
                        <input type="email" name="email" placeholder="Insira seu Email" required>
                        <input type="password" name="senha" placeholder="Insira sua senha" required>
                        
                        <button type="submit" class="btn-entrar">Entrar</button>
                    </form>

                    <div class="botoes-extras">
                        <a href="#" class="link-esqueci">Esqueci a senha</a>
                        <hr class="divisor">
                        <a href="cadastro.php" class="btn-cadastro">Criar nova conta</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
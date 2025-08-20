<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Boas-Vindas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121212;
            color: #E0E0E0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            flex-direction: column; /* Organiza os itens em coluna */
        }
        .message-box {
            background-color: #1E1E1E;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
            width: 350px;
            text-align: center;
        }
        h1 {
            color: #FF5252;
        }
        .back-link {
            margin-top: 20px;
        }
        .back-link a {
            color: #FF5252;
            text-decoration: none;
            font-size: 16px;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <?php
        // A superglobal $_GET é um array que contém todos os dados enviados pelo método GET.
        // 'isset' verifica se a variável 'nomeUsuario' existe no array $_GET.
        if (isset($_GET['nomeUsuario'])) {
            // 'htmlspecialchars' converte caracteres especiais em entidades HTML,
            // prevenindo ataques de Cross-Site Scripting (XSS).
            $nome = htmlspecialchars($_GET['nomeUsuario']);
            echo "<h1>Olá, $nome! Seja bem-vindo(a).</h1>";
        } else {
            // Se o nome não foi enviado (acesso direto, por exemplo), exibe uma mensagem de erro.
            echo "<h1>Erro: Nome de usuário não fornecido.</h1>";
        }
        ?>
    </div>
    <div class="back-link">
        <a href="index.html">Voltar para o Formulário</a>
    </div>
</body>
</html>
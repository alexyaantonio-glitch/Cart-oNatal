<?php
session_start();

// se o usuario não estiver com o login correto,
// volta para a tela de login
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Painel</title>
    <style>
        /* Estilos do Cartão Natalino */
        .cartao-natal {
            background: linear-gradient(135deg, #a71d2a 0%, #6b0f1a 100%);
            color: #ffffff;
            border-radius: 15px;
            padding: 30px;
            margin: 30px auto;
            max-width: 450px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            border: 3px solid #d4af37; /* Borda dourada */
            position: relative;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .cartao-natal::before {
            content: "🎄";
            font-size: 40px;
            display: block;
            margin-bottom: 10px;
        }

        .cartao-natal h2 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #d4af37; /* Texto dourado */
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        .cartao-natal p {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .decoracao-neve {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
            letter-spacing: 5px;
            margin-bottom: 15px;
        }

        /* Estilização da Imagem da Meia */
        .imagem-natal {
            max-width: 120px;
            height: auto;
            display: block;
            margin: 0 auto;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <main class="container">
        <!--INSIRA O NOME DO USUARIO LOGADO AQUI-->
        <h1>Bem-vindo(a), <?= htmlspecialchars($_SESSION["nome"]) ?>!</h1>
        <p>Você está logado no sistema</p>

        <!-- CARTÃO NATALINO -->
        <section class="cartao-natal">
            <h2>Feliz Natal, <?= htmlspecialchars($_SESSION["nome"]) ?>! 🎅 ✨</h2>
            <p>
                Desejamos que esta época mágica seja repleta de paz, amor e alegria ao lado de quem você ama. 
                Agradecemos por fazer parte do nosso sistema este ano!
            </p>
            <div class="decoracao-neve">❄️ ❄️ ❄️ ❄️ ❄️</div>
            
            <!-- Imagem adicionada no final do cartão -->
            <img src="img/guirlanda.jpg" alt="Meia de Natal" class="imagem-natal">
        </section>

        <form action="logout.php" method="post">
            <button type="submit">Sair</button>
        </form>
    </main>
</body>
</html>

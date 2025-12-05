<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./img/SaborWeb.png" type="image/x-icon">
    <title>S A B O R W E B</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        }

        body {
            background-color: #FFBD59;
            width: 100%;
            min-height: 100vh;
        }

        .conteudo {
            display: flex;
            width: 100%;
            height: 100vh;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .logo {
            width: 500px;
            margin-bottom: 20px;
        }

        .botoes {
            display: flex;
            gap: 20px;
        }

        .botoes a {
            text-decoration: none;
            background-color: white;
            color: #FFBD59;
            padding: 15px 30px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 18px;
            transition: 0.3s;
            border: 2px solid white;
        }

        .botoes a:hover {
            background-color: transparent;
            color: white;
            border: 2px solid white;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="conteudo">
        <img src="./img/logo.png" alt="logo" class="logo">
        <div class="botoes">
            <a href="home-cli.php">Cardápio Online</a>
            <a href="gerenciador.php">Gerenciador</a>
        </div>
    </div>
</body>
</html>

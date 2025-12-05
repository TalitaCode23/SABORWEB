<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="4; url=./index.php">
    <link rel="shortcut icon" href="./img/SaborWeb.png" type="image/x-icon">
    <title>S A B O R W E B</title>
    <style>

    * {
      background-color: #FFBD59;
      font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
      overflow: hidden;
      margin: 0;
      padding: 0;
    }

    .conteudo {
        width: 100%;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }

    .animacaoimg {
        animation: zoom-fade-in 2s ease forwards;
    }

    @keyframes zoom-fade-in {
        0% {
            transform: scale(0.2);
            opacity: 0;
        }
        60% {
            transform: scale(1.1);
            opacity: 1;
        }
        100% {
            transform: scale(1);
        }
    }

    img {
        width: 600px;
    }

    </style>
</head>
<body>
    <div class="conteudo">
        <img src="./img/logo.png" alt="logo" class="animacaoimg">
    </div>
</body>
</html>

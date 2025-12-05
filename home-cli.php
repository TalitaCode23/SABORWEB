<?php
include 'conexao.php';

$result = $mysqli->query("SELECT * FROM comidas ORDER BY nome");
if (!$result) {
    echo "Erro ao carregar o cardápio: " . $mysqli->error;
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SaborWeb - Cardápio Online</title>
  <link rel="stylesheet" href="css/home-cli.css">
  <link rel="shortcut icon" href="./img/saborweb.png" type="image/x-icon">
</head>
<body>

  <nav>
    <div class ="logo">
    <img src="./img/carnes.png" alt="Carnes" class="icon">
    <h2>SaborWeb</h2>
    </div>
    <ul>
      <li><a href="carnes.php">
        <img src="./img/bife.png" alt="Carnes" class="icon">
        <span>Carnes</span>
      </a></li>

      <li><a href="vegetariano.php">
        <img src="./img/salada.png" alt="Vegetariano" class="icon">
        <span>Vegetariano</span>
      </a></li>

      <li><a href="sobremesas.php">
        <img src="./img/sobremesa.png" alt="Sobremesa" class="icon">
        <span>Sobremesas</span>
      </a></li>

      <li><a href="bebidas.php">
        <img src="./img/bebida.png" alt="Bebidas" class="icon">
        <span>Bebidas</span>
      </a></li>

      <li><a href="index.php">
        <img src="./img/sair.png" alt="Sair" class="icon">
        <span>Sair</span>
      </a></li>
    </ul>
  </nav>

  <main>

    <section id="pratos-principais">
      <h3>Pratos Principais</h3>

      <div class="cardapio">

        <div class="card">
          <img src="./img/parmegiana.jpg" alt="Filé à Parmegiana">
          <h4>Filé à Parmegiana</h4>
          <p>Acompanhado de arroz branco e batata frita.</p>
          <span class="preco">R$ 39,90</span>
        </div>

        <div class="card">
          <span class="tag">🔥 Mais pedido</span>
          <img src="./img/salmao.jpg" alt="Salmão Grelhado">
          <h4>Salmão Grelhado</h4>
          <p>Com molho de maracujá e legumes salteados.</p>
          <span class="preco">R$ 52,90</span>
        </div>

        <div class="card">
          <img src="./img/lasanha-de-berinjela.jpg" alt="Lasanha de Berinjela">
          <h4>Lasanha de Berinjela</h4>
          <p>Queijo, tomate e manjericão. 100% vegetariano.</p>
          <span class="preco">R$ 32,90</span>
        </div>

      </div>
    </section>

    <section class="novidades" id="novidades">
      <h3>Novidades da Casa</h3>

      <div class="cardapio">

        <?php while($comida = $result->fetch_assoc()): ?>
      <div class="card">
        <?php if (!empty($comida['imagem'])): ?>
          <img src="<?php echo $comida['imagem']; ?>" alt="Imagem da comida" style="max-width:100%; border-radius:10px; margin-bottom:15px;">
        <?php else: ?>
          <img src="./img/default.jpg" alt="Imagem não disponível">
        <?php endif; ?>
        <h4><?php echo htmlspecialchars($comida['nome']); ?></h4>
        <p><?php echo htmlspecialchars($comida['descricao']); ?></p>
        <span class="preco">R$ <?php echo number_format($comida['preco'], 2, ',', '.'); ?></span>
      </div>
    <?php endwhile; ?>
      </div>
    </section>
  </main>
</body>
</html>

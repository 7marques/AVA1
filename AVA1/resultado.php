<?php
$nome = $_POST['nome'];
$matricula = $_POST['matricula'];
$nota1 = floatval($_POST['nota1']);
$nota2 = floatval($_POST['nota2']);

$media = ($nota1 + $nota2) / 2;

if ($media >= 7) {
    $status = "Aprovado";
} elseif ($media >= 4) {
    $status = "Prova Final";
} else {
    $status = "Reprovado";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Resultado</title>
</head>
<body>
  <h2>Resultado do Aluno</h2>
  <p><strong>Nome:</strong> <?php echo htmlspecialchars($nome); ?></p>
  <p><strong>Matrícula:</strong> <?php echo htmlspecialchars($matricula); ?></p>
  <p><strong>Média:</strong> <?php echo number_format($media, 1, ',', '.'); ?></p>
  <p><strong>Status:</strong> <?php echo $status; ?></p>

  <br>
  <a href="formulario.html">Voltar ao formulário</a>
</body>
</html>

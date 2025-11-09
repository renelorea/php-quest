<?php
session_start();
$preguntas = json_decode(file_get_contents("data/preguntas.json"), true);
$indice = $_SESSION['indice'] ?? 0;
$_SESSION['respuestas'] = $_SESSION['respuestas'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['respuestas'][] = $_POST['respuesta'];
    $indice++;
    $_SESSION['indice'] = $indice;
}

if ($indice >= count($preguntas)) {
    header("Location: resultado.php");
    exit;
}

$actual = $preguntas[$indice];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Desafío <?= $indice + 1 ?></title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
  <h2>🗺️ Reino: <?= $actual['reino'] ?></h2>
  <h3>🧩 Desafío <?= $indice + 1 ?>: <?= $actual['titulo'] ?></h3>
  <form method="post">
    <p><?= nl2br($actual['pregunta']) ?></p>
    <?php foreach ($actual['opciones'] as $letra => $opcion): ?>
      <label><input type="radio" name="respuesta" value="<?= $letra ?>" required> <?= $letra ?>) <?= $opcion ?></label><br>
    <?php endforeach; ?>
    <button type="submit">Responder</button>
  </form>
</body>
</html>

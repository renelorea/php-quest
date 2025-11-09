<?php
session_start();
$preguntas = json_decode(file_get_contents("data/preguntas.json"), true);
$respuestas = $_SESSION['respuestas'] ?? [];
$aciertos = 0;

foreach ($preguntas as $i => $pregunta) {
    if ($respuestas[$i] === $pregunta['respuesta']) {
        $aciertos++;
    }
}

session_destroy();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado Final</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
  <h1>🏆 ¡Aventura completada!</h1>
  <p>🎉 Has respondido correctamente <?= $aciertos ?> de <?= count($preguntas) ?> desafíos.</p>
  <p>📜 Tu calificación es: <strong><?= $aciertos * 4 ?> / 100</strong></p>
  <a href="index.php" class="boton">🔁 Volver a jugar</a>
</body>
</html>

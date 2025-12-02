<!DOCTYPE html>
  <html>
    <head>
      <meta charset="utf-8">
      <title>Exercio 3</title>
    </head>
    <body>
      <form action = "exe3.php" method="POST">
    A <input type = "text" name = "frase">
    <button type="submit">Enviar</button>
      </form>

<?php
    $a = $_REQUEST['frase'];
      if ($a == strtoupper($a)) {
        echo "Está maiúscula";
      } elseif ($a == strtolower($a)) {
        echo "Está minúsculo";
      } elseif ($a>= 18) {
        echo "A frase está maiúscula e minúscula";
        }
?>
    </body>
  </html>
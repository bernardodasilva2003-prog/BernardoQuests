<!DOCTYPE html>
  <html>
    <head>
      <meta charset="utf-8">
      <title>Exercio 4</title>
    </head>
    <body>
      <form action = "exe4.php" method="POST">
        <label>Digite um nome</label>
    <input type = "text" name = "nome">
    <button type="submit">Enviar</button>
      </form>

<?php
    $a = $_REQUEST['nome'];
      $pt = substr($a, 0, 1);
    if ($pt == 'a') {
      echo "O nome começa com A";
    } else {
      echo "O nome não começa com A";
    }
    ?>
    </body>
  </html>
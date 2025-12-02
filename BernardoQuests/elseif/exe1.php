<!DOCTYPE html>
  <html>
    <head>
      <meta charset="utf-8">
      <title>Exercio 1</title>
    </head>
    <body>
      <form action="exe1.php" method="POST">
          <label>Digite um numero</label>
          <input type="number" name="a">
        <button type="submit">Enviar</button>
      </form>

      <?php
        $a = $_REQUEST['a'];
         if ($a>0) {
            echo "$a é positivo";
          } elseif ($a < 0) {
            echo "$a é negativo";
          } else {
            echo "$a é zero";
          }

      ?>

    </body>
  </html>
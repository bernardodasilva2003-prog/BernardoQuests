<!DOCTYPE html>
  <html>
    <head>
      <meta charset="utf-8">
      <title>Exercio 2</title>
    </head>
    <body>
      <form action="exe2.php" method="POST">
          <label>Digite sua idade</label>
          <input type="number" name="a">
        <button type="submit">Enviar</button>
      </form>

      <?php
         $a = $_REQUEST['a'];
          if ($a<12) {
            echo "Criança";
          } elseif ($a >= 12 && $a<=17 ) {
            echo "Adolescente";
          } elseif ($a>= 18) {
            echo "Adulto";
            }
      ?>

    </body>
  </html>
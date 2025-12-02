<!DOCTYPE html>
  <html>
    <head>
      <meta charset="utf-8">
      <title>Exercio 5</title>
    </head>
    <body>
      <form action="exe5.php" method="POST">
          <label>Digite um número: </label>
          <input type="number" name="a">
        <button type="submit">Enviar</button>
      </form>

      <?php
         $a = $_REQUEST['a'];
          	if ($a % 2 == 0) {
            print $a . " é par";
            }else{
              print $a . " é impar";
            }
      ?>

    </body>
  </html>
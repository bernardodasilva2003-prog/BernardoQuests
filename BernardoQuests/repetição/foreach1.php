<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>foreach 1</title>
  </head>
  <body>
   <?php
      $numeros = range(1, 10);
      foreach($numeros as $numero){
       print $numero . "<br>";
      }
       ?>

  </body>
</html>

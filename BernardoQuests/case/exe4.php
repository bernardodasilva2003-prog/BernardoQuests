<!DOCTYPE html>
  <html>
    <head>
      <meta charset="utf-8">
      <title>Exercio 4</title>
    </head>
    <body>
<form action="exe4.php" method="GET">
    A<input type="number" name="a">
    <select name="op">
        <option value="som">(+)</option>
        <option value="sub">(-)</option>
        <option value="mul">(*)</option>
        <option value="div">(/)</option>
    </select>
    B<input type="number" name="b">
    <button type="submit">Enviar</button>
</form>
<?php
    $a = $_GET['a'];
    $b = $_GET['b'];
    $op= $_GET['op'];
    switch ($op) {
        case 'som':
            $result = $a + $b;
            print "$a + $b = $result";
            break;
        case 'sub':
            $result = $a - $b;
            print "$a - $b = $result";
            break;
        case 'mul':
            $result = $a * $b;
            print "$a * $b = $result";
            break;
         case 'div':
            $result = $a / $b;
            print "$a / $b = $result";
            break;
        default:
           echo "Tente novamente";
            break;
    }
    ?>
      </body>
  </html>
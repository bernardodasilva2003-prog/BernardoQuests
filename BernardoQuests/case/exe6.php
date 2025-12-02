<!DOCTYPE html>
  <html>
    <head>
      <meta charset="utf-8">
      <title>Exercio 6</title>
    </head>
    <body>
<form action = "exe6.php" method = "GET">
    <label> Digite a idade: </label>
    <input type = "number" name = "idade">
    <button  type= "submit"> Enviar </button>
</form>
  <?php
  $idade=$_REQUEST['idade'];
    switch ($idade) {
      case ($idade >= 1  && $idade <= 13);
        print "Criança";
			break;
		case ($idade >= 14 && $idade <= 17);
			print "Adolescente";
			break;
		case ($idade >= 18 && $idade <= 60);
			print "Adulto";
			break;
		default:
			print "Idoso";
			break;
    }
    ?>
      </body>
  </html>
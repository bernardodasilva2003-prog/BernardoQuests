  <!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Exercício 10</title>
  </head>
      <body>
    <form action="exe10.php" method="POST">
      <label>Escolha um numero de 1 até 12: </label>
      <input type="number" name="mes" min="1" max="12">
      <button type="submit">Enviar</button>
    </form>

    <?php
    $mes =$_REQUEST['mes'];
      switch ($mes) {
        case 4:  // Abril
        case 6:  // Junho
        case 9:  // Setembro
        case 11: // Novembro
            $dias = "O mês $mes tem 30 dias.";
            break;

        case 1:  // Janeiro
        case 3:  // Março
        case 5:  // Maio
        case 7:  // Julho
        case 8:  // Agosto
        case 10: // Outubro
        case 12: // Dezembro
            $dias = "O mês $mes tem 31 dias.";
            break;

        case 2:  // Fevereiro
            $dias = "O mês $mes é Fevereiro e tem 28 ou 29 dias (depende se o ano é bissexto).";
            break;

        default:
            $dias = "Número de mês inválido. Por favor, digite um valor entre 1 e 12.";
            break;
    }
    echo "<p>$dias</p>";

    ?>
      </body>
</html>
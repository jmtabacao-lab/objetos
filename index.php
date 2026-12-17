<?php
$titulo = "POO - Essencial";

class Pessoa {
public string $name= "Rowan";

private int $idade= 71;

public string $corCabelo= "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?> </title>
</head>
<body>
  <h1><?php echo $titulo; ?></h1>  
<div>
    <?php
    $pessoa1 = new Pessoa();
    var_dump($pessoa1);
echo "<br>";
$pessoa1->nome = "Arnold";
$pessoa1->idade = 79;
var_dump(value: $pessoa1);
$pessoa1->corCabelo = "Cinzento";
    ?>
</div>
</body>
</html>
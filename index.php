<?php
$titulo = "POO - Essencial";

class Pessoa {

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
    $RowanA = new Pessoa();
    var_dump($RowanA);

    ?>
</div>
</body>
</html>
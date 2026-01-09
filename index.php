<?php include('voiture.php');?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $clio = new Voiture('bleu', '30', 'jsp', '60',);
    

    $clio->roule(100);
    $clio->allumerPhares();
    $clio->tableau_de_bord();
    $clio->station_essence();
    $clio->tableau_de_bord();
    ?>
</body>
</html>
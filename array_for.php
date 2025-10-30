<?php 
$buah = [
    "Apel", "Jeruk", "Mangga", "Pisang" , "Anggur" ]; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p style= "margin-bottom : 0;">Nama Buah: </p>
<ol style= "margin-top : 0;">
    <?php for($i=0; $i<count($buah); $i++ ) { ?>
        <li>
            <?php echo $buah[$i]; ?>
        </li>
    <?php } ?>
</ol>
</body>
</html>

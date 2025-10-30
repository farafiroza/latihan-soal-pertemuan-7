<?php
    $nilai = [
        ["nama" => "Jaka","tugas" => 80, "uts" => 75, "uas" => 85],
        ["nama" => "Sinta","tugas" => 90, "uts" => 88, "uas" => 92],
        ["nama" => "Budi","tugas" => 70, "uts" => 65, "uas" => 78]
    ];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>array associative</title>
</head>
<body>
    <?php foreach($nilai as $nl) : ?>
            Nama : <?= $nl["nama"]; ?> 
            <br>
            Nilai Tugas : <?= $nl["tugas"]; ?>
            <br>
            Nilai UTS : <?= $nl["uts"]; ?>
            <br>
            Nilai UAS : <?= $nl["uas"]; ?>
            <br>
            ------------------------- <br>
    <?php endforeach; ?>
</body>
</html>
<?php
    $mahasiswa = [
        ["Jaka", "22001", "Informatika"],
        ["Sinta", "22002", "Sistem Informasi"],
        ["Budi", "22003", "Teknik Komputer"]
    ];
?>
<!--  border = 1, cellpadding = 5, cellspacing = 0) -->
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array 2 dimensi</title>
 </head>
 <body>
    <table border = "1" cellpadding = "5" cellspacing = "0">
        <tr>
            <th>
                No
            </th>
            <th>
                Nama
            </th>
            <th>
                NIM
            </th>
            <th>
                Jurusan
            </th>
        </tr>
    
        <?php $no = 1; ?>
    <?php foreach($mahasiswa as $mhs):?> 
        <tr>
            <td>
                <?= $no++; ?>
            </td>
            <td>
                <?= $mhs[0] ?>
            </td>
            <td>
                <?= $mhs[1] ?>
            </td>
            <td>
                <?= $mhs[2] ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
        
        

 </body>
 </html>
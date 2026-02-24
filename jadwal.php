<!DOCTYPE html>
<html>
<head>
<title>Jadwal Pelajaran</title>
<link rel="stylesheet" href="style.css">
</head>

<link rel="stylesheet" href="style.css">

<style>
body{
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #f3e8ff, #e9d5ff);
}

h1{
    text-align: center;
    color: #6b21a8;
}

table{
    border-collapse: collapse;
    width: 90%;
    margin: 20px auto;
    background: #faf5ff;
}

th{
    background: #c4b5fd;
    color: #4c1d95;
}

td, th{
    border: 1px solid #ddd6fe;
    padding: 10px;
    text-align: center;
}

tr:nth-child(even){
    background: #f3e8ff;
}

tr:hover{
    background: #e9d5ff;
}

a{
    text-decoration: none;
    color: #7e22ce;
    font-weight: bold;
}

a:hover{
    color: #4c1d95;
}
</style>

<body>

<h1>Jadwal Pelajaran X PPLG 2</h1>

<?php

$jam = [
1 => "07.00 - 07.45",
2 => "07.45 - 08.30",
3 => "08.30 - 09.15",
4 => "09.30 - 10.15",
5 => "10.15 - 11.00",
6 => "11.00 - 11.45",
7 => "12.30 - 13.15",
8 => "13.15 - 14.00",
9 => "14.00 - 14.45",
10 => "14.45 - 15.30"
];

$jadwal = [
1 => ["MTK","IPAS","PGD","POR","INF"],
2 => ["MTK","IPAS","PGD","POR","INF"],
3 => ["SJR","IPAS","PGD","POR","KKA"],
4 => ["PABP","IPAS","PGD","SJR","KKA"],
5 => ["PABP","PPS","PGD","BNG","IPAS"],
6 => ["PABP","PPS","PGD","BNG","IPAS"],
7 => ["BNG","BJW","GIM","MTK","PGD"],
8 => ["BNG","BJW","GIM","MTK","PGD"],
9 => ["BIN","SNM","GIM","BIN","-"],
10 => ["BIN","SNM","GIM","BIN","-"]
];

?>

<table border="1" cellpadding="10">
<tr>
<th>Jam</th>
<th>Waktu</th>
<th>Senin</th>
<th>Selasa</th>
<th>Rabu</th>
<th>Kamis</th>
<th>Jumat</th>
</tr>

<?php foreach($jadwal as $i => $hari): ?>

<tr>
<td><?= $i ?></td>
<td><?= $jam[$i] ?></td>
<td><?= $hari[0] ?></td>
<td><?= $hari[1] ?></td>
<td><?= $hari[2] ?></td>
<td><?= $hari[3] ?></td>
<td><?= $hari[4] ?></td>
</tr>

<?php 
// ISTIRAHAT setelah jam 3 dan 6
if($i == 3 || $i == 6): 
?>

<tr>
<td colspan="7" style="text-align:center; font-weight:bold;">
ISTIRAHAT
</td>
</tr>

<?php endif; ?>

<?php endforeach; ?>

</table>

<br>
<a href="index.php">Kembali ke Biodata</a>

</body>
</html>
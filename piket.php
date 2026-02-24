<!DOCTYPE html>
<html>
<head>
<title>Jadwal Piket</title>
<link rel="stylesheet" href="style.css">

<style>
h1{
    text-align: center;
    color: #6b21a8;
}

a{
    text-decoration: none;
    color: #7e22ce;
    font-weight: bold;
}

a:hover{
    color: #4c1d95;
}

/* highlight nama kamu */
.saya{
    background: #e9d5ff;
    font-weight: bold;
    color: #6b21a8;
}

/* style tabel ungu pastel */
table{
    border-collapse: collapse;
    width: 80%;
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
</style>

</head>

<body>

<h1>Jadwal Piket Kelas</h1>

<table border="1" cellpadding="10">
<tr>
<th>Hari</th>
<th>Nama</th>
</tr>

<tr>
<td>Senin</td>
<td>
Cindy, Nata, Tsabita, Naila, Kartika, Rasya, Yusuf, Habibi
</td>
</tr>

<tr>
<td>Selasa</td>
<td>
Keisha, Shafanira, Aurora, Sila, Syauqi, Nail, Wahyu
</td>
</tr>

<tr>
<td>Rabu</td>
<td>
Anin, Shifa, Tania, Fasya, Eka, Dzaky, Vino
</td>
</tr>

<tr>
<td>Kamis</td>
<td>
Aida, Maharani, Alyaa, Denia, Ravid, Ibnu, Tegar
</td>
</tr>

<tr>
<td>Jumat</td>
<td>
Aqila, <span class="saya">Alais</span>, Gendhis, Cloudya, Aziz, Raka, Rahyan
</td>
</tr>

</table>

<br>
<a href="index.php">Kembali ke Biodata</a>

</body>
</html>
<?php
$namaLengkap = "Alais Lutfi Nafisah Bilqis";
$namaPanggilan = "Bilqis";
$agama = "Islam";
$tempatLahir = "Semarang";
$tanggalLahir = "2010-02-08";
$alamat = "Semarang";
$gender = "Perempuan";
$kewarganegaraan = "Indonesia";
$noWa = "085848423083";
$email = "alaislutfinafisabilqis@email.com";

$hobi = ["Main game roblox", "Nonton film/drakor", "Mendengarkan musik"];

$skills = [
    "Pro Player Roblox" => 80
];

$makananFavorit = ["Bakso", "Nasi Goreng", "Ayam Geprek", "Jasuke"];
$minumanFavorit = ["Es Teh", "Es krim", "Kopi"];

$lahir = new DateTime($tanggalLahir);
$sekarang = new DateTime();
$umur = $sekarang->diff($lahir)->y;

if(!isset($_GET['masuk'])){
?>
<!DOCTYPE html>
<html>
<head>
<title>Welcome</title>
<meta http-equiv="refresh" content="3;url=?masuk=true">
<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(to right, #a78bfa, #7c3aed);
    color:white;
    font-family: Arial, sans-serif;
    flex-direction: column;
}
.loading{
    width:220px;
    height:6px;
    background:rgba(255,255,255,0.3);
    border-radius:10px;
    overflow:hidden;
    margin-top:15px;
}
.loading-bar{
    height:100%;
    width:0%;
    background:white;
    animation: load 3s forwards;
}
@keyframes load{ to{ width:100%; } }
.skip{
    margin-top:20px;
    padding:8px 18px;
    background:white;
    color:#7c3aed;
    border-radius:20px;
    text-decoration:none;
    font-weight:bold;
}
</style>
</head>
<body>
<h1>Bubur sumsum campur batu, welcome to biodata aku</h1>
<p>Loading...</p>
<div class="loading">
<div class="loading-bar"></div>
</div>
<a href="?masuk=true" class="skip">Masuk Sekarang</a>
</body>
</html>
<?php
exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Biodata</title>
<style>
body{
    font-family: Arial, sans-serif;
    margin: 0;
    background: linear-gradient(to right, #f3e8ff, #e9d5ff);
}
.container{
    display:flex;
    justify-content:center;
    padding:40px 20px;
}
.card{
    background:white;
    width:900px;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}
h1{text-align:center;color:#7e22ce;}
h2{color:#6b21a8;margin-top:30px;}
img{
    width:220px;
    height:220px;
    display:block;
    margin:0 auto 20px;
    object-fit:cover;
    border-radius:50%;
    border:6px solid rgb(196,181,253);
}
table{
    border-collapse:collapse;
    width:100%;
    margin-top:15px;
}
th{
    background:#a78bfa;
    color:white;
    padding:10px;
}
td{
    padding:10px;
    text-align:center;
}
table,th,td{
    border:1px solid #c4b5fd;
}
tr:nth-child(even){background:#f5f3ff;}
input[type=range]{width:100%;accent-color:#8b5cf6;}
.motto{
    margin-top:10px;
    padding:15px;
    background:#ede9fe;
    border-left:5px solid #8b5cf6;
    font-style:italic;
    font-weight:bold;
}
a{text-decoration:none;color:#7e22ce;font-weight:bold;}

@keyframes gerakKananKiri {
    0%   { transform: translateX(0); }
    25%  { transform: translateX(20px); }
    50%  { transform: translateX(0); }
    75%  { transform: translateX(-20px); }
    100% { transform: translateX(0); }
}

.motto{
    animation: gerakKananKiri 4s infinite ease-in-out;
}
</style>
</head>

<body>
<div class="container">
<div class="card">

<h1>BIODATA IQIS</h1>

<img src="foto aku.jpeg">

<hr>

<h2>📌 Data Diri</h2>
<p>Nama Lengkap: <?= $namaLengkap ?></p>
<p>Nama Panggilan: <?= $namaPanggilan ?></p>
<p>Agama: <?= $agama ?></p>
<p>Kewarganegaraan: <?= $kewarganegaraan ?></p>
<p>Gender: <?= $gender ?></p>
<p>Tempat Lahir: <?= $tempatLahir ?></p>
<p>Tanggal Lahir: <?= date("d-m-Y", strtotime($tanggalLahir)) ?></p>
<p>Umur: <?= $umur ?> tahun</p>
<p>Alamat: <?= $alamat ?></p>
<p>No WA: <?= $noWa ?></p>
<p>Email: <?= $email ?></p>

<hr>

<h2>✨ Keinginan 10 Tahun Lagi</h2>
<p>
Hai namaku Bilqis. Saat ini tahun 2026, aku adalah Bilqis yang berumur 16 tahun. 10 tahun lagi di tahun 2036, di umur 26 tahun aku adalah wanita sukses. Aku ingin rencana yang akan aku tempuh bisa membanggakan orang tua.
</p>

<hr>

<h2>🎯 Skills</h2>
<?php foreach($skills as $skill => $nilai): ?>
<p><strong><?= $skill ?></strong></p>
<input type="range" value="<?= $nilai ?>" max="100" disabled>
<p><?= $nilai ?>%</p>
<?php endforeach; ?>

<hr>

<h2>🎮 Hobi</h2>
<ol>
<?php foreach($hobi as $h): ?>
<li><?= $h ?></li>
<?php endforeach; ?>
</ol>

<hr>

<h2>🍔 Makanan Favorit</h2>
<ul>
<?php foreach($makananFavorit as $m): ?>
<li><?= $m ?></li>
<?php endforeach; ?>
</ul>

<hr>

<h2>🥤 Minuman Favorit</h2>
<ol type="A">
<?php foreach($minumanFavorit as $m): ?>
<li><?= $m ?></li>
<?php endforeach; ?>
</ol>

<hr>

<h2>📚 Riwayat Pendidikan</h2>
<table>
<tr>
<th>Tingkat</th>
<th>Sekolah</th>
<th>Tahun Mulai</th>
<th>Tahun Lulus</th>
</tr>
<tr>
<td>MI</td>
<td>MI AL-AMIN</td>
<td>2016</td>
<td>2022</td>
</tr>
<tr>
<td>SMP</td>
<td>SMPN 30 Semarang</td>
<td>2022</td>
<td>2025</td>
</tr>
<tr>
<td>SMK</td>
<td>SMKN 8 Semarang</td>
<td>2025</td>
<td>2027</td>
</tr>
</table>

<hr>

<h2>💡 Motto Hidup</h2>
<div class="motto">
"Jangan hidup terpaku pada masa lalu, hampir 90% dari hal-hal it tidak akan terjadi di masa depan. Kamu harus hidup paling bahagia di masa sekarang."
</div>

<hr>

<a href="jadwal.php">Lihat Jadwal Pelajaran</a> |
<a href="piket.php">Lihat Jadwal Piket</a>

</div>
</div>
</body>
</html>
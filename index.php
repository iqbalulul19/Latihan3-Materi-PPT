<?php
include "Mahasiswa.php";
include "MataKuliah.php";

$mahasiswa1 = new Mahasiswa();
$matkul1 = new MataKuliah();
$matkul2 = new MataKuliah();

$matkul1 -> setData("A11.12345", "Pemrograman Berbasis Web");
$matkul2 -> setData("A11.12346", "Pemrograman Web Lanjut");

$mahasiswa1 -> setData("A11.2023.12345", "Aprilyani Nur Safitri", [$matkul1, $matkul2], "1998-05-18");

echo "<pre>";
print_r($mahasiswa1 -> getData());
echo "</pre>";
?>
<?php

$namaToko="Minimarket MDA Asli JAwa";
$lokasiToko="Cangkring, Baleendah, Bandung, Jawa Barat";

$namaProduk1="Kulkas Rebus";
$hargaProduk1=15000;
$jumlahProduk1=1;

$namaProduk2="Kaldu Cobalt";
$hargaProduk2=18000;
$jumlahProduk2=2;

$namaProduk3="Kue Lambung";
$hargaProduk3=14000;
$jumlahProduk3=3;

$namaProduk4="Daging";
$hargaProduk4=50000;
$jumlahProduk4=5;

$namaProduk5="Tepung";
$hargaProduk5=17000;
$jumlahProduk5=1;

$namaProduk6="Mie Instant";
$hargaProduk6=104000;
$jumlahProduk6=2;

$totalProduk1=$hargaProduk1*$jumlahProduk1;
$totalProduk2=$hargaProduk2*$jumlahProduk2;
$totalProduk3=$hargaProduk3*$jumlahProduk3;

$totalBelanja=$totalProduk1+$totalProduk2+$totalProduk3;

$diskon=10000;
$pajakPersen=11;
$biayaPlastik=2000;

$pajak=($totalBelanja*$pajakPersen)/100;
$setelahDiskon=$totalBelanja-$diskon;
$totalAkhir=$setelahDiskon+$pajak+$biayaPlastik;

echo "<h2>$namaToko</h2>";
echo "Lokasi:$lokasiToko <hr>";

echo "$namaProduk1 ($jumlahProduk1 x $hargaProduk1) = Rp $totalProduk1 <br>";
echo "$namaProduk2 ($jumlahProduk2 x $hargaProduk2) = Rp $totalProduk2 <br>";
echo "$namaProduk3 ($jumlahProduk3 x $hargaProduk3) = Rp $totalProduk3 <br>";

echo "<hr>";
echo "Total Belanja: Rp $totalBelanja <br>";
echo "Diskon: Rp $diskon <br>";
echo "Pajak (11%): Rp $pajak <br>";
echo "Biaya Plastik: $biayaPlastik <br>";
echo "<strong>Total Akhir: Rp $totalAkhir</strong>";

?>
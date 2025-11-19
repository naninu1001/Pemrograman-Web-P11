<?php
$saldoAwal = $_GET['saldo_awal'];
$jangkaWaktu = $_GET['range'];
$saldoSekarang = $saldoAwal;
$bunga = 0;
$saldoAkhir = 0;


for ($mon = 1;$mon <= $jangkaWaktu;$mon++)
    {
    if($saldoSekarang < 1100000){
        $bunga = 0.03/12;
    }
    else{
        $bunga = 0.04/12;
    }
    $saldoSekarang = $saldoSekarang + ($saldoSekarang * $bunga);
    $saldoSekarang = $saldoSekarang - 9000;
}

$saldoAkhir = $saldoSekarang;

?>

<html>
    <head>
        <title>Hasil Perhitungan Bunga</title>
    </head>
    <body>
        <h1>Hasil Perhitungan Bunga dan Administrasi</h1>
        <?php
        echo "Saldo Setelah ".$jangkaWaktu." Bulan Adalah = Rp.".$saldoAkhir;
        ?>
    </body>
</html>
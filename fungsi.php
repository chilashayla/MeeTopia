<?php

function getHargaDasar($destinasi) {
    $tujuan = strtolower($destinasi);

    if ($tujuan == "raja ampat") {
        return 5000000;
    } else if ($tujuan == "borobudur") {
        return 1000000;
    } else {
        return 0;
    }
}

function hitungDiskon($jumlah) {
    if ($jumlah > 20) return 0.20;
    if ($jumlah > 10) return 0.10;
    if ($jumlah > 5)  return 0.05;
    return 0;
}

function kalkulasiTotal($destinasi, $jumlah) {
    $hargaDasar = getHargaDasar($destinasi);
    $totalAwal  = $hargaDasar * $jumlah;
    
    $diskon     = hitungDiskon($jumlah);
    $totalAkhir = $totalAwal - ($totalAwal * $diskon);
    
    return $totalAkhir;
}

function tampilkanNota($nama, $total, $mataUang = "IDR") {
    echo "Pesanan atas nama: <b>$nama</b> <br>";
    echo "Total Pembayaran: $mataUang " . number_format($total, 0, ",", ".");
    echo "<hr>";
}

echo "=== CONCIERGE SYSTEM PESONA NUSANTARA 2026 ===<br><br>";

$daftarPesanan = [
    [
        "nama" => "Rombongan Jakarta",
        "tujuan" => "Raja Ampat",
        "peserta" => 12
    ],
    [
        "nama" => "Grup Pelajar",
        "tujuan" => "Borobudur",
        "peserta" => 25
    ],
    [
        "nama" => "Private Trip",
        "tujuan" => "Borobudur",
        "peserta" => 2
    ]
];

foreach ($daftarPesanan as $pesanan) {
    $totalBiaya = kalkulasiTotal($pesanan['tujuan'], $pesanan['peserta']);
    
    tampilkanNota(
        $pesanan['nama'], 
        $totalBiaya
    );
}

?>
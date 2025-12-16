<?php
require 'koneksi.php';
header('Content-Type: application/json');

$nama_bulan = date('F Y');

//QUery
$qTotalJenis = $connect_db->query("SELECT jenis_produk, COUNT(*) AS total FROM produk GROUP BY jenis_produk");

$total_jenis = [
    "makanan" => 0,
    "minuman" => 0
];

if ($qTotalJenis) {
    while ($row = $qTotalJenis->fetch_assoc()) {
        $jenis = strtolower($row['jenis_produk']);
        if (isset($total_jenis[$jenis])) {
            $total_jenis[$jenis] = (int)$row['total'];
        }
    }
}

$qJenisPemesanan = $connect_db->query("SELECT th.jenis_pemesanan, COUNT(*) AS total_transaksi FROM trans_header th WHERE MONTH(th.tanggal) = MONTH(CURDATE()) AND YEAR(th.tanggal) = YEAR(CURDATE()) GROUP BY th.jenis_pemesanan");
$jenis_list = ["dine_in", "take_away", "online"];
$data_jenis = [
    "dine_in"   => 0,
    "take_away" => 0,
    "online"    => 0
];

if ($qJenisPemesanan) {
    while ($row = $qJenisPemesanan->fetch_assoc()) {
        $jenis = $row["jenis_pemesanan"];
        if (in_array($jenis, $jenis_list)) {
            $data_jenis[$jenis] = (int)$row["total_transaksi"];
        }
    }
}

$qPenjualanMingguan = $connect_db->query("SELECT 
        CEIL(DAY(th.tanggal) / 7) AS minggu_ke,
        SUM(td.jumlah) AS total_terjual
    FROM trans_header th
    INNER JOIN trans_detail td ON th.trans_header_id = td.trans_header_id
    WHERE MONTH(th.tanggal) = MONTH(CURDATE())
      AND YEAR(th.tanggal) = YEAR(CURDATE())
    GROUP BY minggu_ke ORDER BY minggu_ke
");

$chart_mingguan = [];
for ($i = 1; $i <= 4; $i++) {
    $chart_mingguan[$i] = [
        "minggu" => "Minggu $i",
        "total" => 0
    ];
}

if ($qPenjualanMingguan) {
    while ($row = $qPenjualanMingguan->fetch_assoc()) {
        $minggu = (int)$row['minggu_ke'];
        if ($minggu >= 1 && $minggu <= 4) {
            $chart_mingguan[$minggu]['total'] = (int)$row['total_terjual'];
        }
    }
}
$chart_mingguan = array_values($chart_mingguan);

$qPerHari = $connect_db->query("SELECT 
        th.tanggal,
        SUM(CASE WHEN pd.jenis_produk = 'makanan' THEN td.jumlah ELSE 0 END) AS makanan,
        SUM(CASE WHEN pd.jenis_produk = 'minuman' THEN td.jumlah ELSE 0 END) AS minuman
    FROM trans_header th
    INNER JOIN trans_detail td ON th.trans_header_id = td.trans_header_id
    INNER JOIN produk pd ON td.produk_id = pd.produk_id
    WHERE MONTH(th.tanggal) = MONTH(CURDATE())
      AND YEAR(th.tanggal) = YEAR(CURDATE())
    GROUP BY th.tanggal
    ORDER BY th.tanggal ASC
");

$transaksi_harian = [];

if ($qPerHari) {
    while ($row = $qPerHari->fetch_assoc()) {
        $transaksi_harian[] = [
            "tanggal" => $row['tanggal'],
            "makanan" => (int)$row['makanan'],
            "minuman" => (int)$row['minuman']
        ];
    }
}

echo json_encode([
    "status" => "success",
    "bulan" => $nama_bulan,
    "total_produk" => $total_jenis,
    "chart_mingguan" => $chart_mingguan,
    "transaksi_harian" => $transaksi_harian,
    "chart_pemesanan" => $data_jenis
]);

<?php

include 'koneksi.php';
$action = $_GET['action'] ?? '';

switch($action) {
    
    case 'lap_harian' :

        $tanggal = $_POST['tanggal'] ?? date("Y-m-d");
        $jenis_produk      = $_POST['jenis_produk'] ?? '';
        $produk_id         = $_POST['produk_id'] ?? '';
        $jenis_pembayaran  = $_POST['jenis_pembayaran'] ?? '';
        $jenis_pemesanan   = $_POST['jenis_pemesanan'] ?? '';

        $query = "SELECT th.*, td.jumlah, td.subtotal, pd.*
                  FROM trans_header th
                  INNER JOIN trans_detail td ON th.trans_header_id = td.trans_header_id
                  INNER JOIN produk pd ON td.produk_id = pd.produk_id
                  WHERE th.tanggal = ?";

        $params = [$tanggal];
        $types  = "s";

        if (!empty($jenis_produk)) {
            $query .= " AND pd.jenis_produk = ?";
            $params[] = $jenis_produk;
            $types .= "s";
        }
        if (!empty($produk_id)) {
            $query .= " AND pd.produk_id = ?";
            $params[] = $produk_id;
            $types .= "i";
        }
        if (!empty($jenis_pembayaran)) {
            $query .= " AND th.jenis_pembayaran = ?";
            $params[] = $jenis_pembayaran;
            $types .= "s";
        }
        if (!empty($jenis_pemesanan)) {
            $query .= " AND th.jenis_pemesanan = ?";
            $params[] = $jenis_pemesanan;
            $types .= "s";
        }

        $qry = $connect_db->prepare($query);
        $qry->bind_param($types, ...$params);
        $qry->execute();
        $result = $qry->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        jsonResponse("success", "Berhasil mengambil data", $data);

    break;

    case 'lap_bulanan' :
        $bln               = $_POST['bulan'] ?? '';
        $thn               = $_POST['tahun'] ?? '';
        $jenis_produk      = $_POST['jenis_produk'] ?? '';
        $produk_id         = $_POST['produk_id'] ?? '';
        $jenis_pembayaran  = $_POST['jenis_pembayaran'] ?? '';
        $jenis_pemesanan   = $_POST['jenis_pemesanan'] ?? '';

        $query = "SELECT
            th.tanggal,
            COUNT(DISTINCT th.trans_header_id) AS jml_transaksi,
            SUM(th.total_bayar) AS total_pendapatan,
            SUM(td.jumlah) AS jml_produk_terjual
        FROM trans_header th
        INNER JOIN trans_detail td ON th.trans_header_id = td.trans_header_id
        INNER JOIN produk pd ON td.produk_id = pd.produk_id
        WHERE MONTH(th.tanggal) = ? AND YEAR(th.tanggal) = ?";

        $params = [$bln, $thn];
        $types = "ss";

        if (!empty($jenis_produk)) {
            $query .= " AND pd.jenis_produk = ?";
            $params[] = $jenis_produk;
            $types .= "s";
        }
        if (!empty($produk_id)) {
            $query .= " AND pd.produk_id = ?";
            $params[] = $produk_id;
            $types .= "i";
        }
        if (!empty($jenis_pembayaran)) {
            $query .= " AND th.jenis_pembayaran = ?";
            $params[] = $jenis_pembayaran;
            $types .= "s";
        }
        if (!empty($jenis_pemesanan)) {
            $query .= " AND th.jenis_pemesanan = ?";
            $params[] = $jenis_pemesanan;
            $types .= "s";
        }
        $query .= " GROUP BY th.tanggal ORDER BY th.tanggal DESC";

        $qry = $connect_db->prepare($query);
        $qry->bind_param($types, ...$params);
        $qry->execute();
        $result = $qry->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        jsonResponse("success", "Berhasil mengambil data", $data);

    break;

    default:
        jsonResponse("error","Tidak ada action yang sesuai");
    break;
}
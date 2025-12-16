<?php

include 'koneksi.php';
$action = $_GET['action'] ?? '';

switch($action) {
    case 'get_header' :
        $data = [];
        $query = "SELECT * FROM trans_header ORDER BY tanggal DESC";
        $result = $connect_db->query($query);
        if($result){
            while($row = $result->fetch_assoc()){
                $data[] = $row;
            }
            jsonResponse("success", "Berhasil mengambil data header", $data);
        } else {
            jsonResponse("error", "Gagal mengambil data : ".$connect_db->error);
        }
    break;

    case 'get_detail' :
        $id = $_GET['trans_header_id'];
        $data = [];
        $qry = $connect_db->prepare("SELECT tdl.*, pdk.jenis_produk, pdk.nama_produk, pdk.harga 
                FROM trans_detail tdl INNER JOIN produk pdk ON tdl.produk_id = pdk.produk_id
                WHERE tdl.trans_header_id = ?");
        $qry->bind_param("i",$id);
        $qry->execute();
        $result = $qry->get_result();
        if($result){
            while($row = $result->fetch_assoc()){
                $data[] = $row;
            }
            jsonResponse("success", "Berhasil mengambil detail", $data);
        } else {
            jsonResponse("error", "Gagal mengambil data : ".$connect_db->error);
        }

    case 'getFormTransaksi' :
        $dat_produk = [];
        $qry_produk = "SELECT * FROM produk ORDER BY nama_produk ASC";
        $res_produk = $connect_db->query($qry_produk);
        while($row = $res_produk->fetch_assoc()){
            $dat_produk[] = $row;
        }
        $tanggal = date('Ymd');
        $prefix = 'TRX' . $tanggal;
        $query = "SELECT no_transaksi FROM trans_header 
                WHERE no_transaksi LIKE '$prefix%' 
                ORDER BY no_transaksi DESC 
                LIMIT 1";
        $result = $connect_db->query($query);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $dataTerakhir = (int) substr($row['no_transaksi'], -3);
            $nextData = $dataTerakhir + 1;
        } else {
            $nextData = 1;
        }

        $noTransaksi = $prefix . '-' . str_pad($nextData, 3, '0', STR_PAD_LEFT);
        $data[] = [
            "noTransaksi" => $noTransaksi,
            "data_produk" => $dat_produk
        ]; 
        jsonResponse("success", "Berhasil mengambil data form transaksi", $data);
    break;

    case 'insert':

        $no_transaksi      = $_POST['no_transaksi'];
        $tanggal           = $_POST['tanggal_transaksi'];
        $jenis_pemesanan   = $_POST['jenis_pemesanan'];
        $jenis_pembayaran  = $_POST['jenis_pembayaran'];
        $total_bayar       = $_POST['total_bayar'];

        $produk_id = $_POST['produk'];     // array
        $jumlah    = $_POST['jumlah'];     // array
        $subtotal  = $_POST['subtotal'];   // array

        $connect_db->begin_transaction();

        try {
            // Insert HEADER
            $stmt = $connect_db->prepare("
                INSERT INTO trans_header 
                (tanggal, no_transaksi, jenis_pemesanan, jenis_pembayaran, total_bayar)
                VALUES (?,?,?,?,?)
            ");

            $stmt->bind_param("ssssi", $tanggal, $no_transaksi, $jenis_pemesanan, $jenis_pembayaran, $total_bayar);
            $stmt->execute();

            $trans_header_id = $connect_db->insert_id;

            // Insert DETAIL
            $stmtDetail = $connect_db->prepare("
                INSERT INTO trans_detail (trans_header_id, produk_id, jumlah, subtotal)
                VALUES (?,?,?,?)
            ");

            for ($i = 0; $i < count($produk_id); $i++) {
                $stmtDetail->bind_param(
                    "iiii",
                    $trans_header_id,
                    $produk_id[$i],
                    $jumlah[$i],
                    $subtotal[$i]
                );
                $stmtDetail->execute();
            }

            $connect_db->commit();
            jsonResponse("success", "Transaksi berhasil disimpan");

        } catch (Exception $e) {
            $connect_db->rollback();
            jsonResponse("error", "Gagal insert transaksi: " . $e->getMessage());
        }

    break;

    case 'update' :
        $trans_id = $_POST['trans_id'];
        $reseller_id = $_POST['reseller_id'];
        $produk_id = $_POST['produk_id'];
        $tanggal_transaksi = $_POST['tanggal_transaksi'];
        $no_transaksi = $_POST['no_transaksi'];
        $jumlah = $_POST['jumlah'];
        $komisi = $_POST['komisi'];
        $gudang = $_POST['gudang'];

        $qry = $connect_db->prepare("UPDATE transaksi_komisi SET reseller_id = ?, produk_id = ?, no_transaksi = ?, tanggal_transaksi = ?, jumlah = ?, jumlah_komisi = ?, gudang = ? WHERE trans_id = ?");
        $qry->bind_param("iissiisi",$reseller_id,$produk_id,$no_transaksi,$tanggal_transaksi,$jumlah,$komisi,$gudang, $trans_id);
        $result = $qry->execute();

        if($result){
            jsonResponse("success","Berhasil mengupdate data");
        }else{
            jsonResponse("error","gagal mengupdate data");
        };
    break;

    case 'delete' :
        
        $trans_id = $_POST['id'];
        $qry = $connect_db->prepare("DELETE FROM trans_header WHERE trans_header_id = ?");
        $qry->bind_param("i",$trans_id);
        $result = $qry->execute();

        if($result){
            $detail = $connect_db->prepare("DELETE FROM trans_detail WHERE trans_header_id = ?");
            $detail->bind_param("i",$trans_id);
            $res = $detail->execute();
            if($res){
                jsonResponse("success","Berhasil menghapus semua data");
            }else{
                jsonResponse("error","Gagal menghapus detail transaksi");
            }
        }else{
            jsonResponse("error","Gagal menghapus header transaksi");
        }
    break;

    default:
        jsonResponse("error","Tidak ada action yang sesuai");
    break;
}
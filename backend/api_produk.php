<?php

include 'koneksi.php';
$action = $_GET['action'] ?? '';

switch($action) {
    case 'get' :
        $data = [];
        $query = "SELECT * FROM produk ORDER BY nama_produk ASC";
        $result = $connect_db->query($query);
        if($result){
            while($row = $result->fetch_assoc()){
                $data[] = $row;
            }
            jsonResponse("success","Berhasil mengambil data",$data);
        }else{
            jsonResponse("error","Gagal mengambil data : ".$connect_db->error);
        }
    break;

    case 'insert' :
        $jenis_produk = $_POST['jenis_produk'];
        $nama_produk = $_POST['nama_produk'];
        $harga = $_POST['harga'];
        $deskripsi = $_POST['deskripsi'];

        $qry = $connect_db->prepare("INSERT INTO produk (jenis_produk,nama_produk,harga,deskripsi) VALUES (?,?,?,?)");
        $qry->bind_param("ssis",$jenis_produk,$nama_produk,$harga,$deskripsi);
        $result = $qry->execute();

        if($result){
            jsonResponse("success","Berhasil menyimpan data");
        }else{
            jsonResponse("error","gagal menyimpan data");
        };
    break;

    case 'update' :
        $produk_id = $_POST['produk_id'];
        $jenis_produk = $_POST['jenis_produk'];
        $nama_produk = $_POST['nama_produk'];
        $harga = $_POST['harga'];
        $deskripsi = $_POST['deskripsi'];

        $qry = $connect_db->prepare("UPDATE produk SET jenis_produk = ?, nama_produk = ?, harga = ?, deskripsi = ? WHERE produk_id = ?");
        $qry->bind_param("ssisi",$jenis_produk,$nama_produk,$harga,$deskripsi,$produk_id);
        $result = $qry->execute();

        if($result){
            jsonResponse("success","Berhasil mengupdate data");
        }else{
            jsonResponse("error","gagal mengupdate data");
        };
    break;

    case 'delete' :
        $produk_id = $_POST['id'];
        $qry = $connect_db->prepare("DELETE FROM produk WHERE produk_id=?");
        $qry->bind_param("i",$produk_id);
        $result = $qry->execute();
        if($result){
            jsonResponse("success","Berhasil menghapus data");
        }else{
            jsonResponse("success","Gagal menghapus data");
        }
    break;

    default:
        jsonResponse("error","Tidak ada action yang sesuai");
    break;
}
<?php
session_start();
include "koneksi.php";

$action = $_GET['action'] ?? '';

if ($action === "login") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $qry = $connect_db->prepare("SELECT * FROM user_akun WHERE username = ?");
    $qry->bind_param("s", $username);
    $qry->execute();
    $result = $qry->get_result();

    if ($result->num_rows === 1) {
        $akun = $result->fetch_assoc();

        if (password_verify($password, $akun['password'])) {
            $_SESSION['is_login'] = true;
            $_SESSION['user_id'] = $akun['user_id'];
            $_SESSION['nama_pengguna'] = $akun['nama_pengguna'];
            $_SESSION['role'] = $akun['role_user'];
            jsonResponse("success", "Login berhasil");
        } else {
            jsonResponse("error", "Maaf password anda salah");
        }
    } else {
        jsonResponse("error", "Maaf username tidak ditemukan");
    }
}

if ($action === "register") {
    $nama = $_POST['nama_pengguna'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $akun_role = $_POST['role_user'] ?? '';

    if (empty($nama) || empty($username) || empty($password)) {
        jsonResponse("error", "Semua field wajib diisi!");
    }

    $check = $connect_db->prepare("SELECT user_id FROM user_akun WHERE username = ? AND role_user = ?");
    $check->bind_param("ss", $username, $akun_role);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        jsonResponse("error", "Username sudah digunakan");
    }

    $hash_pass = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $connect_db->prepare("INSERT INTO user_akun (username, password, nama_pengguna, role_user) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $hash_pass, $nama, $akun_role);
    $result = $stmt->execute();

    if ($result) {
        jsonResponse("success", "Registrasi berhasil! Silakan login.");
    } else {
        jsonResponse("error", "Gagal registrasi: " . $connect_db->error);
    }
}

if ($action === "logout") {
    session_destroy();
    jsonResponse("success", "Logout berhasil");
}
?>

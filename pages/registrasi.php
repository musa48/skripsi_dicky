<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8">
    <title>Register || Sistem Pencatatan Komisi Reseller</title>
    <link href="../assets/css/login.css" rel="stylesheet">
    <!-- <link href="../assets/css/bootstrap.min.css" rel="stylesheet"> -->
</head>
<body>
    <div id="wrapperTitle">
        <h1>SISTEM PEMBAGIAN KOMISI PENJUALAN</h1>
    </div>
    <div class="wrapper fadeInDown">
        <div id="formContent">
            <div id="wrapperForm">
                <img src="../assets/images/ic_logo.png" width="50%"/>
                <div>
                    <h2 class="active" style="margin-bottom: 40px;">Register Form</h2>
                    <form id="formRegister">
                        <div class="register_form">
                            <div class="inputWrapper">
                                <input type="text" class="fadeIn first" name="nama_pengguna" placeholder="Nama Pengguna" required>
                                <input type="text" class="fadeIn second" name="username" placeholder="Username" required>
                            </div>
                            <div class="inputWrapper">
                                <input type="password" class="fadeIn third" name="password" placeholder="Password" required>
                                <select class="fadeIn fourth" name="akun_role" id="akun_role">
                                    <option value="" selected>-- Pilih Role Akun --</option>
                                    <option value="admin">Admin</option>
                                    <option value="finance">Finance</option>
                                    <option value="reseller"> Reseller</option>
                                </select>
                            </div>
                        </div>
                        <input type="submit" class="fadeIn fourth" value="Simpan">
                    </form>
                </div>
            </div>
            <div id="formFooter">
                <span>Sudah memiliki akun ? </span>
                <a class="underlineHover" href="login.php">Login disini</a>
            </div>
        </div>
    </div>
    <div id="wrapperTitle">
        <h1>PT. AYAM POTONG NUSANTARA</h1>
    </div>

<script src="../assets/js/jquery-3.7.1.js"></script>
<script>
$('#formRegister').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: '../backend/api_login.php?action=register',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(res) {
            if (res.status === "success") {
                alert(res.message);
                setTimeout(() => window.location.href = 'login.php', 1500);
            } else {
                alert(res.message);
            }
        },
        error: function() {
            alert("Terjadi masalah saat proses registrasi");
        }
    });
});
</script>
</body>
</html>

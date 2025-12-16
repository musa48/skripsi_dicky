<?php
include '../component/header.php';
?>
<div class="px-3 py-2 mt-2 mx-2">
    <a href="/pages/transaksi/transaksi.php" class="text-decoration-none mx-2">Kembali</a>
    <label>Data Transaksi</label>
    <form id="transaksiForm">
        <div class="card shadow-md rounded-lg mt-2">
            <div class="card-header">
                <h2 style="width:-webkit-fill-available;">Tambah Transaksi Baru</h2>
            </div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal_transaksi" id="tglTransaksi" class="form-control" required>
                </div>
                <div class="col">
                    <label class="form-label">No Transaksi</label>
                    <input type="text" id="noTransaksi" class="form-control" required disabled>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col">
                    <label class="form-label">Jenis Pemesanan</label>
                    <select class="form-select" name="jenis_pemesanan" id="jenis_pemesanan">
                        <option selected>-- Pilih Jenis Pemesanan --</option>
                        <option value="dine_in">Dine In</option>
                        <option value="take_away">Take Away</option>
                        <option value="online">Online</option>
                    </select>
                </div>
                <div class="col">
                    <label class="form-label">Jenis Pembayaran</label>
                    <div class="d-flex flex-row gap-2">
                        <input class="form-check-input" type="radio" name="jenis_pembayaran" id="jenis_pembayaran" value="cash" checked />
                        <label class="form-check-label me-4">Cash</label>
                        <input class="form-check-input" type="radio" name="jenis_pembayaran" id="jenis_pembayaran" value="qris"/>
                        <label class="form-check-label">QRIS</label>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between border-bottom border-3 py-2 my-4 mx-2">
                <label class="fw-bolder fs-3 ms-2">Detail Pemesanan</label>
                <button type="button" class="btn btn-primary me-2" id="addProductBtn">Tambah Produk</button>
            </div>
            <div id="produkContainer">
                <div class="row mb-2 produk-item">
                    <div class="col">
                        <label class="form-label">Produk</label>
                        <select class="form-select produk" name="produk[]"></select>
                    </div>
                    <div class="col">
                        <label class="form-label">Harga Satuan</label>
                        <input type="number" class="form-control harga" name="harga[]" readonly>
                    </div>
                    <div class="col">
                        <label class="form-label">Jumlah</label>
                        <input type="number" class="form-control jumlah" name="jumlah[]" min="1" required>
                    </div>
                    <div class="col">
                        <label class="form-label">Subtotal</label>
                        <input type="number" class="form-control subtotal" name="subtotal[]" readonly>
                    </div>
                    <div class="col-auto d-flex align-items-end">
                        <button type="button" class="btn btn-danger btn-remove" style="display:none;">X</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow-md rounded-lg py-3 mt-2">
        <div class="d-flex justify-content-end px-3 gap-2">
            <div class="col">
                <label class="form-label">Total Bayar</label>
                <input type="number" class="form-control" id="totalBayar" name="total_bayar" readonly>
            </div>

            <div class="col">
                <label class="form-label">Uang Dibayar</label>
                <input type="number" class="form-control" id="uangDibayar" name="uang_dibayar" min="0">
            </div>

            <div class="col">
                <label class="form-label">Kembalian</label>
                <input type="number" class="form-control" id="kembalian" name="kembalian" readonly>
            </div>
            <div class="d-flex flex-column align-items-end gap-2 ms-5">
                <button type="button" class="btn btn-secondary px-4 fs-6 fw-bolder" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success px-4 fs-6 fw-bolder" id="btnSave">Simpan</button>
            </div>
        </div>
    </div>
  </form>
</div>
<script>
    function loadFormTransaksi() {
        $.getJSON("../../backend/api_transaksi.php?action=getFormTransaksi", function(res) {
            if (res.status !== "success") {
                console.error("Gagal load form:", res.message);
                return;
            }

            const payload = res.data[0];   // karena data berupa array 1 elemen
            const noTransaksi = payload.noTransaksi;
            const dataProduk = payload.data_produk;

            $("#noTransaksi").val(noTransaksi);
            fillProdukDropdown($(".produk").first(), dataProduk);
        });
    }

    function fillProdukDropdown(selectEl, listProduk) {
        selectEl.empty().append(`<option value="">-- Pilih Produk --</option>`);

        listProduk.forEach(p => {
            selectEl.append(`
                <option value="${p.produk_id}" data-harga="${p.harga}">
                    ${p.nama_produk} - Rp ${p.harga}
                </option>
            `);
        });
    }
    function hitungTotalBayar() {
        let total = 0;

        $(".subtotal").each(function() {
            total += parseInt($(this).val()) || 0;
        });

        $("#totalBayar").val(total);
        hitungKembalian(); // update otomatis
    }

    $("#uangDibayar").on("input", function () {
        hitungKembalian();
    });
    function hitungKembalian() {
        const totalBayar = parseInt($("#totalBayar").val()) || 0;
        const uangDibayar = parseInt($("#uangDibayar").val()) || 0;
        const kembalian = uangDibayar - totalBayar;

        $("#kembalian").val(kembalian >= 0 ? kembalian : 0);
    }
    function formatRupiah(angka) {
        if (!angka) angka = 0;

        return "Rp " + parseInt(angka)
            .toLocaleString("id-ID");
    }
    function updateSubtotal(itemRow) {
        const harga = parseFloat(itemRow.find(".harga").val()) || 0;
        const jumlah = parseInt(itemRow.find(".jumlah").val()) || 0;
        const subtotal = harga * jumlah;
        itemRow.find(".subtotal").val(subtotal);
    }
    function updateRemoveButtons() {
        const rows = document.querySelectorAll(".produk-item");
        const removeButtons = document.querySelectorAll(".btn-remove");

        if (rows.length === 1) {
            removeButtons[0].style.setProperty('display','none');
        } else {
            removeButtons.forEach(btn => {
                btn.style.setProperty('display','inline-block');
            });
        }
    }
    function simpanTransaksi() {
        let formData = $('#transaksiForm').serialize();
        let total = parseInt($("#totalBayar").val()) || 0;
        let bayar = parseInt($("#uangDibayar").val()) || 0;

        if (bayar < total) {
            alert("Uang dibayar kurang dari total bayar!");
            return;
        }

        $.ajax({
            url: '../../backend/api_transaksi.php?action=insert',
            method: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert('Transaksi berhasil disimpan!');
                    window.location.href = '/pages/transaksi/transaksi.php';
                } else {
                    alert('Gagal menyimpan transaksi: ' + response.message);
                }
            },
            error: function() {
                alert('Terjadi kesalahan saat menyimpan transaksi.');
            }
        });
    }

    $(document).ready(function() {
        loadFormTransaksi();

        $(document).on("change", ".produk", function() {
            const harga = $(this).find("option:selected").data("harga") || 0;
            $(this).closest(".produk-item").find(".harga").val(harga);
            updateSubtotal($(this).closest(".produk-item"));
        });
        $(document).on("input", ".jumlah", function() {
            updateSubtotal($(this).closest(".produk-item"));
            hitungTotalBayar();
        });
    });

    $('#transaksiForm').on('submit', function(e) {
        e.preventDefault();

        let valid = true;
        let pesanError = "";

        $(".produk-item").each(function(index) {
            let produk = $(this).find(".produk").val();
            let jumlah = $(this).find(".jumlah").val();

            if (produk === "" || produk === null) {
                valid = false;
                pesanError = "Produk tidak boleh kosong pada baris " + (index + 1);
            }
            if (!jumlah || jumlah <= 0) {
                valid = false;
                pesanError = "Jumlah tidak valid pada baris " + (index + 1);
            }
        });

        if (!valid) {
            alert(pesanError);
            return;
        }

        simpanTransaksi();
    });

    document.getElementById("addProductBtn").addEventListener("click", function () {
        
        let container = document.getElementById("produkContainer");
        let item = container.querySelector(".produk-item").cloneNode(true);
        item.querySelectorAll("input").forEach(input => input.value = "");
        item.querySelectorAll("select").forEach(select => select.selectedIndex = 0);

        container.appendChild(item);
        updateRemoveButtons();
    });
    document.addEventListener("click", function(e) {
        if (e.target.classList.contains("btn-remove")) {

            let row = e.target.closest(".produk-item");
            row.remove();
            updateRemoveButtons();
        }
    });
</script>
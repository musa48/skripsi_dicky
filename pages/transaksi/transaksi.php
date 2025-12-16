<?php
include '../component/header.php';
?>
<div class="px-3 py-2 mt-2">
  <h2 style="width:-webkit-fill-available;">Transaksi Pembagian Komisi</h2>
  <div class="card shadow-md">
    <div class="d-flex flex-row card-title justify-content-between border border-top-0 border-bottom-2 p-3">
      <div class="d-flex flex-row w-75 gap-1">
        <select id="searchType" class="form-select w-25 border border-2">
          <option value="tanggal">Cari by Tanggal</option>
          <option value="keyword">Cari by Keyword</option>
        </select>
        <input type="text" id="searchInput" class="form-control w-50 border border-2">
      </div>
      <div class="d-flex align-items-center gap-2 justify-content-end">
        <a href="addTransaksi.php" class="btn btn-primary btn-md">Tambah Data</a>
        <button class="btn btn-secondary btn-md" type="button" id="btnExport">Export</button>
        <button class="btn btn-outline-secondary btn-md" type="button" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Cetak" onclick="printReport()">
          <img src="../../assets/images/ic_print.png" width="22px"/>
        </button>
      </div>
    </div>
    <div class="card-body">
      <table id="tabelTransaksi" class="table table-striped table-bordered border-primary">
        <thead>
          <tr>
            <th class="border border-primary">No.</th>
            <th class="border border-primary">Tanggal</th>
            <th class="border border-primary">No. Transaksi</th>
            <th class="border border-primary">Jenis Pemesanan</th>
            <th class="border border-primary">jenis Pembayaran</th>
            <th class="border border-primary">Total Bayar</th>
            <th class="border border-primary">Detail Pesan</th>
           <?php if ($is_admin): ?>
            <th class="border border-primary">Action</th>
           <?php endif; ?>
          </tr>
        </thead>
      </table>
      <div id="printTable" class="d-none">
        <h2 class="text-center">Data Transaksi Penjualan</h2>
        <br/><br/>
        <table class="table table-bordered table-striped">
          <thead class="tale-dark">
           <tr>
            <th class="border border-primary">No.</th>
            <th class="border border-primary">Tanggal</th>
            <th class="border border-primary">No. Transaksi</th>
            <th class="border border-primary">Jenis Pemesanan</th>
            <th class="border border-primary">jenis Pembayaran</th>
            <th class="border border-primary">Nama Produk</th>
            <th class="border border-primary">Harga Satuan</th>
            <th class="border border-primary">Jumlah</th>
            <th class="border border-primary">Subtotal</th>
            <th class="border border-primary">Total Bayar</th>
           </tr>
          </thead>
          <tbody id="printBody">
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Detail Transaksi -->
<div class="modal fade" id="modalDetail" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Transaksi</h5>
        <label class="fw-bolder ms-3" id="noTrans"></label>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Produk</th>
              <th>Jenis</th>
              <th>Harga</th>
              <th>Qty</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody id="detailBody"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include '../component/footer.php' ?>
<script>
  let datepickerActive = false;
  var USER_ROLE = "<?= htmlspecialchars($role) ?>";
  var isAdmin = (USER_ROLE === 'admin');

  function printReport() {
    const rows = document.querySelectorAll('#tabelTransaksi tbody tr');
    const printBody = document.getElementById('printBody');
    printBody.innerHTML = '';

    rows.forEach((row, index) => {
      const cells = row.querySelectorAll('td');
      if (cells.length > 0) {
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
          <td>${index + 1}</td>
          <td>${cells[1].innerText}</td>
          <td>${cells[2].innerText}</td>
          <td>${cells[3].innerText}</td>
          <td>${cells[4].innerText}</td>
          <td>${cells[5].innerText}</td>
          <td>${cells[6].innerText}</td>
          <td>${cells[7].innerText}</td>
        `;
        printBody.appendChild(newRow);
      }
    });
    const printArea = document.getElementById('printTable');
    printArea.classList.remove('d-none');
    window.print();
    printArea.classList.add('d-none');
  }
  function showDetail(id,no_trans) {
    $('#detailBody').html('<tr><td colspan="6">Loading...</td></tr>');

    $.ajax({
        url: '../../backend/api_transaksi.php?action=get_detail',
        type: 'GET',
        data: { trans_header_id: id },
        dataType: 'json',
        success: function (res) {
            if (res.status === 'success') {
                $('#noTrans').text(`( ${no_trans && no_trans !== 'null' ? no_trans : 'not found transaction number'} )`);
                let html = '';
                res.data.forEach((row, i) => {
                    html += `
                        <tr>
                            <td>${i + 1}</td>
                            <td>${row.nama_produk}</td>
                            <td>${row.jenis_produk}</td>
                            <td>Rp ${Number(row.harga).toLocaleString('id-ID')}</td>
                            <td>${row.jumlah}</td>
                            <td>Rp ${Number(row.subtotal).toLocaleString('id-ID')}</td>
                        </tr>`;
                });
                $('#detailBody').html(html);
                $('#modalDetail').modal('show');
            } else {
                alert(res.message);
            }
        }
    });
  }

  var table = $('#tabelTransaksi').DataTable({
    ajax: {
      url: '../../backend/api_transaksi.php?action=get_header',
      dataSrc: function(json) {
        if (json.status === "success") {
          return json.data;
        } else {
          alert(json.message);
          return [];
        }
      },
      error: function(xhr, error, thrown) {
        console.error("Error AJAX:", error, thrown);
      }
    },
    columns: [
      { data: null, render: (data, type, row, meta) => meta.row + 1 },
      { data: "tanggal" },
      { data: "no_transaksi" },
      { data: "jenis_pemesanan" },
      { data: "jenis_pembayaran" },
      { data: "total_bayar",
        render: function(data) {
          if (!data) return "Rp 0";
          return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
          }).format(data);
        },
      }, 
      { data: "trans_header_id",
        render: function(data, type, row) {
          console.log("Rendering detail button for ID:", row);
          return `<button class="btn btn-info btn-sm" onclick="showDetail(${data}, '${row.no_transaksi}')">Detail</button>`;
        },
      },
      <?php if ($is_admin): ?>
      { data: "trans_header_id",
        render: function(data, type, row) {
          return `
            <button class="btn btn-danger btn-sm btn-delete" data-id="${data}">Hapus</button>
          `;
        },
      }
      <?php endif; ?>
    ],
    dom: 'Blrtip',
    buttons: [
      {
        extend: 'excelHtml5',
        title: 'Data Produk',
        className: 'btn btn-success d-none',
        text: 'Export Excel',
        exportOptions: {
          columns: ':not(:last-child)'
        }
      }
    ]
  });

  $('#btnExport').on('click', function() {
    table.button('.buttons-excel').trigger();
  });
  $('#searchProduk').on('keyup', function() {
    table.search(this.value).draw();
  });

  $('#tabelTransaksi').on('click', '.btn-edit', function() {
    const id = $(this).data('id');
    window.location.href = `editProduk.php?id=${id}`;
  });
  $('#tabelTransaksi').on('click', 'btn-delete', function() {
    const id = $(this).data('id');

    if (confirm('Yakin ingin menghapus data produk ini?')) {
      $.ajax({
        url: '../../backend/api_produk.php?action=delete',
        method: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function(response) {
          console.log("Response delete:", response);
          if (response.status === 'success') {
            alert(response.message);
            table.ajax.reload(null, false);
          } else {
            alert(response.message || 'Gagal menghapus data');
          }
        },
        error: function(xhr, status, error) {
          console.error('AJAX Error:', status, error);
          console.log(xhr.responseText);
          alert('Terjadi kesalahan saat menghapus data');
        }
      });
    }
  });

  const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
  const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
</script>
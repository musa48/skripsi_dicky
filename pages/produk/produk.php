<?php
include '../component/header.php';
?>
<div class="px-3 py-2 mt-2">
  <h2 style="width:-webkit-fill-available;">Data Produk</h2>
  <div class="card shadow-md">
    <div class="d-flex flex-row card-title justify-content-between border border-top-0 border-bottom-2 p-3">
      <input type="text" id="searchProduk" class="form-control w-50 border border-2" placeholder="Cari produk...">
      <div class="d-flex align-items-center gap-2 justify-content-end">
        <button class="btn btn-primary btn-md" type="button" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Data</button>
        <button class="btn btn-secondary btn-md" type="button" id="btnExport">Export</button>
        <button class="btn btn-outline-secondary btn-md" type="button" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Cetak" onclick="printReport()">
          <img src="../../assets/images/ic_print.png" width="22px"/>
        </button>
      </div>
    </div>
    <div class="card-body">
      <table id="tabelProduk" class="table table-striped table-bordered border-primary">
        <thead>
          <tr>
            <th class="border border-primary">No.</th>
            <th class="border border-primary">Jenis Produk</th>
            <th class="border border-primary">Nama Produk</th>
            <th class="border border-primary">Harga Satuan</th>
            <th class="border border-primary">Keterangan</th>
            <th class="border border-primary">Action</th>
          </tr>
        </thead>
      </table>
      <div id="printTable" class="d-none">
        <h2 class="text-center">Data Produk</h2>
        <br/><br/>
        <table class="table table-bordered table-striped" id="printTable">
          <thead class="tale-dark">
            <tr>
            <th class="border border-primary">No.</th>
            <th class="border border-primary">Jenis Produk</th>
            <th class="border border-primary">Nama Produk</th>
            <th class="border border-primary">Harga Satuan</th>
            <th class="border border-primary">Keterangan</th>
            </tr>
          </thead>
          <tbody id="printBody">
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<!-- MODAL TAMBAH DATA -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="produkForm">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="modalTitle">Tambah Data Produk</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="produk_id" id="produkId">
          <input type="hidden" name="komisi" id="komisi" value="1000">
          <div class="mb-3">
            <label class="form-label">Jenis Produk</label>
            <select class="form-select" name="jenis_produk" id="jenisProduk" aria-label="Pilih jenis produk" required>
              <option value="makanan" selected>Makanan</option>
              <option value="minuman">Minuman</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama_produk" id="namaProduk" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" id="hargaProduk" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <input type="text" name="deskripsi" id="descProduk" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success" id="btnSave">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include '../component/footer.php' ?>
<script>
  var table = $('#tabelProduk').DataTable({
    ajax: {
      url: '../../backend/api_produk.php?action=get',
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
      { data: "jenis_produk" },
      { data: "nama_produk" },
      { data: "harga",
        render: function(data) {
          if (!data) return "Rp 0";
          return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
          }).format(data);
        },
      },
      { data: "deskripsi" }, 
      { data: null,
        render: function (data, type, row) {
          return `
            <button class="btn btn-sm btn-warning btn-edit" data-id="${row.produk_id}" data-jenis="${row.jenis_produk}" data-nama="${row.nama_produk}" data-harga="${row.harga}" data-deskripsi="${row.deskripsi}">Edit</button>
            <button class="btn btn-sm btn-danger btn-delete" data-id="${row.produk_id}">Hapus</button>`;
          },
        orderable: false,
        searchable: false
      }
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

  $('#tabelProduk').on('click', '.btn-edit', function() {
    const id = $(this).data('id');
    const jenis = $(this).data('jenis');
    const nama = $(this).data('nama');
    const harga = $(this).data('harga');
    const deskripsi = $(this).data('deskripsi');

    $('#modalTitle').text('Edit Data Produk');
    $('#btnSave').text('Update');
    $('#produkId').val(id);
    $('#jenisProduk').val(jenis);
    $('#namaProduk').val(nama);
    $('#hargaProduk').val(harga);
    $('#descProduk').val(deskripsi);
    $('#addModal').modal('show');
  });

  $('#tabelProduk').on('click', '.btn-delete', function() {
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

  $('#addModal').on('hidden.bs.modal', function () {
    $('#produkForm')[0].reset();
    $('#produkId').val('');
    $('#modalTitle').text('Tambah Data Produk');
    $('#btnSave').text('Simpan');
  });

  $('#produkForm').on('submit', function(e) {
    e.preventDefault();

    let formData = $(this).serialize();
    let id = $('#produkId').val();
    let action = id ? 'update' : 'insert';

    $.ajax({
      url: `../../backend/api_produk.php?action=${action}`,
      method: 'POST',
      data: formData,
      success: function(response) {
        if (response.status === 'success') {
          $('#addModal').modal('hide');
          alert(response.message);
          table.ajax.reload();
        } else {
          alert(response.message || 'Gagal menyimpan data');
        }
      },
      error: function(err) {
        console.error(err);
        alert('Terjadi kesalahan saat menyimpan data');
      }
    });
  });

  function printReport() {
    const rows = document.querySelectorAll('#tabelProduk tbody tr');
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
        `;
        printBody.appendChild(newRow);
      }
    });

    const mainContent = document.body.innerHTML;
    const printContent = `
      <html>
        <head>
          <title>Data Produk</title>
        </head>
        <style>
          #printTable {
            border-collapse: collapse !important;
          }
          #printTable th,
          #printTable td {
            text-align: center !important;
            vertical-align: middle !important;
            border: 1px solid #0d6efd !important;
          }

          #printTable th:last-child,
          #printTable td:last-child {
            border-right: 1px solid #0d6efd !important;
          }

          #printTable th:first-child,
          #printTable td:first-child {
            border-left: 1px solid #0d6efd !important;
          }
        </style>
        <body>
          ${document.getElementById('printTable').innerHTML}
        </body>
      </html>
    `;

    document.body.innerHTML = printContent;
    window.print();
    document.body.innerHTML = mainContent;
  }

  const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
  const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
</script>

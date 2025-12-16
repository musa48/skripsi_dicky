<?php
include '../component/header.php';
?>
<div class="px-3 py-2 mt-2">
  <h2 style="width:-webkit-fill-available;">Data Reseller</h2>
  <div class="card shadow-md">
    <div class="d-flex flex-row card-title justify-content-between border border-top-0 border-bottom-2 p-3">
      <input type="text" id="searchReseller" class="form-control w-50 border border-2" placeholder="Cari reseller...">
      <div class="d-flex align-items-center gap-2 justify-content-end">
        <button class="btn btn-primary btn-md" type="button" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Data</button>
        <button class="btn btn-secondary btn-md" type="button" id="btnExport">Export</button>
        <button class="btn btn-outline-secondary btn-md" type="button" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Cetak" onclick="printReport()">
          <img src="../../assets/images/ic_print.png" width="22px"/>
        </button>
      </div>
    </div>
    <div class="card-body">
      <table id="tabelReseller" class="table table-striped table-bordered border-primary">
        <thead>
          <tr>
            <th class="border border-primary">No.</th>
            <th class="border border-primary">Nama Reseller</th>
            <th class="border border-primary">No. telp</th>
            <th class="border border-primary">Action</th>
          </tr>
        </thead>
      </table>
      <div id="printTable" class="d-none">
        <h2 class="text-center">Data Reseller</h2>
        <br/><br/>
        <table class="table table-bordered table-striped" id="printTable">
          <thead class="tale-dark">
            <tr>
            <th class="border border-primary">No.</th>
            <th class="border border-primary">Nama Reseller</th>
            <th class="border border-primary">No. telp</th>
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
<!-- MODAL FORM -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="resellerForm">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="modalTitle">Tambah Data Reseller</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="reseller_id" id="resellerId">

          <div class="mb-3">
            <label class="form-label">Nama Reseller</label>
            <input type="text" name="nama_reseller" id="namaReseller" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">No Telp</label>
            <input type="text" name="no_telp" id="noTelp" class="form-control" required>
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
  var table = $('#tabelReseller').DataTable({
    ajax: {
      url: '../../backend/api_reseller.php?action=get',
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
      { data: "nama_reseller" },
      { data: "no_telp" },
      {
        data: null,
        render: function (data, type, row) {
          return `
            <button class="btn btn-sm btn-warning btn-edit" data-id="${row.reseller_id}" data-nama="${row.nama_reseller}" data-telp="${row.no_telp}" data-wilayah="${row.wilayah}">Edit</button>
            <button class="btn btn-sm btn-danger btn-delete" data-id="${row.reseller_id}">Hapus</button>`;
          },
        orderable: false,
        searchable: false
      }
    ],
    dom: 'Blrtip',
    buttons: [
      {
        extend: 'excelHtml5',
        title: 'Data Reseller',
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

  $('#searchReseller').on('keyup', function() {
    table.search(this.value).draw();
  });

  $('#tabelReseller').on('click', '.btn-edit', function() {
    const id = $(this).data('id');
    const nama = $(this).data('nama');
    const telp = $(this).data('telp');

    $('#modalTitle').text('Edit Data Reseller');
    $('#btnSave').text('Update');
    $('#resellerId').val(id);
    $('#namaReseller').val(nama);
    $('#noTelp').val(telp);
    $('#addModal').modal('show');
  });

  $('#tabelReseller').on('click', '.btn-delete', function() {
    const id = $(this).data('id');

    if (confirm('Yakin ingin menghapus data reseller ini?')) {
      $.ajax({
        url: '../../backend/api_reseller.php?action=delete',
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
    $('#resellerForm')[0].reset();
    $('#resellerId').val('');
    $('#modalTitle').text('Tambah Data Reseller');
    $('#btnSave').text('Simpan');
  });

  $('#resellerForm').on('submit', function(e) {
    e.preventDefault();

    let formData = $(this).serialize();
    let id = $('#resellerId').val();
    let action = id ? 'update' : 'insert';

    $.ajax({
      url: `../../backend/api_reseller.php?action=${action}`,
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
    const rows = document.querySelectorAll('#tabelReseller tbody tr');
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
        `;
        printBody.appendChild(newRow);
      }
    });

    const mainContent = document.body.innerHTML;
    const printContent = `
      <html>
        <head>
          <title>Laporan Komisi Bulanan</title>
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

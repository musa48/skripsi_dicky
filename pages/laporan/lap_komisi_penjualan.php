<?php
include '../component/header.php';
?>
<div class="px-3 py-2 mt-2">
  <h2 style="width:-webkit-fill-available;">Laporan Komisi Penjualan</h2>
  <div class="card shadow-md">
    <div class="d-flex flex-row card-title justify-content-between border border-top-0 border-bottom-2 p-3">
      <div class="d-flex flex-row w-75 gap-2">
        <label class="fw-bold">Pilih Range Tanggal : </label>
        <input type="text" id="datePicker" class="form-control w-50 border border-2">
      </div>
      <div class="d-flex align-items-center gap-2 justify-content-end">
        <button class="btn btn-secondary btn-md" type="button" id="btnExport">Export</button>
        <button class="btn btn-outline-secondary btn-md" type="button" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Cetak" onclick="printReport()">
          <img src="../../assets/images/ic_print.png" width="22px"/>
        </button>
      </div>
    </div>
    <div class="card-body">
      <table id="tabelLaporan" class="table table-striped table-bordered border-primary">
        <thead>
          <tr>
            <th class="border border-primary">No.</th>
            <th class="border border-primary">Tanggal</th>
            <th class="border border-primary">No. Transaksi</th>
            <th class="border border-primary">Nama Reseller</th>
            <th class="border border-primary">Gudang</th>
            <th class="border border-primary">Produk</th>
            <th class="border border-primary">Jumlah</th>
            <th class="border border-primary">Komisi</th>
            <!-- <th class="border border-primary">Keterangan</th> -->
          </tr>
        </thead>
      </table>

      <div id="printTable" class="d-none">
        <h2 class="text-center">Laporan Komisi Penjualan</h2>
        <br/><br/>
        <div class="d-flex justify-content-end me-3 mb-2">
          <span id="tglData"></span>
        </div>
        <table class="table table-bordered table-striped">
          <thead class="tale-dark">
            <tr>
              <th>No.</th>
              <th>Tanggal</th>
              <th>No. Transaksi</th>
              <th>Nama Reseller</th>
              <th>Gudang</th>
              <th>Produk</th>
              <th>Jumlah</th>
              <th>Komisi</th>
              <!-- <th>Keterangan</th> -->
            </tr>
          </thead>
          <tbody id="printBody">
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>
<?php include '../component/footer.php';?>
<script>

  let table = null;
  let startDate = null;
  let endDate = null;
  const today = new Date();
  const year = today.getFullYear();
  const month = String(today.getMonth() + 1).padStart(2, '0');
  const day = String(today.getDate()).padStart(2, '0');
  const tglNow = `${year}-${month}-${day}`;
  loadLaporan(tglNow, tglNow);

  $(document).ready(function() {
    $('#datePicker').daterangepicker({
        opens: 'left',
        locale: {
          format: 'YYYY-MM-DD'
        }
      }, function(start, end, label) {
        startDate = start;
        endDate = end;
        loadLaporan(startDate.format('YYYY-MM-DD'),endDate.format('YYYY-MM-DD'));
    });
    $('#btnExport').on('click', function() {
      if (table) table.button('.buttons-excel').trigger();
    });
  });

  function loadLaporan(start, end) {
    $.ajax({
      url: '../../backend/api_laporan.php?action=lap_komisi_penjualan',
      method: 'POST',
      data: {tgl_awal: start, tgl_akhir: end},
      success: function(response) {
        if (response.status === "success") {

          const dt_table = response.data || [];
          if ($.fn.DataTable.isDataTable('#tabelLaporan')) {
            $('#tabelLaporan').DataTable().clear().destroy();
          }

          table = $('#tabelLaporan').DataTable({
            data: dt_table,
            columns: [
              { data: null, render: (data, type, row, meta) => meta.row + 1 },
              { data: "tanggal_transaksi" },
              { data: "no_transaksi" },
              { data: "nama_reseller" },
              { data: "gudang" },
              { data: "nama_produk" },
              { data: "jumlah" },
              {
                data: "jumlah_komisi",
                render: function(data) {
                  if (!data) return "Rp 0";
                  return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR'
                  }).format(data);
                }
              },
              // { data: "keterangan" },
            ],
            dom: 'Blfrtip',
            buttons: [
              {
                extend: 'excelHtml5',
                title: `Laporan Komisi Penjualan Tanggal ${start} - ${end}`,
                className: 'btn btn-success d-none',
                text: 'Export Excel'
              }
            ],
            scrollX: true,
            scrollCollapse: true,
            paging: true
          });
        } else {
          alert(response.message);
        }
      },
      error: function(xhr, status, error) {
        console.error("Error:", error);
      }
    });
  }

  function printReport() {
    document.getElementById("tglData").innerText = `Tanggal : ${startDate.format('YYYY-MM-DD')} - ${endDate.format('YYYY-MM-DD')}`;
    const rows = document.querySelectorAll('#tabelLaporan tbody tr');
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

  const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
  const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
</script>
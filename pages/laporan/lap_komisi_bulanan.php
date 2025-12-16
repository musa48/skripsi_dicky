<?php
include '../component/header.php';
date_default_timezone_set('Asia/Jakarta');
$today = date("m-Y");
?>
<div class="px-3 py-2 mt-2">
  <h2 style="width:-webkit-fill-available;">Laporan Komisi per-Bulan</h2>
  <div class="card shadow-md">
    <div class="d-flex flex-row card-title justify-content-between border border-top-0 border-bottom-2 p-3">
      <div class="d-flex flex-row w-75 align-items-center gap-2">
        <label class="fw-bold">Pilih Bulan & Tahun : </label>
        <input type="text" id="datePicker" class="datepicker form-control w-auto border border-2" placeholder="<?php echo $today; ?>" readonly>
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
            <th class="border border-primary">Jumlah Reseller</th>
            <th class="border border-primary">Jumlah Produk</th>
            <th class="border border-primary">Total Komisi</th>
          </tr>
        </thead>
      </table>
      <div id="printTable" class="d-none">
        <h2 class="text-center">Laporan Komisi Bulanan</h2>
        <br/><br/>
        <div class="d-flex justify-content-end me-3 mb-2">
          <span id="tglData"></span>
        </div>
        <table class="table table-bordered table-striped">
          <thead class="tale-dark">
            <tr>
              <th class="border border-primary">No.</th>
              <th class="border border-primary">Tanggal</th>
              <th class="border border-primary">Jumlah Reseller</th>
              <th class="border border-primary">Jumlah Produk</th>
              <th class="border border-primary">Total Komisi</th>
            </tr>
          </thead>
          <tbody id="printBody">
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include '../component/footer.php' ?>
<script>
  let table = null;
  let now = new Date();
  let bulan = now.getMonth() + 1;
  let tahun = now.getFullYear();
  loadLaporan(bulan, tahun);

  $(document).ready(function() {
    $('#datePicker').datepicker({
      format: 'mm-yyyy',
      minViewMode: 1,
      autoclose: true,
      todayHighlight: true
    }).on('changeDate', function(e) {
      [bulan, tahun] = $('#datePicker').val().split('-');
      loadLaporan(parseInt(bulan), parseInt(tahun));
    });

    $('#btnExport').on('click', function() {
      if (table) table.button('.buttons-excel').trigger();
    });
  });

  function loadLaporan(bulan, tahun) {
    
    let tgl = new Date(tahun,bulan, - 1);
    let bln = tgl.toLocaleString('id-ID', { month: 'long' });
    $.ajax({
      url: '../../backend/api_laporan.php?action=lap_komisi_bulanan',
      method: 'POST',
      data: {bln: bulan, thn: tahun},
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
              { data: "jumlah_reseller" },
              { data: "jumlahproduk" },
              {
                data: "totalkomisi",
                render: function(data) {
                  if (!data) return "Rp 0";
                  return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR'
                  }).format(data);
                }
              },
            ],
            dom: 'Blfrtip',
            buttons: [
              {
                extend: 'excelHtml5',
                title: `Laporan Komisi Bulan ${bln} - ${tahun}`,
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
    document.getElementById("tglData").innerText = `Periode : ${tahun} - ${bulan}`;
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
<?php
include '../component/header.php';
date_default_timezone_set('Asia/Jakarta');
$today = date("m-Y");
?>
<style>
  @media print {
  body * {
    visibility: hidden;
  }

  #printArea, #printArea * {
    visibility: visible !important;
  }

  #printArea {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    background: white;
  }
}
</style>
<div class="px-3 py-2 mt-2">
  <h2 style="width:-webkit-fill-available;">Laporan Komisi Reseller</h2>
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
      <!-- <table id="tabelLaporan" class="table table-striped table-bordered border-primary"></table> -->
    </div>
  </div>
</div>
<?php include '../component/footer.php'; ?>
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
    $.ajax({
      url: '../../backend/api_laporan.php?action=lap_komisi_reseller',
      method: 'POST',
      data: {bln: bulan, thn: tahun},
      success: function(response) {
        if (response.status === "success") {
          showLaporanReseller(response.data, bulan, tahun);
        } else {
          alert(response.message);
        }
      },
      error: function(xhr, status, error) {
        console.error("Error:", error);
      }
    });
  }

  function showLaporanReseller(data, bulan, tahun) {
    let tgl = new Date(tahun,bulan, - 1);
    let bln = tgl.toLocaleString('id-ID', { month: 'long' });
    let jumlahHari = new Date(tahun, bulan, 0).getDate();
    let grouped = {};

    if (!Array.isArray(data) || data.length === 0) {
      $('.card-body').html(`
        <div class="alert alert-warning text-center">
          Tidak ada data untuk bulan ${bln} tahun ${tahun}.
        </div>
      `);
      return;
    }

    data.forEach(row => {
      let nama = row.nama_reseller;
      let tanggal = new Date(row.tanggal_transaksi).getDate();

      if (!grouped[nama]) {
        grouped[nama] = {
          hari: Array.from({ length: jumlahHari }, () => ({ pembelian: 0, komisi: 0 }))
        };
      }

      grouped[nama].hari[tanggal - 1].pembelian += parseFloat(row.jumlahproduk || 0);
      grouped[nama].hari[tanggal - 1].komisi += parseFloat(row.totalkomisi || 0);
    });

    let html = `
      <table id="tabelLaporan" class="table table-bordered table-striped nowrap">
        <thead>
          <tr>
            <th>No.</th>
            <th>Nama Reseller</th>`;
    for (let i = 1; i <= jumlahHari; i++) {
      html += `<th>Tgl ${i}</th>`;
    }
    html += `</tr></thead><tbody>`;

    Object.keys(grouped).forEach(nama => {
      let info = grouped[nama];
      html += `<tr>
                <td></td>
                <td>${nama}</td>`;
      info.hari.forEach((h, idx) => {
        let isi = `
          <div><strong>${h.pembelian}</strong> produk</div>
          <small>Rp ${Intl.NumberFormat('id-ID').format(h.komisi)}</small>
        `;
        html += `<td>${isi}</td>`;
      });
      html += `</tr>`;
    });
    html += `</tbody></table>`;
    $('.card-body').html(html);

    table = $('#tabelLaporan').DataTable({
      scrollX: true,
      scrollCollapse: true,
      paging: true,
      fixedColumns: { leftColumns: 2 },
      dom: 'Blfrtip',
      buttons: [
        {
          extend: 'excelHtml5',
          title: `Laporan Komisi Reseller ${bln} - ${tahun}`,
          className: 'btn btn-success d-none',
          text: 'Export Excel'
        }
      ],
      columnDefs: [{
        targets: 0,
        data: null,
        orderable: false,
        searchable: false,
        render: (data, type, row, meta) => meta.row + 1
      }]
    });
  }

  function printReport() {
    $.ajax({
      url: '../../backend/api_laporan.php?action=lap_komisi_reseller',
      method: 'POST',
      data: { bln: bulan, thn: tahun },
      success: function(response) {
        if (response.status === "success") {
          const data = response.data;

          let html = `
            <div id="printArea">
              <h3 style="text-align:center;">Laporan Komisi Reseller</h3>
              <br/>
              <span style="display:block; text-align:left; margin-bottom:10px;">
                Periode: ${tahun} - ${bulan}
              </span>
              <table class="table table-bordered table-striped" style="border-collapse: collapse; width: 100%; text-align:center;">
                <thead>
                  <tr>
                    <th>No.</th>
                    <th>Nama Reseller</th>
                    <th>Tanggal Transaksi</th>
                    <th>Jumlah Produk</th>
                    <th>Total Komisi</th>
                  </tr>
                </thead>
                <tbody>`;

          data.forEach((row, i) => {
            html += `
              <tr>
                <td>${i + 1}</td>
                <td>${row.nama_reseller}</td>
                <td>${row.tanggal_transaksi}</td>
                <td>${row.jumlahproduk}</td>
                <td>Rp ${Intl.NumberFormat('id-ID').format(row.totalkomisi)}</td>
              </tr>`;
          });

          html += `</tbody></table></div>`;

          let container = document.getElementById('printArea');
          if (!container) {
            container = document.createElement('div');
            container.id = 'printArea';
            document.body.appendChild(container);
          }
          container.innerHTML = html;
          container.classList.remove('d-none');
          window.print();
          container.classList.add('d-none');
        }
      },
      error: function(xhr, status, error) {
        console.error("Error:", error);
      }
    });
  }

  const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
  const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
</script>
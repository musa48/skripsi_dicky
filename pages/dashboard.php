<?php
include 'component/header.php';
?>
<div class="d-flex flex-column py-4">
  <div class="d-flex mb-2 ms-4 gap-4">
      <div class="col-md-12">
          <h1>Dashboard</h1>
      </div>
  </div>
  <div class="card shadow-md mx-3 my-2 p-4 h-fit">
    <div class="d-flex flex-row mb-4 gap-4">
      <!-- Total Produk Makanan Card -->
      <div class="card bg-info bg-gradient shadow rounded px-4 d-flex flex-column w-50">
        <p class="mb-2 fw-semibold fs-4 text-white">Jumlah Produk</p>
        <div class="d-flex py-2 flex-row align-content-center justify-content-between align-items-center border-bottom border-3">
          <svg xmlns="http://www.w3.org/2000/svg" width="90" height="75" fill="white" class="bi bi-fork-knife" viewBox="0 0 16 16">
            <path d="M13 .5c0-.276-.226-.506-.498-.465-1.703.257-2.94 2.012-3 8.462a.5.5 0 0 0 .498.5c.56.01 1 .13 1 1.003v5.5a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5zM4.25 0a.25.25 0 0 1 .25.25v5.122a.128.128 0 0 0 .256.006l.233-5.14A.25.25 0 0 1 5.24 0h.522a.25.25 0 0 1 .25.238l.233 5.14a.128.128 0 0 0 .256-.006V.25A.25.25 0 0 1 6.75 0h.29a.5.5 0 0 1 .498.458l.423 5.07a1.69 1.69 0 0 1-1.059 1.711l-.053.022a.92.92 0 0 0-.58.884L6.47 15a.971.971 0 1 1-1.942 0l.202-6.855a.92.92 0 0 0-.58-.884l-.053-.022a1.69 1.69 0 0 1-1.059-1.712L3.462.458A.5.5 0 0 1 3.96 0z"/>
          </svg>
          <h1 class="fw-bold text-end text-white p-0 m-0" style="font-size: 5rem;" id="totalMakanan"></h1>
        </div>
       <?php if($is_admin) : ?>
        <div class="d-flex justify-content-end py-2">
          <a href="#" class="text-white text-decoration-none textLink">View more →</a>
        </div>
       <?php endif ?>
      </div>
      <!-- Total Produk Minuman Card -->
      <div class="card bg-success bg-gradient shadow rounded px-4 d-flex flex-column w-50">
        <p class="mb-2 fw-semibold fs-4 text-white">Jumlah Produk</p>
        <div class="d-flex py-2 flex-row align-content-center align-items-center justify-content-between gap-3 border-bottom border-3">
          <svg xmlns="http://www.w3.org/2000/svg" width="95" height="82" fill="white" class="bi bi-fork-knife" viewBox="0 0 16 16">
            <path d="M13.902.334a.5.5 0 0 1-.28.65l-2.254.902-.4 1.927c.376.095.715.215.972.367.228.135.56.396.56.82q0 .069-.011.132l-.962 9.068a1.28 1.28 0 0 1-.524.93c-.488.34-1.494.87-3.01.87s-2.522-.53-3.01-.87a1.28 1.28 0 0 1-.524-.93L3.51 5.132A1 1 0 0 1 3.5 5c0-.424.332-.685.56-.82.262-.154.607-.276.99-.372C5.824 3.614 6.867 3.5 8 3.5c.712 0 1.389.045 1.985.127l.464-2.215a.5.5 0 0 1 .303-.356l2.5-1a.5.5 0 0 1 .65.278M9.768 4.607A14 14 0 0 0 8 4.5c-1.076 0-2.033.11-2.707.278A3.3 3.3 0 0 0 4.645 5c.146.073.362.15.648.222C5.967 5.39 6.924 5.5 8 5.5c.571 0 1.109-.03 1.588-.085zm.292 1.756C9.445 6.45 8.742 6.5 8 6.5c-1.133 0-2.176-.114-2.95-.308a6 6 0 0 1-.435-.127l.838 8.03c.013.121.06.186.102.215.357.249 1.168.69 2.438.69s2.081-.441 2.438-.69c.042-.029.09-.094.102-.215l.852-8.03a6 6 0 0 1-.435.127 9 9 0 0 1-.89.17zM4.467 4.884s.003.002.005.006zm7.066 0-.005.006zM11.354 5a3 3 0 0 0-.604-.21l-.099.445.055-.013c.286-.072.502-.149.648-.222"/>
          </svg>
          <h1 class="fw-bold text-end text-white p-0 m-0" style="font-size: 5rem;" id="totalMinuman"></h1>
        </div>
       <?php if($is_admin) : ?>
        <div class="d-flex justify-content-end py-2">
          <a href="#" class="text-white text-decoration-none textLink">View more →</a>
        </div>
       <?php endif ?>
      </div><!-- Transaksi Makanan Hari Ini Card -->
      <div class="card bg-primary bg-gradient shadow rounded px-4 d-flex flex-column w-50">
        <p class="mb-2 fw-semibold fs-4 text-white">Transaksi Hari Ini</p>
        <div class="d-flex py-2 flex-row align-content-center align-items-center justify-content-between gap-3 border-bottom border-3">
          <svg xmlns="http://www.w3.org/2000/svg" width="90" height="75" fill="white" class="bi bi-fork-knife" viewBox="0 0 16 16">
            <path d="M13 .5c0-.276-.226-.506-.498-.465-1.703.257-2.94 2.012-3 8.462a.5.5 0 0 0 .498.5c.56.01 1 .13 1 1.003v5.5a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5zM4.25 0a.25.25 0 0 1 .25.25v5.122a.128.128 0 0 0 .256.006l.233-5.14A.25.25 0 0 1 5.24 0h.522a.25.25 0 0 1 .25.238l.233 5.14a.128.128 0 0 0 .256-.006V.25A.25.25 0 0 1 6.75 0h.29a.5.5 0 0 1 .498.458l.423 5.07a1.69 1.69 0 0 1-1.059 1.711l-.053.022a.92.92 0 0 0-.58.884L6.47 15a.971.971 0 1 1-1.942 0l.202-6.855a.92.92 0 0 0-.58-.884l-.053-.022a1.69 1.69 0 0 1-1.059-1.712L3.462.458A.5.5 0 0 1 3.96 0z"/>
          </svg>
          <h1 class="fw-bold text-end text-white p-0 m-0" style="font-size: 5rem;" id="trsMakanan"></h1>
        </div>
       <?php if($is_admin) : ?>
        <div class="d-flex justify-content-end py-2">
          <a href="#" class="text-white text-decoration-none textLink">View more →</a>
        </div>
       <?php endif ?>
      </div>
      <!-- Transaksi Minuman Hari ini Card -->
      <div class="card bg-danger bg-gradient shadow rounded px-4 d-flex flex-column w-50">
        <p class="mb-2 fw-semibold fs-4 text-white">Transaksi Hari Ini</p>
        <div class="d-flex py-2 flex-row align-content-center align-items-center justify-content-between gap-3 border-bottom border-3">
          <svg xmlns="http://www.w3.org/2000/svg" width="95" height="82" fill="white" class="bi bi-fork-knife" viewBox="0 0 16 16">
            <path d="M13.902.334a.5.5 0 0 1-.28.65l-2.254.902-.4 1.927c.376.095.715.215.972.367.228.135.56.396.56.82q0 .069-.011.132l-.962 9.068a1.28 1.28 0 0 1-.524.93c-.488.34-1.494.87-3.01.87s-2.522-.53-3.01-.87a1.28 1.28 0 0 1-.524-.93L3.51 5.132A1 1 0 0 1 3.5 5c0-.424.332-.685.56-.82.262-.154.607-.276.99-.372C5.824 3.614 6.867 3.5 8 3.5c.712 0 1.389.045 1.985.127l.464-2.215a.5.5 0 0 1 .303-.356l2.5-1a.5.5 0 0 1 .65.278M9.768 4.607A14 14 0 0 0 8 4.5c-1.076 0-2.033.11-2.707.278A3.3 3.3 0 0 0 4.645 5c.146.073.362.15.648.222C5.967 5.39 6.924 5.5 8 5.5c.571 0 1.109-.03 1.588-.085zm.292 1.756C9.445 6.45 8.742 6.5 8 6.5c-1.133 0-2.176-.114-2.95-.308a6 6 0 0 1-.435-.127l.838 8.03c.013.121.06.186.102.215.357.249 1.168.69 2.438.69s2.081-.441 2.438-.69c.042-.029.09-.094.102-.215l.852-8.03a6 6 0 0 1-.435.127 9 9 0 0 1-.89.17zM4.467 4.884s.003.002.005.006zm7.066 0-.005.006zM11.354 5a3 3 0 0 0-.604-.21l-.099.445.055-.013c.286-.072.502-.149.648-.222"/>
          </svg>
          <h1 class="fw-bold text-end text-white p-0 m-0" style="font-size: 5rem;" id="trsMinuman"></h1>
        </div>
       <?php if($is_admin) : ?>
        <div class="d-flex justify-content-end py-2">
          <a href="#" class="text-white text-decoration-none textLink">View more →</a>
        </div>
       <?php endif ?>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6">
        <div class="chart-box">
            <canvas id="chartTransaksi"></canvas>
        </div>
      </div>
      <div class="col-md-6">
        <div class="chart-box" id="chartJenisPemesananWrapper">
          <canvas id="chartJenisPemesanan"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'component/footer.php'; ?>
<script>
    $(document).ready(function() {
        $.ajax({
    url: '../backend/api_dashboard.php',
    method: 'GET',
    dataType: 'json',
    success: function(response) {
      if (response.status === 'success') {

        $('#totalMakanan').text(response.total_produk?.makanan ?? 0);
        $('#totalMinuman').text(response.total_produk?.minuman ?? 0);
        $('#trsMakanan').text(response.transaksi_harian?.makanan ?? 0);
        $('#trsMinuman').text(response.transaksi_harian?.minuman ?? 0);

        const labels = response.chart_mingguan.map(item => item.minggu);
        const values = response.chart_mingguan.map(item => item.total);

        const chartData = [
          response.chart_pemesanan.dine_in,
          response.chart_pemesanan.take_away,
          response.chart_pemesanan.online
        ];

        const ctx = $('#chartTransaksi');
        new Chart(ctx, {
          type: 'line',
          data: {
            labels: labels,
            datasets: [{
              label: 'Transaksi per Minggu',
              data: values,
              borderColor: 'rgba(220,53,69,0.9)',
              backgroundColor: 'rgba(220,53,69,0.2)',
              borderWidth: 2,
              fill: true,
              tension: 0.4
            }]
          },
          options: {
            scales: {
              y: { beginAtZero: true }
            },
            plugins: {
              legend: { display: true },
              title: {
                display: true,
                text: 'Chart Transaksi Bulan '+ response.bulan
              }
            }
          }
        });
        if (chartData.every(v => v === 0)) {
          $('#chartJenisPemesananWrapper').html(`
              <p class="text-center text-muted">Belum ada transaksi bulan ini</p>
          `);
        } else {
          const cpie = document.getElementById('chartJenisPemesanan').getContext('2d');
          new Chart(cpie, {
              type: 'pie',
              data: {
                  labels: ['Dine In', 'Take Away', 'Online'],
                  datasets: [{
                      data: chartData,
                      backgroundColor: [
                          '#36A2EB',
                          '#FFCE56',
                          '#FF6384'
                      ]
                  }]
              },
              options: {
                  responsive: true,
                  plugins: {
                      legend: {
                          position: 'bottom'
                      }
                  }
              }
          });
        }
      } else {
        alert('Gagal memuat data dashboard!');
      }
    },
    error: function(xhr, status, error) {
      console.error('Error:', error);
    }
  });
});
</script>
<style>
  .textLink:hover {
    font-weight: bolder;
  }
  </style>

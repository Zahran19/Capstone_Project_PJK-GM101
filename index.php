<?php 
// Memuat data dan konfigurasi dasar
include 'data.php'; 

// Memuat bagian atas kerangka HTML
include 'header.php'; 
?>

<style>
  /* HANYA MENGIMPOR FONT DAN WARNA DARI KODE PERTAMA */
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

  .title-dark { color: #1e293b; }
  .title-cyan { color: #06b6d4; }

  /* Memaksa penghapusan SEMUA jenis efek bayangan/cahaya saat tombol di-hover */
  .btn-primary:hover, .btn-primary:focus, .btn-primary:active { box-shadow: none !important; outline: none !important; filter: none !important; }
</style>

<main class="main-container">
  
  <div class="page-header">
    <div class="badge-ai">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
      AI Powered Engine
    </div>
    <h1 class="page-title"><span class="title-dark">Sales</span> <span class="title-cyan">Forecasting</span></h1>
    <p class="page-subtitle">Modul Analitik Prediktif Berbasis Machine Learning (Prophet) untuk Memproyeksikan Pendapatan Kotor (USD).</p>
  </div>

  <div class="control-panel">
    <div class="control-group">
      <div class="control-label">Segmen Produk</div>
      <div class="cat-selector" id="catGrid">
        <?php foreach ($categories as $cat) { ?>
            <button class="cat-btn" data-cat="<?= $cat['id'] ?>">
              <?= $cat['icon'] ?>
              <?= $cat['label'] ?>
            </button>
        <?php } ?>
      </div>
    </div>

    <div class="v-divider"></div>

    <div class="control-group date-control-group">
      <div class="control-label">Periode Analisis Prediksi</div>
      <div class="panels-wrapper">
        <div class="time-panel active" id="panelPeriod">
          <div class="date-inputs">
            <select id="periodSelect">
              <option value="" disabled selected>Pilih Periode (Mingguan)</option>
              <?php for($i = 1; $i <= 100; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?> Minggu ke Depan</option>
              <?php endfor; ?>
            </select>
          </div>
        </div>
      </div>
    </div>

    <div class="action-group">
      <button class="btn-secondary" id="resetBtn" onclick="resetSession()">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
        Reset
      </button>
      <button class="btn-primary" id="predictBtn" onclick="startPrediction()">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
        Mulai Prediksi
      </button>
    </div>
  </div>

  <div class="empty-state" id="emptyState">
    <div class="empty-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><line x1="3" x2="21" y1="9" y2="9"/><path d="m9 16 3-3 3 3"/></svg>
    </div>
    <h2>Area Kerja Analisis</h2>
    <p>Silakan sesuaikan konfigurasi segmen produk dan periode yang Anda inginkan di panel atas, lalu klik <strong>Mulai Prediksi</strong> untuk memuat visualisasi data.</p>
  </div>

  <div class="loading-overlay" id="loadingOverlay">
    <div class="loading-steps">
      <div class="loading-step" id="step1"><div class="step-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg></div><span>Sinkronisasi database pendapatan historis...</span></div>
      <div class="loading-step" id="step2"><div class="step-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg></div><span>Mengeksekusi pemodelan prediktif Prophet...</span></div>
      <div class="loading-step" id="step3"><div class="step-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg></div><span>Kalkulasi matriks evaluasi (MAE, RMSE, MAPE)...</span></div>
      <div class="loading-step" id="step4"><div class="step-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg></div><span>Generasi analisis mendalam Gemini AI...</span></div>
      <div class="loading-step" id="step5"><div class="step-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg></div><span>Mengekstrak tren & berita pasar eksternal...</span></div>
    </div>
  </div>

  <div class="results" id="results">
    
    <div class="metrics-grid">
      <div class="metric-card hover-card m-1">
        <div class="metric-title">Estimasi Total Pendapatan</div>
        <div class="metric-value" id="mTotal">—</div>
        <div class="metric-trend up" id="mDelta1"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 19V5M5 12l7-7 7 7"/></svg> Tren Positif</div>
      </div>
      <div class="metric-card hover-card m-2">
        <div class="metric-title">Rata-Rata Pendapatan Mingguan</div>
        <div class="metric-value" id="mAvg">—</div>
        <div class="metric-trend info">Stabil</div>
      </div>
      <div class="metric-card hover-card m-3">
        <div class="metric-title">Potensi Pendapatan Tertinggi</div>
        <div class="metric-value" id="mPeak">—</div>
        <div class="metric-trend info">🏆 Puncak Transaksi</div>
      </div>
      <div class="metric-card hover-card m-4">
        <div class="metric-title">MAPE (Error Model)</div>
        <div class="metric-value" id="mMape">—</div>
        <div class="metric-trend info" id="mAccuracy">Akurasi: —</div>
      </div>
    </div>

    <div class="panel-grid">
      <div class="chart-card hover-card">
        <div class="chart-header">
          <h2 class="chart-title" id="chartTitle">Grafik Pergerakan Pendapatan</h2>
          <p class="chart-subtitle" id="chartSub">Estimasi naik-turunnya pendapatan kotor Anda (dalam USD) untuk beberapa minggu ke depan.</p>
        </div>
        <div class="chart-canvas-wrap">
          <canvas id="mainChart"></canvas>
        </div>
        
        <div style="margin-top: 32px;">
            <h2 class="chart-title" style="font-size: 14px;">Tabel Hasil Prediksi Mingguan</h2>
            <div style="max-height: 350px; overflow: auto; margin-top: 12px; border-radius: 8px; border: 1px solid var(--border);">
                <table class="forecast-table" id="forecastTable">
                   </table>
            </div>
        </div>
      </div>

      <div class="chart-card hover-card">
        <div class="chart-header">
          <h2 class="chart-title">Distribusi Usia & Gender</h2>
          <p class="chart-subtitle">Profil demografi konsumen yang mendominasi transaksi Anda.</p>
        </div>
        
        <div class="donut-container">
          <div class="donut-wrap"><canvas id="donutChart"></canvas></div>
          <div class="legend-list" id="donutLegend"></div>
        </div>

        <div class="gender-wrap" id="genderBars"></div>

        <div class="chart-header" style="margin-top:32px;">
          <h2 class="chart-title" style="font-size:14px;">Model Evaluation Metrics</h2>
          <p class="chart-subtitle">Indikator error & akurasi algoritma Machine Learning (Prophet).</p>
        </div>
        
        <div class="eval-list" id="evalMetricsList">
           </div>

      </div>
    </div>

    <div class="ai-grid">
      <div class="ai-report hover-card">
        <div class="ai-header">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
          <h3>Wawasan Gemini</h3>
        </div>
        <div class="ai-body">
          <div class="ai-text" id="wawasanText">Memuat wawasan eksekutif tentang pendapatan...</div>
          <div class="ai-insights" id="aiInsights"></div>
        </div>
      </div>

      <div class="ai-report hover-card">
        <div class="ai-header" style="background: rgba(59, 130, 246, 0.05);">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" color="var(--info)"><circle cx="12" cy="12" r="10"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/><line x1="2" y1="12" x2="22" y2="12"/></svg>
          <h3 style="color: var(--text-main);">Aliran Pasar Langsung</h3>
        </div>
        <div class="ai-body">
          <div class="ai-text" id="aliranText">Memuat tren pasar eksternal...</div>
          <div class="news-title">📰 Berita & Tren Pasar Makro Terkini</div>
          <div class="news-list" id="newsList"></div>
        </div>
      </div>
    </div>

    <div class="ai-report hover-card chat-wrapper">
      <div class="ai-header" style="background: rgba(0, 188, 212, 0.05);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        <h3>Konsultasi Bisnis Berbasis Sesi</h3>
      </div>
      <div class="ai-body" style="padding: 20px;">
        <div class="chat-history" id="chatHistory">
          <div class="chat-msg ai">Halo! Aku adalah asisten strategi bisnismu. Berdasarkan data prediksi pendapatan kotor (USD) dan hasil evaluasi metrik Time Series (MAE, RMSE, MAPE) di atas, apakah ada bagian tertentu yang ingin Anda saya jelaskan lebih lanjut?</div>
        </div>
        <div class="chat-input-area">
          <input type="text" id="chatInput" placeholder="Ketik pertanyaan lanjutan strategi bisnis atau pendapatan..." onkeypress="if(event.key === 'Enter') sendChatMessage()">
          <button class="chat-btn" onclick="sendChatMessage()">Kirim</button>
        </div>
        <div class="report-footer" style="margin-top: 16px;">
          <span>Generated by SmartSeller AI Engine powered by Gemini 1.5 Pro</span>
          <span>Riwayat obrolan diikat otomatis ke memori server via sesi.</span>
        </div>
      </div>
    </div>

  </div>
</main>

<?php 
// Memuat bagian bawah kerangka HTML dan script JS
include 'footer.php'; 
?>
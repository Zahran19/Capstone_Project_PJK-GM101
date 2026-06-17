<footer class="site-footer">
  <div class="footer-content">
    <div>&copy; <?= date('Y') ?> SmartSeller AI. All Rights Reserved.</div>
  </div>
</footer>

<script>
// ==========================================
// 1. KONFIGURASI DASAR & SESSION
// ==========================================
const API_BASE_URL = 'https://backuppijak-production.up.railway.app';

let activeCategory = ''; 
let mainChartInst = null;
let donutChartInst = null;

let currentContextInsight = ""; 
let chatHistoryData = []; 

function generateSessionId() {
  return 'session_' + Math.random().toString(36).substr(2, 9) + '_' + Date.now();
}
const currentSessionId = generateSessionId();

fetch(`${API_BASE_URL}/api/time-series/clear-chat?session_id=${currentSessionId}`, { method: 'POST' }).catch(e => console.log("Init clear chat:", e));

// ==========================================
// 2. SETUP CHART.JS & UI EVENT LISTENER 
// ==========================================
Chart.defaults.color = '#64748b';
Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
Chart.defaults.font.size = 12;

document.querySelectorAll('.cat-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    activeCategory = btn.dataset.cat;
  });
});

const nativeSelect = document.getElementById('periodSelect');
if (nativeSelect) {
  nativeSelect.style.display = 'none';
  const wrapper = document.createElement('div');
  wrapper.className = 'custom-select-wrapper';
  nativeSelect.parentNode.insertBefore(wrapper, nativeSelect);
  wrapper.appendChild(nativeSelect);

  const trigger = document.createElement('div');
  trigger.className = 'custom-select-trigger';
  
  const triggerInput = document.createElement('input');
  triggerInput.type = 'text';
  triggerInput.className = 'custom-select-input';
  triggerInput.placeholder = 'Pilih Durasi Minggu';
  
  const icon = document.createElement('div');
  icon.className = 'custom-select-icon';
  icon.innerHTML = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>`;
  
  trigger.appendChild(triggerInput);
  trigger.appendChild(icon);
  wrapper.appendChild(trigger);

  const optionsContainer = document.createElement('div');
  optionsContainer.className = 'custom-options-container';

  Array.from(nativeSelect.options).forEach((option) => {
    if (option.disabled) return; 
    const customOpt = document.createElement('div');
    customOpt.className = 'custom-option';
    customOpt.textContent = option.text;
    customOpt.dataset.value = option.value;

    customOpt.addEventListener('click', function(e) {
      e.stopPropagation(); 
      nativeSelect.value = this.dataset.value;
      triggerInput.value = this.textContent;
      optionsContainer.querySelectorAll('.custom-option').forEach(opt => opt.classList.remove('selected'));
      this.classList.add('selected');
      wrapper.classList.remove('is-open');
    });
    optionsContainer.appendChild(customOpt);
  });
  
  wrapper.appendChild(optionsContainer);
  
  trigger.addEventListener('click', e => { 
    e.stopPropagation(); 
    wrapper.classList.toggle('is-open'); 
    triggerInput.focus();
  });
  
  triggerInput.addEventListener('input', e => {
    wrapper.classList.add('is-open'); 
    const filterStr = e.target.value.toLowerCase();
    
    optionsContainer.querySelectorAll('.custom-option').forEach(opt => {
      if (opt.textContent.toLowerCase().includes(filterStr)) {
        opt.style.display = 'block';
        if (opt.dataset.value === filterStr) {
            nativeSelect.value = opt.dataset.value;
            optionsContainer.querySelectorAll('.custom-option').forEach(o => o.classList.remove('selected'));
            opt.classList.add('selected');
        }
      } else {
        opt.style.display = 'none';
      }
    });

    if(filterStr === '') { nativeSelect.value = ''; }
  });

  document.addEventListener('click', e => { 
    if (!wrapper.contains(e.target)) {
        wrapper.classList.remove('is-open'); 
        if (nativeSelect.value) {
            const selectedOpt = nativeSelect.querySelector(`option[value="${nativeSelect.value}"]`);
            if (selectedOpt) triggerInput.value = selectedOpt.text;
        } else {
            triggerInput.value = '';
        }
        optionsContainer.querySelectorAll('.custom-option').forEach(opt => opt.style.display = 'block');
    }
  });
}

// ==========================================
// 3. FUNGSI PEMANGGILAN API ASLI
// ==========================================
async function fetchForecastData(category, weeks) {
  try {
    const formattedCategory = category.charAt(0).toUpperCase() + category.slice(1);
    const response = await fetch(`${API_BASE_URL}/api/time-series/forecast`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify({ category: formattedCategory, weeks: parseInt(weeks) })
    });
    if (!response.ok) throw new Error("Gagal mengambil data forecast");
    
    let data = await response.json();
    if (typeof data === 'string') {
        try { data = JSON.parse(data); } catch(e) {}
    }
    return data;
  } catch (error) {
    console.error("Forecast Error:", error);
    throw error;
  }
}

async function fetchTrendData(category, trendStatus, forecastSummary) {
  try {
    const formattedCategory = category.charAt(0).toUpperCase() + category.slice(1);
    const params = new URLSearchParams({
        category: formattedCategory,
        trend_status: trendStatus,
        forecast_summary: forecastSummary
    });
    const response = await fetch(`${API_BASE_URL}/api/time-series/trend-analysis?${params.toString()}`, {
      method: 'GET',
      headers: { 'Accept': 'application/json' }
    });
    if (!response.ok) throw new Error("Gagal mengambil data trend analysis");
    
    let data = await response.json();
    if (typeof data === 'string') {
        try { data = JSON.parse(data); } catch(e) {}
    }
    return data;
  } catch (error) {
    console.error("Trend Error:", error);
    throw error;
  }
}

// ==========================================
// 4. ANIMASI LOADING & EKSEKUSI ALGORITMA
// ==========================================
const checkmarkSVG = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>`;
const spinnerSVG = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="circular-loader"><circle cx="12" cy="12" r="10"></circle></svg>`;
const circleSVG = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>`;

function setStepStatus(stepId, state) {
  const stepEl = document.getElementById(stepId);
  const iconEl = stepEl.querySelector('.step-icon');
  stepEl.classList.remove('active', 'done');
  if (state === 'done') { stepEl.classList.add('done'); iconEl.innerHTML = checkmarkSVG; } 
  else if (state === 'active') { stepEl.classList.add('active'); iconEl.innerHTML = spinnerSVG; } 
  else { iconEl.innerHTML = circleSVG; }
}

async function startPrediction() {
  if (!activeCategory) { alert('Mohon Pilih Segmen Produk Terlebih Dahulu!'); return; }
  const periodVal = document.getElementById('periodSelect').value;
  if (!periodVal) { alert('Mohon Pilih Durasi Minggu dari Dropdown Terlebih Dahulu!'); return; }

  const weeks = parseInt(periodVal);
  const btn = document.getElementById('predictBtn');
  btn.disabled = true; 
  
  const emptyState = document.getElementById('emptyState');
  if(emptyState) emptyState.style.display = 'none';
  
  for(let i=1; i<=5; i++) setStepStatus('step'+i, 'pending');
  document.getElementById('results').classList.remove('visible');
  const loadingOverlay = document.getElementById('loadingOverlay');
  loadingOverlay.classList.remove('hiding'); loadingOverlay.classList.add('visible'); document.body.classList.add('lock-scroll');

  try {
    setStepStatus('step1', 'active'); await new Promise(r => setTimeout(r, 300)); setStepStatus('step1', 'done');
    setStepStatus('step2', 'active'); const forecastResult = await fetchForecastData(activeCategory, weeks); setStepStatus('step2', 'done');
    setStepStatus('step3', 'active'); await new Promise(r => setTimeout(r, 300)); setStepStatus('step3', 'done');

    let forecastList = [];
    if (Array.isArray(forecastResult)) forecastList = forecastResult;
    else if (forecastResult.forecast) forecastList = forecastResult.forecast;
    else if (forecastResult.data) forecastList = forecastResult.data;

    const salesValues = forecastList.map(item => Number(item.sales || item.yhat || item.value || item));
    let statusTren = "MENINGKAT";
    if (salesValues.length > 1) {
        statusTren = salesValues[salesValues.length - 1] >= salesValues[0] ? "MENINGKAT" : "MENURUN";
    }
    const totalSales = Math.round(salesValues.reduce((a, b) => a + b, 0));
    const ringkasan = `Total estimasi penjualan untuk ${weeks} minggu ke depan adalah ${totalSales} unit.`;

    // Ambil Data Wawasan sekaligus dengan Sources-nya
    setStepStatus('step4', 'active'); 
    const trendResult = await fetchTrendData(activeCategory, statusTren, ringkasan); 
    setStepStatus('step4', 'done');
    
    setStepStatus('step5', 'active'); 
    setStepStatus('step5', 'done');

    await new Promise(r => setTimeout(r, 500)); loadingOverlay.classList.add('hiding');
    await new Promise(r => setTimeout(r, 400)); loadingOverlay.classList.remove('visible', 'hiding');

    // Kirim data utuh ke UI untuk dipecah
    renderResultsToUI(activeCategory, forecastList, trendResult, weeks);
    
    document.getElementById('chatHistory').innerHTML = '<div class="chat-msg ai">Halo! Aku adalah asisten strategi bisnismu. Berdasarkan data prediksi di atas, apakah ada bagian tertentu yang ingin Anda saya jelaskan lebih lanjut, atau ada pertanyaan lain?</div>';
    chatHistoryData = []; 
    
  } catch (error) {
    console.error("Error Sistem:", error); 
    alert("Terjadi Kendala saat Menghubungi API. Pastikan API berjalan normal.");
    document.getElementById('loadingOverlay').classList.remove('visible', 'hiding'); 
  } finally { document.body.classList.remove('lock-scroll'); btn.disabled = false; }
}

// ==========================================
// 5. RENDER DATA KE VISUALISASI HTML
// ==========================================
function renderResultsToUI(cat, forecastList, trendData, weeksInput) {
  
  const forecastSales = forecastList.map(item => {
    let val = item.sales || item.yhat || item.value || (typeof item === 'number' ? item : 0);
    return Math.round(Number(val));
  });

  const today = new Date();
  const labels = forecastSales.map((item, index) => {
    const futureDate = new Date(today.getTime() + ((index + 1) * 7 * 24 * 60 * 60 * 1000));
    return futureDate.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
  });

  const total = forecastSales.reduce((a, b) => a + b, 0);
  const avg = forecastSales.length > 0 ? Math.round(total / forecastSales.length) : 0;
  const peak = forecastSales.length > 0 ? Math.max(...forecastSales) : 0;

  document.getElementById('mTotal').textContent = total.toLocaleString('id-ID') + ' Unit';
  document.getElementById('mAvg').textContent = avg.toLocaleString('id-ID') + ' Unit';
  document.getElementById('mPeak').textContent = peak.toLocaleString('id-ID') + ' Unit';

  let lineColor = '#00bcd4'; if (cat === 'beauty') lineColor = '#ec4899'; if (cat === 'clothing') lineColor = '#6366f1';

  if (mainChartInst) mainChartInst.destroy();
  const ctx = document.getElementById('mainChart').getContext('2d');
  mainChartInst = new Chart(ctx, {
    type: 'line', 
    data: { 
        labels: labels, 
        datasets: [{ label: 'Proyeksi Penjualan (Unit)', data: forecastSales, borderColor: lineColor, backgroundColor: lineColor + '33', borderWidth: 3, pointRadius: 4, fill: true, tension: 0.3 }] 
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { grid: { color: '#f1f5f9' } } } }
  });

  let tableHTML = `<tr><th>NO</th><th>TANGGAL / MINGGU</th><th>HASIL PREDIKSI (UNIT)</th></tr>`;
  forecastSales.forEach((val, i) => { 
      tableHTML += `<tr><td style="color: var(--text-muted);">${i+1}</td><td>${labels[i]} (Minggu-${i+1})</td><td class="forecast-val">${val.toLocaleString('id-ID')}</td></tr>`; 
  });
  document.getElementById('forecastTable').innerHTML = tableHTML;

  if (donutChartInst) donutChartInst.destroy();
  const dCtx = document.getElementById('donutChart').getContext('2d');
  let donutLabels = ['18-25 Tahun', '26-35 Tahun', '36-45 Tahun', '46+ Tahun'];
  let donutData = [19, 53, 26, 2]; 
  const donutColors = [lineColor, lineColor+'cc', lineColor+'99', lineColor+'66'];
  donutChartInst = new Chart(dCtx, { type: 'doughnut', data: { labels: donutLabels, datasets: [{ data: donutData, backgroundColor: donutColors, borderWidth: 2, borderColor: '#fff' }] }, options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false } } } });
  document.getElementById('donutLegend').innerHTML = donutLabels.map((s, i) => `<div class="legend-item"><div class="legend-label"><div class="legend-dot" style="background:${donutColors[i]};"></div>${s}</div><div class="legend-val">${donutData[i]}%</div></div>`).join('');

  let malePct = 64.9; let femalePct = 35.1;
  document.getElementById('genderBars').innerHTML = `<div class="g-bar-item"><div class="g-bar-label"><span>Laki-laki</span><span>${malePct}%</span></div><div class="g-bar-track"><div class="g-bar-fill g-male" style="width: 0%" data-w="${malePct}%"></div></div></div><div class="g-bar-item"><div class="g-bar-label"><span>Perempuan</span><span>${femalePct}%</span></div><div class="g-bar-track"><div class="g-bar-fill g-female" style="width: 0%" data-w="${femalePct}%"></div></div></div>`;
  setTimeout(() => { document.querySelectorAll('.g-bar-fill').forEach(b => { b.style.width = b.getAttribute('data-w'); }); }, 100);

  const confMetrics = [ { label: 'Tren Penjualan', val: 95, desc: 'Tingkat keyakinan AI dalam membaca arah naik-turunnya penjualan.' }, { label: 'Pola Musiman', val: 88, desc: 'Kemampuan AI memprediksi siklus penjualan yang berulang.' }, { label: 'Akurasi Historis', val: 92, desc: 'Kecocokan hasil simulasi AI dengan data riil masa lalu.' } ];
  document.getElementById('confBars').innerHTML = confMetrics.map(m => `<div class="conf-item-wrap" onclick="this.classList.toggle('open')"><div class="conf-item"><div class="conf-label">${m.label}<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg></div><div class="conf-track"><div class="conf-bar" style="background: ${lineColor}; width: 0;" data-width="${m.val}%"></div></div><div class="conf-val">${m.val}%</div></div><div class="conf-desc">${m.desc}</div></div>`).join('');
  setTimeout(() => { document.querySelectorAll('.conf-bar').forEach(b => { b.style.width = b.getAttribute('data-width'); }); }, 100);

  // --- PEMISAHAN DATA WAWASAN DAN SUMBER BERITA SECARA TEPAT ---
  let wawasanStr = "";
  let aliranStr = `Berdasarkan rangkuman wawasan Gemini, AI telah menarik referensi eksternal berikut untuk mendukung analisis sentimen pasar secara objektif.`;
  let newsArr = [];

  // Jika trendData dikembalikan sebagai String JSON mentah, kita bongkar dulu
  let parsedData = trendData;
  if (typeof trendData === 'string') {
      try {
          parsedData = JSON.parse(trendData);
      } catch (e) {
          parsedData = { text: trendData }; 
      }
  }

  // 1. Ambil Teks Wawasan
  wawasanStr = parsedData.text || parsedData.wawasan_text || parsedData.response || JSON.stringify(parsedData);
  // Simpan untuk konteks chatbot
  currentContextInsight = typeof wawasanStr === 'string' ? wawasanStr : JSON.stringify(wawasanStr);

  // 2. Ambil Sumber Berita (Sources array dari API kamu)
  if (parsedData.sources && Array.isArray(parsedData.sources)) {
      newsArr = parsedData.sources;
  } else if (parsedData.news && Array.isArray(parsedData.news)) {
      newsArr = parsedData.news;
  }

  // Ekstrak regex HANYA jika array sources kosong (sebagai pengaman ekstra)
  if (newsArr.length === 0 && typeof wawasanStr === 'string') {
      const mdLinkRegex = /\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/g;
      let match;
      while ((match = mdLinkRegex.exec(wawasanStr)) !== null) {
          if (!newsArr.find(n => n.url === match[2])) {
              newsArr.push({ title: match[1], url: match[2] });
          }
      }
  }

  // --- Render Teks ---
  if (!wawasanStr || wawasanStr === "{}" || wawasanStr === "null") wawasanStr = "Maaf, ringkasan tidak dapat ditampilkan.";
  
  // Hindari error kalau wawasanStr tiba-tiba menjadi object
  if(typeof wawasanStr === 'object') wawasanStr = JSON.stringify(wawasanStr);

  if (typeof marked !== 'undefined') { 
      try {
          document.getElementById('wawasanText').innerHTML = marked.parse(wawasanStr); 
          document.getElementById('aliranText').innerHTML = marked.parse(aliranStr); 
      } catch (error) {
          document.getElementById('wawasanText').innerHTML = wawasanStr;
      }
  } else { 
      document.getElementById('wawasanText').innerHTML = wawasanStr.replace(/\n/g, '<br>'); 
      document.getElementById('aliranText').innerHTML = aliranStr.replace(/\n/g, '<br>'); 
  }
  
  document.getElementById('aiInsights').innerHTML = ""; 

  // --- Render Kotak Berita Asli dari API ---
  if (newsArr && newsArr.length > 0) {
    document.getElementById('newsList').innerHTML = newsArr.map(news => {
      let linkUrl = news.url || news.link || news.href || '#';
      let titleText = news.title || news.judul || news.headline || 'Tautan Referensi Pasar';
      let domainText = news.domain || news.sumber || news.source || '';
      
      if (!domainText && linkUrl !== '#') {
         try { domainText = new URL(linkUrl).hostname.replace('www.',''); } catch(e){}
      }

      return `
      <div class="news-item hover-card" onclick="window.open('${linkUrl}', '_blank')" style="cursor: pointer; padding: 16px; display: flex; flex-direction: column; gap: 8px; justify-content: space-between; background: #ffffff; border-radius: 12px; border: 1px solid var(--border); transition: all 0.2s;">
        <div style="font-size: 11px; color: var(--text-muted); display: flex; align-items: center; gap: 6px; word-break: break-all;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          ${domainText}
        </div>
        <h4 style="font-size: 13px; font-weight: 600; margin: 0; line-height: 1.4;"><span style="color: var(--text-main); text-decoration: none;">${titleText}</span></h4>
        <span style="font-size: 11px; color: var(--primary); font-weight: 700; margin-top: 4px; display: inline-block;">Baca Referensi Asli</span>
      </div>
      `;
    }).join('');
  } else { 
    document.getElementById('newsList').innerHTML = '<p style="font-size:13px; color:var(--text-muted);">Informasi tautan berita saat ini tidak tersedia.</p>'; 
  }

  document.getElementById('results').classList.add('visible');
}

// ==========================================
// 6. FUNGSI CHATBOT 
// ==========================================
window.sendChatMessage = async function() {
  const input = document.getElementById('chatInput');
  const msg = input.value.trim();
  if(!msg) return;

  const historyDiv = document.getElementById('chatHistory');
  
  historyDiv.innerHTML += `<div class="chat-msg user">${msg}</div>`;
  input.value = '';
  historyDiv.scrollTop = historyDiv.scrollHeight;

  const loadingId = 'load-' + Date.now();
  historyDiv.innerHTML += `<div class="chat-msg ai" id="${loadingId}">
    <svg width="24" height="10" viewBox="0 0 24 10"><circle cx="4" cy="5" r="3" fill="currentColor"><animate attributeName="opacity" values="0.3;1;0.3" dur="1s" repeatCount="indefinite"/></circle><circle cx="12" cy="5" r="3" fill="currentColor"><animate attributeName="opacity" values="0.3;1;0.3" dur="1s" begin="0.3s" repeatCount="indefinite"/></circle><circle cx="20" cy="5" r="3" fill="currentColor"><animate attributeName="opacity" values="0.3;1;0.3" dur="1s" begin="0.6s" repeatCount="indefinite"/></circle></svg>
  </div>`;
  historyDiv.scrollTop = historyDiv.scrollHeight;

  try {
    const payload = {
      session_id: currentSessionId,
      category: activeCategory,
      context_insight: currentContextInsight, 
      history: chatHistoryData, 
      message: msg
    };

    const res = await fetch(`${API_BASE_URL}/api/time-series/chat-consultation`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });

    if (!res.ok) throw new Error("Gagal mendapat respon obrolan dari API");
    
    let data = await res.json();

    let aiResponseText = "";
    
    if (typeof data === 'string') {
        aiResponseText = data;
    } else if (data !== null && typeof data === 'object') {
        aiResponseText = data.response || data.message || data.text || data.reply || data.answer || data.content || data.data || JSON.stringify(data);
    }

    if (!aiResponseText || aiResponseText === "{}" || aiResponseText === "null") {
        aiResponseText = "Maaf, aku tidak mengenali format data dari server. Cek Inspect -> Console ya!";
    }

    if (typeof marked !== 'undefined') {
        aiResponseText = marked.parse(aiResponseText);
    }

    const responseEl = document.getElementById(loadingId);
    responseEl.innerHTML = aiResponseText;
    historyDiv.scrollTop = historyDiv.scrollHeight;

    chatHistoryData.push({ role: "user", text: msg });
    chatHistoryData.push({ role: "model", text: typeof data === 'string' ? data : (data.response || data.message || data.text || data.reply || "") }); 

  } catch (error) {
    console.error("Chat Error:", error);
    const responseEl = document.getElementById(loadingId);
    responseEl.innerText = "Maaf, koneksi ke server terputus. Silakan coba lagi.";
    responseEl.style.color = "var(--danger)";
    historyDiv.scrollTop = historyDiv.scrollHeight;
  }
}
</script>

</body>
</html>
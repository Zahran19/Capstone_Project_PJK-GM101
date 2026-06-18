<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SmartSeller AI | Empowering Your Sales with AI</title>

<link rel="icon" href="img/Logo_SmartSeller_AI.png" type="image/png">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
  /* Reset & Base */
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  
  :root {
    --bg-body: #f8fafc;
    --bg-surface: #ffffff;
    --border: #e2e8f0;
    --border-hover: #cbd5e1;
    
    --text-main: #0f172a;
    --text-muted: #64748b;
    --text-light: #94a3b8;
    
    --primary: #1e3a8a;
    --primary-hover: #1e40af;
    --accent: #00bcd4;
    --accent-light: #cffafe;
    
    --success: #10b981;
    --success-bg: #d1fae5;
    --danger: #ef4444;
    --danger-bg: #fee2e2;
    --warning: #f59e0b;
    --warning-bg: #fef3c7;
    --info: #3b82f6;
    --info-bg: #dbeafe;
  }

  body { 
    font-family: 'Plus Jakarta Sans', sans-serif; 
    background: linear-gradient(135deg, var(--bg-body) 0%, #e0e7ff 50%, var(--accent-light) 100%);
    background-attachment: fixed;
    color: var(--text-main); 
    min-height: 100vh;
    -webkit-font-smoothing: antialiased;
    position: relative;
    overflow-x: hidden;
    display: flex;
    flex-direction: column;
  }

  body.lock-scroll { overflow-y: hidden; }

  /* --- DEKORASI BACKGROUND (ORBS) --- */
  .bg-shape { position: fixed; border-radius: 50%; filter: blur(100px); z-index: -1; pointer-events: none; opacity: 0.6; }
  .shape-1 { top: -100px; left: -100px; width: 500px; height: 500px; background: #e0e7ff; }
  .shape-2 { top: 40%; right: -150px; width: 600px; height: 600px; background: #cffafe; opacity: 0.4; }

  h1, h2, h3, h4, h5, h6 { color: var(--text-main); font-weight: 700; }
  p, span, div { line-height: 1.5; }

  /* Navbar */
  .navbar {
    background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(226, 232, 240, 0.8); padding: 16px 32px; display: flex; justify-content: space-between;
    align-items: center; position: sticky; top: 0; z-index: 100;
  }

  .logo-wrap { display: flex; align-items: center; gap: 10px; }
  .logo-img { height: 40px; width: auto; display: block; object-fit: contain; }
  .logo-text { font-size: 20px; font-weight: 800; letter-spacing: -0.5px; color: var(--primary); line-height: 1; display: flex; align-items: center; }
  .logo-text span { color: var(--accent); margin-left: 4px; } 

  /* Main Layout */
  .main-container { flex: 1 0 auto; max-width: 1440px; margin: 0 auto; padding: 24px 32px; width: 100%; }
  .page-header { margin-bottom: 24px; display: flex; flex-direction: column; align-items: flex-start; gap: 8px; }
  .page-title { 
    font-size: 28px; letter-spacing: -0.5px; background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; display: inline-block;
  }
  
  .badge-ai {
    background: var(--accent-light); color: var(--primary-hover); padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.5px; display: flex; align-items: center; gap: 4px; border: 1px solid rgba(0, 188, 212, 0.2);
  }
  .page-subtitle { font-size: 14px; color: var(--text-muted); }

  /* Control Panel */
  .control-panel {
    position: relative; z-index: 50; background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.8); border-radius: 16px; padding: 20px 24px;
    margin-bottom: 24px; display: flex; flex-wrap: wrap; gap: 32px; align-items: flex-end;
    box-shadow: 0 4px 20px -2px rgba(0,0,0,0.03), 0 0 3px rgba(0,0,0,0.02);
  }
  .control-group { display: flex; flex-direction: column; gap: 10px; }
  .date-control-group { min-width: 345px; }
  
  .control-label { font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; display: flex; justify-content: space-between; align-items: center; min-height: 36px; }

  .cat-selector { display: flex; gap: 8px; }
  .cat-btn {
    background: transparent; border: 1px solid transparent; border-radius: 8px; padding: 10px 16px; font-size: 13px; font-weight: 600; color: var(--text-muted);
    font-family: inherit; cursor: pointer; display: flex; align-items: center; gap: 8px; position: relative; z-index: 1; transition: all 0.2s ease; transform: translateZ(0); backface-visibility: hidden; -webkit-font-smoothing: subpixel-antialiased;
  }
  .cat-btn svg { transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), color 0.2s ease; }
  .cat-btn::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: var(--bg-surface); border: 1px solid var(--border); border-radius: 8px; z-index: -1; transition: all 0.2s ease; }
  
  .cat-btn:hover { color: var(--primary); transform: translateY(-1px); }
  .cat-btn:hover svg { transform: scale(1.15); color: var(--accent); }
  .cat-btn:hover::before { border-color: var(--accent); box-shadow: 0 4px 10px rgba(0, 188, 212, 0.1); }
  .cat-btn.active { color: var(--primary); transform: translateY(0); }
  .cat-btn.active::before { background: var(--accent-light); border-color: var(--accent); box-shadow: 0 2px 8px rgba(0, 188, 212, 0.15); }
  .cat-btn.active svg { color: var(--primary); transform: scale(1); }
  .cat-btn:active { transform: translateY(0); }
  .cat-btn:active::before { transform: scale(0.95); background-color: #f1f5f9; box-shadow: inset 0 2px 4px rgba(0,0,0,0.06); }
  .cat-btn.active:active::before { transform: scale(0.95); background-color: #bcecf2; box-shadow: inset 0 3px 6px rgba(0, 188, 212, 0.25); }

  .v-divider { width: 1px; height: 42px; background: var(--border); margin-bottom: 4px; }

  /* Custom Select Interaktif */
  .custom-select-wrapper { position: relative; display: inline-block; min-width: 200px; font-family: inherit; }
  .custom-select-trigger { background: var(--bg-surface); border: 1px solid var(--border); border-radius: 8px; padding: 10px 36px 10px 14px; display: flex; align-items: center; justify-content: space-between; transition: border-color 0.2s ease, box-shadow 0.2s ease; cursor: text; }
  .custom-select-trigger:hover { border-color: var(--border-hover); }
  .custom-select-wrapper.is-open .custom-select-trigger { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-light); }
  
  .custom-select-input { border: none; background: transparent; outline: none; font-family: inherit; font-size: 13px; font-weight: 500; color: var(--text-main); width: 100%; padding: 0; margin: 0; }
  .custom-select-input::placeholder { color: var(--text-muted); font-weight: 500; }

  .custom-select-icon { position: absolute; right: 12px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); pointer-events: none; transition: color 0.25s ease; }
  .custom-select-icon svg { width: 16px; height: 16px; transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1); transform-origin: 50% 50%; }
  .custom-select-wrapper.is-open .custom-select-icon { color: var(--primary); }
  .custom-select-wrapper.is-open .custom-select-icon svg { transform: rotate(-180deg) scale(1.001); }
  
  .custom-options-container { position: absolute; top: calc(100% + 8px); left: 0; right: 0; background: #ffffff; border: 1px solid var(--border); border-radius: 12px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); padding: 8px; opacity: 0; visibility: hidden; transform: translateY(-10px); transition: all 0.3s ease; z-index: 100; max-height: 135px; overflow-y: auto; }
  .custom-options-container::-webkit-scrollbar { width: 6px; }
  .custom-options-container::-webkit-scrollbar-thumb { background: var(--border-hover); border-radius: 4px; }
  .custom-select-wrapper.is-open .custom-options-container { opacity: 1; visibility: visible; transform: translateY(0); }
  .custom-option { padding: 10px 14px; font-size: 13px; font-weight: 500; color: var(--text-main); cursor: pointer; border-radius: 8px; transition: background 0.2s ease, color 0.2s ease; }
  .custom-option:hover, .custom-option.selected { background: #f1f5f9; color: var(--primary); }
  
  .panels-wrapper { display: grid; }
  .time-panel { grid-area: 1 / 1; display: flex; opacity: 0; visibility: hidden; pointer-events: none; transform: translateY(10px) scale(0.98); transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
  .time-panel.active { opacity: 1; visibility: visible; pointer-events: auto; transform: translateY(0) scale(1); }

  /* Tombol Aksi */
  .action-group { margin-left: auto; display: flex; gap: 12px; align-items: center; }

  .btn-primary { background: transparent; color: #fff; border: none; padding: 12px 24px; font-family: inherit; font-size: 14px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; position: relative; z-index: 1; transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
  .btn-primary::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%); border-radius: 8px; z-index: -1; transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
  .btn-primary:hover { transform: translateY(-2px); }
  .btn-primary:hover::before { box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4), 0 4px 6px -4px rgba(30, 58, 138, 0.2); }
  .btn-primary:active { transform: translateY(0); }
  .btn-primary:active::before { transform: scale(0.96); box-shadow: 0 4px 6px -2px rgba(30, 58, 138, 0.3); }

  .btn-secondary { background: #ffffff; color: var(--danger); border: 1px solid var(--danger); padding: 11px 20px; border-radius: 8px; font-family: inherit; font-size: 14px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s ease; }
  .btn-secondary:hover { background: var(--danger-bg); transform: translateY(-2px); box-shadow: 0 4px 6px -2px rgba(239, 68, 68, 0.2); }
  .btn-secondary:active { transform: translateY(0); }

  /* Empty State & Loading State */
  .empty-state { display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; min-height: 360px; padding: 45px 24px; background: rgba(255, 255, 255, 0.5); backdrop-filter: blur(10px); border: 2px dashed rgba(203, 213, 225, 0.8); border-radius: 16px; margin-bottom: 0; }
  .empty-icon { width: 64px; height: 64px; background: var(--accent-light); color: var(--primary); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; }
  .empty-icon svg { width: 32px; height: 32px; }
  .empty-state h2 { font-size: 20px; margin-bottom: 8px; }
  .empty-state p { font-size: 14px; color: var(--text-muted); max-width: 450px; }

  .loading-overlay { display: none; min-height: 360px; padding: 45px 24px; background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(8px); border: 1px solid var(--border); border-radius: 16px; margin-bottom: 0; }
  .loading-overlay.visible { display: flex; flex-direction: column; justify-content: center; animation: fadeIn 0.3s ease; }
  .loading-overlay.hiding { animation: fadeOutOverlay 0.4s ease forwards; }
  .loading-steps { max-width: 420px; margin: 0 auto; text-align: left; display: flex; flex-direction: column; gap: 14px; }
  .loading-step { font-size: 14px; color: var(--text-muted); display: flex; align-items: center; gap: 12px; transition: color 0.4s ease;}
  .circular-loader { animation: rotate-loader 2s linear infinite; transform-origin: center; }
  .circular-loader circle { stroke-dasharray: 0, 63; stroke-dashoffset: 0; animation: dash-loader 1.5s ease-in-out infinite; }

  @keyframes rotate-loader { 100% { transform: rotate(360deg); } }
  @keyframes dash-loader { 0% { stroke-dasharray: 0, 63; stroke-dashoffset: 0; } 50% { stroke-dasharray: 63, 63; stroke-dashoffset: 0; } 100% { stroke-dasharray: 63, 63; stroke-dashoffset: -63; } }

  .loading-step.active { color: var(--text-main); font-weight: 600; }
  .loading-step.active .step-icon { color: var(--accent); } 
  .loading-step.done { color: var(--success); font-weight: 600;}
  .step-icon { width: 20px; height: 20px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
  .step-icon svg { width: 100%; height: 100%; stroke: currentColor; }

  /* Results Section */
  .results { display: none; }
  .results.visible { display: block; margin-top: 24px; animation: fadeSlideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
  
  @keyframes fadeIn { from{opacity:0;} to{opacity:1;} }
  @keyframes fadeOutOverlay { from{opacity:1; transform:scale(1);} to{opacity:0; transform:scale(0.98);} }
  @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

  .hover-card { transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
  .hover-card:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05); }

  .metrics-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-bottom: 24px; }
  .metric-card { background: #ffffff; border: none; border-radius: 12px; padding: 24px 20px; border-left: 6px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.03); display: flex; flex-direction: column; gap: 12px; }
  .metric-card.m-1 { border-left-color: var(--primary); }
  .metric-card.m-2 { border-left-color: var(--accent); }
  .metric-card.m-3 { border-left-color: var(--warning); }
  .metric-card.m-4 { border-left-color: var(--success); }
  .metric-title { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
  .metric-value { font-size: 32px; font-weight: 800; color: var(--text-main); letter-spacing: -1px; line-height: 1; }
  .metric-trend { font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; padding: 6px 10px; border-radius: 6px; width: fit-content; }
  .metric-trend svg { width: 14px; height: 14px; }
  .metric-trend.up { background: var(--success-bg); color: var(--success); }
  .metric-trend.down { background: var(--danger-bg); color: var(--danger); }
  .metric-trend.info { background: #f1f5f9; color: var(--text-muted); }

  /* Chart Panels */
  .panel-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-bottom: 24px; }
  .chart-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 1); border-radius: 16px; padding: 24px; }
  .chart-header { margin-bottom: 20px; }
  .chart-title { font-size: 16px; font-weight: 700; color: var(--text-main); }
  .chart-subtitle { font-size: 13px; color: var(--text-muted); margin-top: 4px; }
  .chart-canvas-wrap { position: relative; width: 100%; height: 300px; }

  /* Tabel Hasil Prediksi */
  .forecast-table { width: 100%; border-collapse: collapse; margin-top: 0; text-align: left; white-space: nowrap; }
  .forecast-table th, .forecast-table td { padding: 14px 16px; border-bottom: 1px solid var(--border); font-size: 13px; }
  .forecast-table th { color: var(--text-muted); font-weight: 600; text-transform: uppercase; font-size: 11px; position: sticky; top: 0; background: #ffffff; z-index: 2; box-shadow: 0 1px 0 var(--border); }
  .forecast-table th:first-child, .forecast-table td:first-child { text-align: center; width: 60px; }
  .forecast-table th:last-child, .forecast-table td:last-child { text-align: right; }
  .forecast-val { font-weight: 700; color: var(--text-main); }

  /* Donut & Legends */
  .donut-container { display: flex; align-items: center; gap: 24px; }
  .donut-wrap { width: 140px; height: 140px; flex-shrink: 0; position: relative; }
  .legend-list { flex: 1; display: flex; flex-direction: column; gap: 8px; }
  .legend-item { display: flex; justify-content: space-between; align-items: center; font-size: 13px; }
  .legend-label { display: flex; align-items: center; gap: 8px; color: var(--text-muted); font-weight: 500; }
  .legend-dot { width: 8px; height: 8px; border-radius: 2px; }
  .legend-val { font-weight: 700; color: var(--text-main); }

  /* Gender Progress Bars */
  .gender-wrap { display: flex; flex-direction: column; gap: 12px; margin-top: 16px; }
  .g-bar-item { display: flex; flex-direction: column; gap: 6px; }
  .g-bar-label { display: flex; justify-content: space-between; font-size: 12px; font-weight: 600; color: var(--text-muted); }
  .g-bar-track { height: 8px; background: #f1f5f9; border-radius: 4px; overflow: hidden; }
  .g-bar-fill { height: 100%; border-radius: 4px; transition: width 1s cubic-bezier(0.16, 1, 0.3, 1); width: 0; }
  .g-male { background: var(--info); }
  .g-female { background: #ec4899; }

  /* EVALUATION METRICS (MAE, RMSE, MAPE) STYLE BARU */
  .eval-list { display: flex; flex-direction: column; gap: 12px; margin-top: 16px; }
  .eval-item { background: #f8fafc; border: 1px solid var(--border); border-radius: 12px; padding: 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
  .eval-left { display: flex; align-items: center; gap: 12px; }
  .eval-icon { width: 36px; height: 36px; border-radius: 8px; background: var(--accent-light); color: var(--primary); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
  .eval-icon.green { background: var(--success-bg); color: var(--success); }
  .eval-text h4 { font-size: 14px; color: var(--text-main); margin-bottom: 2px; }
  .eval-text p { font-size: 11px; color: var(--text-muted); text-transform: lowercase; }
  .eval-right { text-align: right; }
  .eval-val { font-size: 16px; font-weight: 800; color: var(--text-main); }
  .eval-subval { font-size: 11px; font-weight: 600; color: var(--accent); margin-top: 4px; display: block;}

  /* AI Report 2 Kolom Grid */
  .ai-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px; align-items: stretch; }
  .ai-report { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 1); border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; }
  .ai-header { background: rgba(248, 250, 252, 0.8); border-bottom: 1px solid var(--border); padding: 16px 24px; display: flex; align-items: center; gap: 12px; }
  .ai-header svg { color: var(--primary); }
  .ai-header h3 { font-size: 15px; font-weight: 700; }
  .ai-body { padding: 24px; flex: 1; }

  /* STYLING KHUSUS UNTUK HASIL MARKDOWN AI & CHATBOT */
  .ai-text { font-size: 14px; color: var(--text-main); line-height: 1.6; margin-bottom: 24px; }
  .ai-text p { margin-bottom: 12px; }
  .chat-msg.ai p { margin-bottom: 8px; }
  .chat-msg.ai p:last-child { margin-bottom: 0; }
  .ai-text h1, .ai-text h2, .ai-text h3, .ai-text h4, .ai-text h5,
  .chat-msg.ai h1, .chat-msg.ai h2, .chat-msg.ai h3, .chat-msg.ai h4, .chat-msg.ai h5 { color: var(--primary); margin-top: 16px; margin-bottom: 8px; font-weight: 700; line-height: 1.4; }
  .ai-text h3, .chat-msg.ai h3 { font-size: 15px; }
  .ai-text h4, .chat-msg.ai h4 { font-size: 14px; }
  .ai-text ul, .ai-text ol, .chat-msg.ai ul, .chat-msg.ai ol { margin-left: 20px; margin-bottom: 12px; display: flex; flex-direction: column; gap: 6px; list-style-position: outside; }
  .ai-text li, .chat-msg.ai li { font-size: inherit; line-height: 1.6; color: inherit; padding-left: 4px; display: list-item; }
  .ai-text strong, .chat-msg.ai strong { color: var(--primary); font-weight: 700; }

  /* Insights */
  .ai-insights { display: flex; flex-direction: column; gap: 16px; margin-bottom: 24px; }
  .insight-box { border: 1px solid var(--border); border-radius: 12px; padding: 16px; display: flex; gap: 12px; cursor: default; }
  .insight-box.good { border-left: 3px solid var(--success); background: #fcfdfd; }
  .insight-box.warn { border-left: 3px solid var(--warning); background: #fffdfa; }
  .insight-box.info { border-left: 3px solid var(--info); background: #fbfdff; }
  .insight-box.alert { border-left: 3px solid var(--danger); background: #fffbfb; }
  .insight-content h4 { font-size: 13px; margin-bottom: 4px; }
  .insight-content p { font-size: 13px; color: var(--text-muted); }

  .news-title { font-size: 14px; font-weight: 700; color: var(--text-main); margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid var(--border); }
  .news-list { display: flex; flex-direction: column; gap: 16px; margin-bottom: 24px; }
  
  /* Chat Section */
  .chat-wrapper { margin-bottom: 24px; }
  .chat-history { max-height: 400px; overflow-y: auto; display: flex; flex-direction: column; gap: 12px; padding-bottom: 16px; scroll-behavior: smooth; }
  .chat-msg { padding: 14px 18px; border-radius: 12px; font-size: 13px; max-width: 85%; line-height: 1.5; }
  .chat-msg.user { background: var(--primary); color: #fff; align-self: flex-end; border-bottom-right-radius: 4px; }
  .chat-msg.ai { background: #f1f5f9; color: var(--text-main); align-self: flex-start; border-bottom-left-radius: 4px; border: 1px solid var(--border); }
  .chat-input-area { display: flex; gap: 10px; border-top: 1px solid var(--border); padding-top: 16px; }
  .chat-input-area input { flex: 1; padding: 12px 16px; border: 1px solid var(--border); border-radius: 8px; font-family: inherit; font-size: 13px; outline: none; transition: border-color 0.2s; }
  .chat-input-area input:focus { border-color: var(--accent); }
  .chat-btn { background: var(--accent); color: #fff; border: none; padding: 0 20px; border-radius: 8px; cursor: pointer; font-weight: 600; transition: background 0.2s; }
  .chat-btn:hover { background: #00a0b5; }

  .report-footer { border-top: 1px solid var(--border); padding-top: 16px; font-size: 12px; color: var(--text-light); display: flex; justify-content: space-between;}

  .site-footer { border-top: 1px solid var(--border); background: rgba(255, 255, 255, 0.5); backdrop-filter: blur(10px); padding: 20px 32px; margin-top: auto; color: var(--text-muted); font-size: 14px; width: 100%; flex-shrink: 0; }
  .footer-content { max-width: 1440px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }

  /* STYLING KHUSUS SWEETALERT2 */
  div.swal2-popup { border-radius: 16px !important; font-family: 'Plus Jakarta Sans', sans-serif !important; }
  h2.swal2-title { color: var(--text-main) !important; font-weight: 700 !important; }
  div.swal2-html-container { color: var(--text-muted) !important; font-size: 14px !important; }
  button.swal2-confirm, button.swal2-cancel { border-radius: 8px !important; font-weight: 600 !important; font-family: 'Plus Jakarta Sans', sans-serif !important; }

  /* STYLING UNTUK STATE MEMPROSES DATA */
  .btn-disabled-state { opacity: 0.5 !important; cursor: not-allowed !important; filter: grayscale(100%) !important; box-shadow: none !important; transform: none !important; }
  .btn-disabled-state * { pointer-events: none !important; }

  /* ==========================================
     RESPONSIVE DESIGN (TABLET & MOBILE)
     ========================================== */
  @media (max-width: 1024px) { 
    .panel-grid, .ai-grid { grid-template-columns: 1fr; } 
    .metrics-grid { grid-template-columns: repeat(2, 1fr); } 
    .v-divider { display: none; }
    .control-panel { gap: 16px; }
  }

  @media (max-width: 768px) {
    .navbar { padding: 12px 16px; }
    .main-container { padding: 16px; }
    .page-title { font-size: 24px; }
    .control-panel { flex-direction: column; align-items: stretch; padding: 16px; }
    .cat-selector { flex-wrap: wrap; }
    .cat-btn { flex: 1 1 calc(50% - 8px); justify-content: center; text-align: center; }
    .date-control-group { min-width: 100%; }
    .custom-select-wrapper { width: 100%; display: block; }
    .action-group { width: 100%; margin-left: 0; display: flex; flex-wrap: wrap; gap: 12px; }
    .action-group button { flex: 1; justify-content: center; }
    
    .donut-container { flex-direction: column; align-items: flex-start; }
    .eval-item { flex-direction: column; align-items: flex-start; gap: 12px; }
    .eval-right { text-align: left; }
    
    .chart-card { padding: 16px; }
    .ai-header { padding: 12px 16px; }
    .ai-body { padding: 16px; }
    
    .chat-msg { max-width: 95%; }
    .footer-content { flex-direction: column; align-items: center; text-align: center; }
  }

  @media (max-width: 480px) {
    .metrics-grid { grid-template-columns: 1fr; }
    .cat-btn { flex: 1 1 100%; }
    .action-group { flex-direction: column; }
    .action-group button { width: 100%; }
    
    .chat-input-area { flex-direction: column; }
    .chat-btn { padding: 12px; width: 100%; }
  }
</style>
</head>

<body>

<div class="bg-shape shape-1"></div>
<div class="bg-shape shape-2"></div>

<nav class="navbar">
  <div class="logo-wrap">
    <img src="img/Logo_SmartSeller_AI.png" alt="Logo SmartSeller AI" class="logo-img" onerror="this.style.display='none'">
    <div class="logo-text">SmartSeller <span>AI</span></div>
  </div>
</nav>
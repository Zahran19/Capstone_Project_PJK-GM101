<?php
// ==========================================
// 1. DATA PHP: Konfigurasi Kategori
// Deskripsi: Array ini menyimpan data kategori produk yang akan ditampilkan di tombol antarmuka.
// ==========================================
$categories = [
    'beauty' => [
        'id'    => 'beauty',
        'icon'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.42 4.58a5.4 5.4 0 0 0-7.65 0l-.77.78-.77-.78a5.4 5.4 0 0 0-7.65 0C1.46 6.7 1.33 10.28 4 13l8 8 8-8c2.67-2.72 2.54-6.3.42-8.42z"/></svg>',
        'label' => 'Kosmetik & Kecantikan'
    ],
    'clothing' => [
        'id'    => 'clothing',
        'icon'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg>',
        'label' => 'Pakaian & Fashion'
    ],
    'electronics' => [
        'id'    => 'electronics',
        'icon'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
        'label' => 'Gadget & Elektronik'
    ]
];

// ==========================================
// 2. DATA PHP: Pengaturan Tanggal Dinamis
// ==========================================
$defaultStartDate = date('Y-m-d'); 
$defaultEndDate = date('Y-m-d', strtotime('+30 days')); 
?>
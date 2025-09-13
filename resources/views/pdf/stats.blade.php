<html>
<head>
  <meta charset="utf-8">
  <style>
    body{ font-family: DejaVu Sans, sans-serif; font-size:12px; }
    h3{ margin:0 0 8px 0; }
    .section{ margin-bottom: 18px; }
    .summary{ margin:8px 0; }
    .summary b{ margin-right: 10px; }
    .img{ width: 100%; border:1px solid #ddd; margin-top:6px; }
  </style>
</head>
<body>
  <h3>Statistik & SLA — Tahun {{ $meta['year'] }}</h3>
  <div>Filter:
    Kategori: <b>{{ $meta['filter_category'] ?: 'Semua' }}</b> ·
    Prioritas: <b>{{ $meta['filter_priority'] ?: 'Semua' }}</b>
  </div>
  <div class="summary">
    <b>Total:</b> {{ $meta['summary']['total'] }}
    <b>Tepat Waktu:</b> {{ $meta['summary']['on_time'] }}
    <b>Terlambat:</b> {{ $meta['summary']['late'] }}
    <b>Breach:</b> {{ $meta['summary']['breach_pct'] }}%
  </div>

  <div class="section">
    <b>Total Tiket per Bulan</b>
    <img class="img" src="{{ $imgTotals }}">
  </div>

  <div class="section">
    <b>On-Time vs Late (per Bulan)</b>
    <img class="img" src="{{ $imgSLA }}">
  </div>

  <div class="section">
    <b>Distribusi Prioritas (YTD)</b>
    <img class="img" src="{{ $imgPriority }}">
  </div>

  <div class="section">
    <b>Rata-rata Waktu Penyelesaian (hari)</b>
    <img class="img" src="{{ $imgAvg }}">
  </div>
</body>
</html>

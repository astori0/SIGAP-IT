<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between gap-4">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Statistik & SLA ({{ $roleTitle }}) — {{ $data['year'] }}
      </h2>

      {{-- FILTERS --}}
      <form method="GET" class="hidden md:flex items-center gap-2">
        <select name="year" class="border rounded p-1">
          @for($y = now()->year; $y >= now()->year-5; $y--)
            <option value="{{ $y }}" @selected($year==$y)>{{ $y }}</option>
          @endfor
        </select>

        <select name="category_id" class="border rounded p-1">
          <option value="">Semua Kategori</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected($categoryId==$c->id)>{{ $c->name }}</option>
          @endforeach
        </select>

        <select name="priority" class="border rounded p-1">
          <option value="">Semua Prioritas</option>
          <option value="medium" @selected($priority==='medium')>Medium</option>
          <option value="high" @selected($priority==='high')>High</option>
        </select>

        <button class="bg-white border px-3 py-1 rounded">Terapkan</button>
      </form>

      {{-- EXPORT PDF --}}
      <form id="exportForm" method="POST"
        action="{{ request()->routeIs('admin.*') ? route('admin.stats.export') : route('head.stats.export') }}">
        @csrf
        <input type="hidden" name="imgTotals">
        <input type="hidden" name="imgSLA">
        <input type="hidden" name="imgPriority">
        <input type="hidden" name="imgAvg">

        <input type="hidden" name="year" value="{{ $data['year'] }}">
        <input type="hidden" name="filter_category" value="{{ optional($categories->firstWhere('id',$categoryId))->name }}">
        <input type="hidden" name="filter_priority" value="{{ $priority }}">
        <input type="hidden" name="summary_total" value="{{ $data['summary']['total'] }}">
        <input type="hidden" name="summary_on_time" value="{{ $data['summary']['on_time'] }}">
        <input type="hidden" name="summary_late" value="{{ $data['summary']['late'] }}">
        <input type="hidden" name="summary_breach_pct" value="{{ $data['summary']['breach_pct'] }}">

        <button type="button" id="btnExport" class="bg-indigo-600 text-white px-3 py-1 rounded">
          Export PDF
        </button>
      </form>
    </div>
  </x-slot>

  <x-flash />

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
      {{-- Grafik-grafik sama seperti sebelumnya --}}
      <div class="bg-white shadow rounded p-6">
        <h3 class="font-semibold mb-3">Total Tiket per Bulan</h3>
        <canvas id="chartTotals" height="120"></canvas>
      </div>

      <div class="bg-white shadow rounded p-6">
        <h3 class="font-semibold mb-3">On-Time vs Late (per Bulan)</h3>
        <canvas id="chartSLA" height="140"></canvas>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white shadow rounded p-6 lg:col-span-1">
          <h3 class="font-semibold mb-3">Distribusi Prioritas (YTD)</h3>
          <canvas id="chartPriority" height="220"></canvas>
          <div class="text-sm text-gray-500 mt-3">
            Medium: {{ $data['priority']['medium'] ?? 0 }}, High: {{ $data['priority']['high'] ?? 0 }}
          </div>
        </div>
        <div class="bg-white shadow rounded p-6 lg:col-span-2">
          <h3 class="font-semibold mb-3">Rata-rata Waktu Penyelesaian (hari) — per Bulan Resolusi</h3>
          <canvas id="chartAvg" height="220"></canvas>
        </div>
      </div>
    </div>
  </div>

  {{-- Chart.js --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const labels = @json($data['labels']);
    const totals = @json($data['monthlyTotals']);
    const late   = @json($data['monthlyLate']);
    const ontime = @json($data['monthlyOnTime']);
    const prio   = @json(array_values($data['priority']));
    const avgRes = @json($data['avgResolutionDays']);

    // Line: totals
    const cTotals = new Chart(document.getElementById('chartTotals').getContext('2d'), {
      type: 'line',
      data: { labels, datasets: [{ label: 'Total', data: totals, tension: 0.3, fill: false }] },
      options: { responsive: true, plugins:{ legend:{ display:true } }, scales:{ y:{ beginAtZero:true, precision:0 } } }
    });

    // Bar: SLA (grouped)
    const cSLA = new Chart(document.getElementById('chartSLA').getContext('2d'), {
      type: 'bar',
      data: { labels, datasets: [
        { label: 'On-Time', data: ontime },
        { label: 'Late', data: late }
      ]},
      options: { responsive:true, scales:{ y:{ beginAtZero:true, precision:0 } } }
    });

    // Doughnut: priority
    const cPriority = new Chart(document.getElementById('chartPriority').getContext('2d'), {
      type: 'doughnut',
      data: { labels:['Medium','High'], datasets: [{ data: prio }] },
      options: { responsive:true }
    });

    // Line: avg resolution days
    const cAvg = new Chart(document.getElementById('chartAvg').getContext('2d'), {
      type: 'line',
      data: { labels, datasets: [{ label:'Avg Days', data: avgRes, tension:0.3 }] },
      options: { responsive:true, scales:{ y:{ beginAtZero:true } } }
    });

    // EXPORT PDF (ambil dataURL dari canvas, set ke form hidden, submit)
    document.getElementById('btnExport').addEventListener('click', function(){
      const f = document.getElementById('exportForm');
      f.imgTotals.value   = document.getElementById('chartTotals').toDataURL('image/png');
      f.imgSLA.value      = document.getElementById('chartSLA').toDataURL('image/png');
      f.imgPriority.value = document.getElementById('chartPriority').toDataURL('image/png');
      f.imgAvg.value      = document.getElementById('chartAvg').toDataURL('image/png');
      f.submit();
    });
  </script>
</x-app-layout>

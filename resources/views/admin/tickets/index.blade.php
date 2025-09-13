<x-app-layout>
  <x-slot name="header">
    @php
      // Ambil semua query aktif (term, status, priority, date_from, date_to, dll)
      $q  = request()->query();
      // Bentuk query string hanya kalau ada isinya
      $qs = $q ? ('?' . http_build_query($q)) : '';
    @endphp

    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Daftar Tiket (Admin)
      </h2>

      <div class="flex gap-2">
        {{-- Export Tickets mengikuti filter aktif --}}
        <a href="{{ route('admin.export','excel') . $qs }}"
           class="text-sm bg-white border px-3 py-1 rounded shadow">
          Export Tickets (Excel)
        </a>

        {{-- Export Users tidak perlu filter --}}
        <a href="{{ route('admin.export','excel-users') }}"
           class="text-sm bg-white border px-3 py-1 rounded shadow">
          Export Users (Excel)
        </a>

        {{-- Export Tickets (PDF) mengikuti filter aktif --}}
        <a href="{{ route('admin.export','pdf') . $qs }}"
           class="text-sm bg-white border px-3 py-1 rounded shadow">
          Export Tickets (PDF)
        </a>
      </div>
    </div>
  </x-slot>
  <x-flash />

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      {{-- FILTER --}}
      <form class="mb-4 grid grid-cols-1 md:grid-cols-6 gap-2" method="GET">
        <input class="border rounded p-2" name="term" value="{{ request('term') }}" placeholder="Cari kode / subjek...">

        <select class="border rounded p-2" name="status">
          <option value="">Semua Status</option>
          @foreach(['submitted','proposed','approved','rejected','in_progress','resolved','closed'] as $st)
            <option value="{{ $st }}" @selected(request('status')===$st)>{{ str_replace('_',' ',$st) }}</option>
          @endforeach
        </select>

        <select class="border rounded p-2" name="priority">
          <option value="">Semua Prioritas</option>
          @foreach(['medium','high'] as $pr)   {{-- <— hanya medium & high --}}
            <option value="{{ $pr }}" @selected(request('priority')===$pr)>{{ ucfirst($pr) }}</option>
          @endforeach
        </select>

        <input type="date" class="border rounded p-2" name="date_from" value="{{ request('date_from') }}">
        <input type="date" class="border rounded p-2" name="date_to" value="{{ request('date_to') }}">

        <div class="flex items-center gap-2">
          <button class="bg-blue-600 text-white px-3 py-2 rounded">Terapkan</button>
          <a href="{{ route('admin.tickets.index') }}" class="bg-gray-200 px-3 py-2 rounded">Reset</a>
        </div>
      </form>

      {{-- LIST TIKET --}}
      @forelse($tickets as $t)
        <div class="bg-white shadow rounded p-4 mb-3">
          <div class="flex items-start justify-between gap-4">
            <div>
              <div class="font-semibold">{{ $t->code }} — {{ $t->subject }}</div>
              <div class="text-sm text-gray-500">
                {{ $t->created_at->format('d/m/Y H:i') }} · {{ $t->priority }} · {{ str_replace('_',' ', $t->status->value) }}
              </div>

              {{-- SLA --}}
              <div class="text-xs text-gray-500 mt-1">
                Batas SLA: {{ optional($t->due_at)->format('d/m/Y H:i') ?? '-' }}
                @if($t->due_at && $t->due_at->isPast() && !in_array($t->status->value,['resolved','closed']))
                  <span class="ml-2 text-red-600 font-semibold">Terlambat</span>
                @endif
              </div>

              <div class="text-xs text-gray-500 mt-1">
                Pengadu: {{ $t->user->name ?? '-' }} · Kategori: {{ $t->category->name ?? '-' }}
                @if(method_exists($t, 'handler') && $t->handler)
                  · Handler: {{ $t->handler->name }}
                @endif
              </div>
              {{-- LAMPIRAN: thumbnail (gambar) + tombol Lihat (non-gambar) --}}
              @if($t->attachments->count())
  <div class="mt-5">
    <h4 class="font-semibold mb-2">Lampiran</h4>

    {{-- Grid preview untuk gambar --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
      @foreach($t->attachments as $a)
        @if($a->isImage())
          <a href="{{ route('attachments.view', $a) }}" target="_blank"
             class="block border rounded overflow-hidden bg-gray-50">
            <img src="{{ route('attachments.view', $a) }}"
                 alt="{{ $a->original_name }}" class="w-full h-48 object-cover">
            <div class="px-2 py-1 text-xs text-gray-600 truncate">{{ $a->original_name }}</div>
          </a>
        @endif
      @endforeach
    </div>

    {{-- Daftar file non-gambar --}}
    @php $nonImages = $t->attachments->reject->isImage(); @endphp
    @if($nonImages->count())
      <div class="mt-3">
        <div class="text-sm text-gray-700 font-semibold mb-1">Berkas Lainnya</div>
        <ul class="list-disc ml-5">
          @foreach($nonImages as $a)
            <li>
              <a class="text-blue-600 underline" href="{{ route('attachments.download', $a) }}">
                {{ $a->original_name }}
              </a>
              <span class="text-xs text-gray-500">
                ({{ $a->mime }}, {{ number_format($a->size/1024,1) }} KB)
              </span>
            </li>
          @endforeach
        </ul>
      </div>
    @endif
  </div>
@endif


            </div>

            {{-- TOMBOL AKSI (KANAN) + UBAH PRIORITAS --}}
            <div class="flex flex-col sm:flex-row sm:items-center gap-2">

              <form method="POST" action="{{ route('tickets.priority', $t) }}" class="flex items-center gap-1">
                @csrf
                <select name="priority" class="border rounded p-1 text-sm">
                  @foreach(['medium','high'] as $pr)  {{-- <— hanya medium & high --}}
                    <option value="{{ $pr }}" @selected($t->priority===$pr)>{{ ucfirst($pr) }}</option>
                  @endforeach
                </select>
                <button class="text-sm bg-white border px-2 py-1 rounded">Update</button>
              </form>

              {{-- Tombol alur status --}}
              @if($t->status->value === 'submitted')
                <form method="POST" action="{{ route('dispositions.propose', $t) }}">
                  @csrf
                  <button class="bg-indigo-600 text-white px-3 py-1 rounded">Ajukan Disposisi</button>
                </form>

              @elseif($t->status->value === 'approved')
                <form method="POST" action="{{ route('tickets.start', $t) }}">
                  @csrf
                  <button class="bg-blue-600 text-white px-3 py-1 rounded">Mulai Proses</button>
                </form>

              @elseif($t->status->value === 'in_progress')
                <form method="POST" action="{{ route('tickets.resolve', $t) }}">
                  @csrf
                  <button class="bg-green-600 text-white px-3 py-1 rounded">Tandai Selesai</button>
                </form>

              @elseif($t->status->value === 'resolved')
                <form method="POST" action="{{ route('tickets.close', $t) }}">
                  @csrf
                  <button class="bg-gray-800 text-white px-3 py-1 rounded">Tutup Tiket</button>
                </form>

              @else
                <span class="text-xs bg-gray-100 px-2 py-1 rounded">{{ strtoupper($t->status->value) }}</span>
              @endif
            </div>
          </div>
        </div>
      @empty
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">Belum ada tiket.</div>
      @endforelse

      {{-- Pagination bawa query filter --}}
      <div class="mt-4">
        {{ $tickets->appends(request()->query())->links() }}
      </div>

    </div>
  </div>
  {{-- Modal preview (opsional) --}}
  <div x-data="{open:false, src:''}" x-show="open" x-cloak
      class="fixed inset-0 bg-black/60 flex items-center justify-center z-50">
    <div class="bg-white rounded shadow max-w-4xl w-full p-4">
      <div class="flex justify-between items-center">
        <div class="font-semibold">Pratinjau Lampiran</div>
        <button @click="open=false" class="text-gray-600 text-xl leading-none">&times;</button>
      </div>
      <div class="mt-3">
        <img x-show="src && !src.endsWith('.pdf')" :src="src" class="max-h-[75vh] w-auto mx-auto">
        <iframe x-show="src && src.endsWith('.pdf')" :src="src" class="w-full h-[75vh]" frameborder="0"></iframe>
      </div>
    </div>
  </div>

</x-app-layout>

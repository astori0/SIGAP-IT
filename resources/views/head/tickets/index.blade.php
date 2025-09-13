<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Semua Tiket & Pengaduan</h2>
      <a href="{{ route('head.dispositions.index') }}" class="text-sm bg-white border px-3 py-1 rounded">Antrian Disposisi</a>
    </div>
  </x-slot>

  <x-flash />

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      {{-- Filters --}}
      <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-2 mb-4">
        <input class="border rounded p-2" name="term" value="{{ request('term') }}" placeholder="Cari kode / subjek / pengadu">
        <select class="border rounded p-2" name="status">
          <option value="">Semua Status</option>
          @foreach(['submitted','proposed','approved','rejected','in_progress','resolved','closed'] as $st)
            <option value="{{ $st }}" @selected(request('status')===$st)>{{ str_replace('_',' ', $st) }}</option>
          @endforeach
        </select>
        <select class="border rounded p-2" name="priority">
          <option value="">Semua Prioritas</option>
          @foreach(['medium','high'] as $pr)
            <option value="{{ $pr }}" @selected(request('priority')===$pr)>{{ ucfirst($pr) }}</option>
          @endforeach
        </select>
        <select class="border rounded p-2" name="category_id">
          <option value="">Semua Kategori</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->name }}</option>
          @endforeach
        </select>
        <input type="date" class="border rounded p-2" name="date_from" value="{{ request('date_from') }}">
        <input type="date" class="border rounded p-2" name="date_to" value="{{ request('date_to') }}">
        <div class="md:col-span-6">
          <button class="bg-white border px-3 py-1 rounded">Terapkan</button>
        </div>
      </form>

      {{-- List --}}
      @forelse($tickets as $t)
        <a href="{{ route('head.tickets.show',$t) }}" class="block bg-white shadow rounded p-4 mb-3">
          <div class="flex items-start justify-between gap-3">
            <div>
              <div class="font-semibold">{{ $t->code }} — {{ $t->subject }}</div>
              <div class="text-sm text-gray-600">
                {{ $t->created_at->format('d/m/Y H:i') }} ·
                Pengadu: {{ $t->user->name ?? '-' }} ·
                {{ ucfirst($t->priority) }} ·
                Status: {{ str_replace('_',' ', $t->status->value) }}
              </div>
              <div class="text-xs text-gray-500 mt-1">
                Kategori: {{ $t->category->name ?? '-' }}
                @if($t->handler)
                  · Handler: {{ $t->handler->name }}
                @endif
              </div>
              <div class="text-xs text-gray-500 mt-1">
                Batas SLA: {{ optional($t->due_at)->format('d/m/Y H:i') ?? '-' }}
                @if($t->due_at && $t->due_at->isPast() && !in_array($t->status->value,['resolved','closed']))
                  <span class="ml-2 text-red-600 font-semibold">Terlambat</span>
                @endif
              </div>
            </div>
            <span class="text-xs bg-gray-100 px-2 py-1 rounded self-start">{{ $t->category->name ?? '-' }}</span>
          </div>
        </a>
      @empty
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">Tidak ada tiket.</div>
      @endforelse

      <div class="mt-4">{{ $tickets->links() }}</div>
    </div>
  </div>
</x-app-layout>

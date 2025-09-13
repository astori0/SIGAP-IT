<x-guest-layout>
  <div class="max-w-2xl mx-auto py-8">
    <div class="flex items-center justify-between mb-4">
      <h3 class="text-xl font-semibold">Lacak Tiket</h3>
      @auth
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center text-sm px-3 py-1.5 border rounded hover:bg-gray-50">
          ← Kembali ke Dashboard
        </a>
      @endauth
    </div>
    <form method="GET" action="{{ route('public.track') }}" class="mb-4">
      <div class="flex gap-2">
        <input name="kode" value="{{ $code }}" class="border rounded p-2 flex-1" placeholder="Mis: KF2025081201">
        <button class="bg-blue-600 text-white px-4 rounded">Lacak</button>
      </div>
    </form>

    @if($code && !$ticket)
      <div class="bg-red-50 border-l-4 border-red-500 p-3">Tiket <b>{{ $code }}</b> tidak ditemukan.</div>
    @endif

    @if($ticket)
      <div class="bg-white shadow rounded p-4">
        <div class="flex items-center justify-between">
          <h5 class="text-lg font-semibold">{{ $ticket->subject }}</h5>
          <span class="text-xs bg-gray-100 px-2 py-1 rounded">{{ $ticket->code }}</span>
        </div>
        <div class="text-sm text-gray-600 mt-1">Status: <b>{{ str_replace('_',' ', $ticket->status->value) }}</b></div>
        <p class="mt-3">{{ $ticket->description }}</p>
        <ul class="text-sm text-gray-600 mt-3 space-y-1">
          <li>Tgl buat: {{ $ticket->created_at->format('d/m/Y H:i') }}</li>
          <li>Prioritas: {{ ucfirst($ticket->priority) }}</li>
          <li>Kategori: {{ $ticket->category->name ?? '-' }}</li>
        </ul>
      </div>
    @endif
  </div>
</x-guest-layout>

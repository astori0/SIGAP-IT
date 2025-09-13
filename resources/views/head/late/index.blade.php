<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tiket Terlambat (SLA)</h2>
  </x-slot>

  <x-flash />

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      @forelse($tickets as $t)
        <div class="bg-white shadow rounded p-4 mb-3">
          <div class="flex items-center justify-between">
            <div>
              <div class="font-semibold">{{ $t->code }} — {{ $t->subject }}</div>
              <div class="text-sm text-gray-600">
                Pengadu: {{ $t->user->name ?? '-' }} · Kategori: {{ $t->category->name ?? '-' }}
              </div>
              <div class="text-sm">
                Status: {{ str_replace('_',' ',$t->status->value) }} · Prioritas: {{ $t->priority }}
              </div>
              <div class="text-sm text-red-600">
                Batas SLA: {{ optional($t->due_at)->format('d/m/Y H:i') }} (Terlambat)
              </div>
            </div>
            <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded">SLA</span>
          </div>
        </div>
      @empty
        <div class="bg-green-50 border-l-4 border-green-500 p-4">Tidak ada tiket terlambat. 👍</div>
      @endforelse

      <div class="mt-4">{{ $tickets->links() }}</div>
    </div>
  </div>
</x-app-layout>

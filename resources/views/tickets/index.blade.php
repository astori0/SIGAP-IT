<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tiket Saya</h2>
      <a href="{{ route('tickets.create') }}" class="bg-blue-600 text-white px-4 py-1 rounded">Buat Tiket</a>
    </div>
  </x-slot>
  
  <x-flash />

  <div class="py-6">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
      @forelse($tickets as $t)
        <a href="{{ route('tickets.show',$t) }}" class="block bg-white shadow rounded p-4 mb-3">
          <div class="flex items-center justify-between">
            <div>
              <div class="font-semibold">{{ $t->code }} — {{ $t->subject }}</div>
              <div class="text-sm text-gray-500">
                {{ $t->created_at->format('d/m/Y H:i') }} · {{ $t->priority }} · {{ str_replace('_',' ', $t->status->value) }}
              </div>
            </div>
            <span class="text-xs bg-gray-100 px-2 py-1 rounded">{{ $t->category->name ?? '-' }}</span>
          </div>
        </a>
      @empty
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">Belum ada tiket. Buat tiket pertama kamu.</div>
      @endforelse

      <div class="mt-4">{{ $tickets->links() }}</div>
    </div>
  </div>
</x-app-layout>

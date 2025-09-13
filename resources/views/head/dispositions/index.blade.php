<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Antrian Disposisi (Kepala Dinas)
    </h2>
  </x-slot>

  <x-flash />

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      @forelse($tickets as $t)
        <div class="bg-white shadow rounded p-4 mb-3">
          <div class="flex items-start justify-between gap-4">
            <div>
              <div class="font-semibold">{{ $t->code }} — {{ $t->subject }}</div>
              <div class="text-sm text-gray-500">
                Pengadu: {{ $t->user->name ?? '-' }} · Kategori: {{ $t->category->name ?? '-' }}
              </div>
              <p class="mt-2 text-gray-700">{{ $t->description }}</p>
            </div>
            <form method="POST" action="{{ route('dispositions.decide', $t) }}" class="min-w-[280px]">
              @csrf
              <label class="block text-sm mb-1">Catatan (opsional)</label>
              <input name="note" class="border rounded w-full p-2 mb-2" placeholder="Catatan singkat...">
              <div class="flex gap-2">
                <button name="decision" value="approved" class="bg-green-600 text-white px-3 py-1 rounded">Setujui</button>
                <button name="decision" value="rejected" class="bg-red-600 text-white px-3 py-1 rounded">Tolak</button>
              </div>
            </form>
          </div>
        </div>
      @empty
        <div class="bg-green-50 border-l-4 border-green-500 p-4">Tidak ada ajuan menunggu keputusan.</div>
      @endforelse

      <div class="mt-4">{{ $tickets->links() }}</div>
    </div>
  </div>
</x-app-layout>

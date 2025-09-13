<x-app-layout title="Dashboard Pengadu">
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl text-gray-800">Dashboard Pengadu</h2>
      <a href="{{ route('tickets.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700">
        + Buat Tiket
      </a>
    </div>
  </x-slot>

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <x-stat-card label="Jumlah Tiket Saya" :value="$total" :href="route('tickets.index')" color="indigo">
          <x-slot name="icon">
            {{-- heroicon: document-text --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v-2.625a2.25 2.25 0 00-.659-1.591l-4.875-4.875A2.25 2.25 0 0012.375 4.5H8.25A2.25 2.25 0 006 6.75V18a1.5 1.5 0 001.5 1.5H15" />
            </svg>
          </x-slot>
        </x-stat-card>

        <x-stat-card label="Sudah Selesai" :value="$done" :href="route('tickets.index')" color="emerald">
          <x-slot name="icon">
            {{-- heroicon: check-badge --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m-8.25 8.25h6.75A2.25 2.25 0 0014.25 16.5V6a2.25 2.25 0 00-2.25-2.25H7.5A2.25 2.25 0 005.25 6v10.5A2.25 2.25 0 007.5 18.75z" />
            </svg>
          </x-slot>
        </x-stat-card>

        <x-stat-card label="Belum Selesai" :value="$ongoing" :href="route('tickets.index')" color="amber">
          <x-slot name="icon">
            {{-- heroicon: clock --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />
            </svg>
          </x-slot>
        </x-stat-card>
      </div>

      
    </div>
  </div>
</x-app-layout>

<x-app-layout title="Dashboard Kepala Dinas">
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800">Dashboard Kepala Dinas</h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <x-stat-card label="Antrian Disposisi" :value="$queue" :href="route('head.dispositions.index')" color="amber">
          <x-slot name="icon">
            {{-- inbox-arrow --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v12m0 0l-3-3m3 3l3-3M4.5 19.5h15A1.5 1.5 0 0021 18V6a1.5 1.5 0 00-1.5-1.5h-15A1.5 1.5 0 003 6v12A1.5 1.5 0 004.5 19.5z" />
            </svg>
          </x-slot>
        </x-stat-card>

        <x-stat-card label="Semua Pengaduan" :value="$allTickets" :href="route('head.tickets.index')" color="indigo">
          <x-slot name="icon">
            {{-- squares-2x2 --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 3.75h-3A3 3 0 003.75 6.75v3A3 3 0 006.75 12.75h3a3 3 0 003-3v-3a3 3 0 00-3-3zm7.5 0h-3a3 3 0 00-3 3v3a3 3 0 003 3h3a3 3 0 003-3v-3a3 3 0 00-3-3zm-7.5 7.5h-3a3 3 0 00-3 3v3a3 3 0 003 3h3a3 3 0 003-3v-3a3 3 0 00-3-3zm7.5 0h-3a3 3 0 00-3 3v3a3 3 0 003 3h3a3 3 0 003-3v-3a3 3 0 00-3-3z" />
            </svg>
          </x-slot>
        </x-stat-card>

        <x-stat-card label="Tiket Terlambat (SLA)" :value="$overdue" :href="route('head.late.index')" color="rose">
          <x-slot name="icon">
            {{-- exclamation-circle --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v4m0 4h.01M12 3a9 9 0 100 18 9 9 0 000-18z" />
            </svg>
          </x-slot>
        </x-stat-card>
      </div>
    </div>
  </div>
</x-app-layout>

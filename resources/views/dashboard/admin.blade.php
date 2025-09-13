<x-app-layout title="Dashboard Admin">
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800">Dashboard Admin</h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <x-stat-card label="Pengaduan (Semua)" :value="$totalTickets" :href="route('admin.tickets.index')" color="indigo">
          <x-slot name="icon">
            {{-- inbox-stack --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7.5h18m-16.5 9h15A1.5 1.5 0 0021 15V6a1.5 1.5 0 00-1.5-1.5h-15A1.5 1.5 0 003 6v9A1.5 1.5 0 004.5 16.5z" />
            </svg>
          </x-slot>
        </x-stat-card>

        <x-stat-card label="Belum Didisposisi" :value="$notDispo" :href="route('admin.tickets.index', ['status'=>'submitted'])" color="amber">
          <x-slot name="icon">
            {{-- clock --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />
            </svg>
          </x-slot>
        </x-stat-card>

        <x-stat-card label="Sudah Didisposisi" :value="$withDispo" :href="route('admin.tickets.index', ['status'=>'proposed'])" color="emerald">
          <x-slot name="icon">
            {{-- check-circle --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m7 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </x-slot>
        </x-stat-card>

        <x-stat-card label="Jumlah Akun" :value="$totalUsers" :href="route('admin.users.index')" color="rose">
          <x-slot name="icon">
            {{-- users --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-1a4 4 0 00-4-4h-1M9 20H4v-1a4 4 0 014-4h1m8-6a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
          </x-slot>
        </x-stat-card>
      </div>

      
    </div>
  </div>
</x-app-layout>

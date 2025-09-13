<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Statistik Tahun {{ $year }}
    </h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow rounded p-6">
        <h3 class="text-lg font-semibold mb-2">Ringkasan Bulanan {{ $year }}</h3>
        <ul class="list-disc ml-5">
          @foreach($monthly as $m)
            <li>Bulan {{ $m->m }}: {{ $m->total }} tiket</li>
          @endforeach
        </ul>

        <h3 class="text-lg font-semibold mt-6 mb-2">5 Tahun Terakhir</h3>
        <ul class="list-disc ml-5">
          @foreach($yearly as $y)
            <li>{{ $y->y }}: {{ $y->total }} tiket</li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</x-app-layout>

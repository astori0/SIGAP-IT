<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Detail Tiket — {{ $ticket->code }}
    </h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
      <div x-data="{ open:false, src:'', isPdf:false }" class="bg-white shadow rounded p-6">
  <div class="mb-2 text-sm text-gray-500">
    Status: <b>{{ str_replace('_',' ',$ticket->status->value) }}</b>
    · Prioritas: {{ $ticket->priority }}
    · Kategori: {{ $ticket->category->name ?? '-' }}
  </div>

  <h3 class="text-lg font-semibold">{{ $ticket->subject }}</h3>
  <p class="mt-3">{{ $ticket->description }}</p>

  @if($ticket->attachments->count())
  <div class="mt-5">
    <h4 class="font-semibold mb-2">Lampiran</h4>

    {{-- Grid preview untuk gambar --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
      @foreach($ticket->attachments as $a)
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
    @php $nonImages = $ticket->attachments->reject->isImage(); @endphp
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
  </div>
</x-app-layout>

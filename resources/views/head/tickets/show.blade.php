<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl text-gray-800">Detail Tiket — {{ $ticket->code }}</h2>
      <a href="{{ route('head.tickets.index') }}" class="text-sm bg-white border px-3 py-1 rounded">Kembali</a>
    </div>
  </x-slot>

  <div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow rounded p-6">
        <div class="mb-2 text-sm text-gray-500">
          Status: <b>{{ str_replace('_',' ', $ticket->status->value) }}</b>
          · Prioritas: {{ ucfirst($ticket->priority) }}
          · Kategori: {{ $ticket->category->name ?? '-' }}
        </div>

        <div class="mb-2 text-sm text-gray-500">
          Pengadu: <b>{{ $ticket->user->name ?? '-' }}</b> ({{ $ticket->user->email ?? '-' }})
          @if($ticket->handler) · Handler: <b>{{ $ticket->handler->name }}</b> @endif
        </div>

        <div class="mb-2 text-sm text-gray-500">
          Dibuat: {{ $ticket->created_at->format('d/m/Y H:i') }}
          · Batas SLA: {{ optional($ticket->due_at)->format('d/m/Y H:i') ?? '-' }}
          @if($ticket->due_at && $ticket->due_at->isPast() && !in_array($ticket->status->value,['resolved','closed']))
            <span class="ml-2 text-red-600 font-semibold">Terlambat</span>
          @endif
        </div>

        <h3 class="text-lg font-semibold">{{ $ticket->subject }}</h3>
        <p class="mt-3 whitespace-pre-line">{{ $ticket->description }}</p>

        @if($ticket->attachments->count())
          <div class="mt-5">
            <h4 class="font-semibold mb-2">Lampiran</h4>
            <ul class="list-disc ml-5 space-y-1">
              @foreach($ticket->attachments as $a)
                <li class="flex items-center gap-2">
                  <a class="text-blue-600 underline"
                    href="{{ route('attachments.preview', $a) }}"
                    target="_blank" rel="noopener">
                    Lihat
                  </a>
                  <span class="text-gray-600 text-sm">{{ $a->original_name }}</span>
                  <span class="text-xs text-gray-400">({{ $a->mime }}, {{ number_format($a->size/1024,1) }} KB)</span>
                </li>
              @endforeach
            </ul>
          </div>
        @endif


        @if($ticket->disposition)
          <div class="mt-5">
            <h4 class="font-semibold mb-1">Disposisi</h4>
            <div class="text-sm">
              Status: <b>{{ strtoupper($ticket->disposition->status) }}</b>
              @if($ticket->disposition->note) — Catatan: <i>{{ $ticket->disposition->note }}</i> @endif
            </div>
          </div>
        @endif

        @if($ticket->histories->count())
          <div class="mt-6">
            <h4 class="font-semibold mb-2">Riwayat Status</h4>
            <ul class="text-sm space-y-1">
              @foreach($ticket->histories as $h)
                <li>
                  {{ $h->created_at->format('d/m/Y H:i') }}:
                  {{ $h->from_status ? str_replace('_',' ', $h->from_status).' → ' : '' }}
                  <b>{{ str_replace('_',' ',$h->to_status) }}</b>
                  @if($h->note) — <i>{{ $h->note }}</i>@endif
                </li>
              @endforeach
            </ul>
          </div>
        @endif

      </div>
    </div>
  </div>
</x-app-layout>

@props([
  'label',
  'value' => 0,
  'href' => null,
  'color' => 'indigo', // indigo|emerald|rose|amber
])

@php
  $palette = [
    'indigo'  => ['bg' => 'from-indigo-500/10 to-indigo-500/5',  'ring' => 'ring-indigo-200',  'icon' => 'bg-indigo-600/10 text-indigo-600'],
    'emerald' => ['bg' => 'from-emerald-500/10 to-emerald-500/5','ring' => 'ring-emerald-200', 'icon' => 'bg-emerald-600/10 text-emerald-600'],
    'rose'    => ['bg' => 'from-rose-500/10 to-rose-500/5',      'ring' => 'ring-rose-200',    'icon' => 'bg-rose-600/10 text-rose-600'],
    'amber'   => ['bg' => 'from-amber-500/10 to-amber-500/5',    'ring' => 'ring-amber-200',   'icon' => 'bg-amber-600/10 text-amber-600'],
  ];
  $c = $palette[$color] ?? $palette['indigo'];
@endphp

<a href="{{ $href ?? '#' }}" class="group relative block rounded-2xl border border-gray-200 bg-white hover:bg-white/70 transition shadow-sm hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300">
  <div class="absolute inset-0 rounded-2xl bg-gradient-to-br {{ $c['bg'] }}"></div>
  <div class="relative p-5">
    <div class="flex items-start justify-between gap-3">
      <div>
        <div class="text-xs uppercase tracking-wide text-gray-500">{{ $label }}</div>
        <div class="mt-1 text-3xl font-semibold text-gray-900">{{ number_format($value) }}</div>
      </div>
      <div class="shrink-0 rounded-xl {{ $c['icon'] }} p-2 ring-1 ring-inset {{ $c['ring'] }}">
        {{-- named slot icon --}}
        {{ $icon ?? '' }}
      </div>
    </div>
    <div class="mt-3 text-xs text-gray-400 group-hover:translate-x-0.5 transition">Lihat detail →</div>
  </div>
</a>

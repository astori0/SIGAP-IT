@props(['ok' => session('ok'), 'errorsBag' => $errors])
@if($ok)
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded">
      {{ $ok }}
    </div>
  </div>
@endif

@if($errorsBag->any())
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded">
      <b>Terjadi kesalahan:</b>
      <ul class="list-disc ml-5 mt-1">
        @foreach($errorsBag->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  </div>
@endif

<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Buat Pengaduan
    </h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow rounded p-6">
        <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
          @csrf

          <div class="mb-4">
            <label class="block mb-1">Subjek</label>
            <input name="subject" class="border rounded w-full p-2"
                   required maxlength="200" value="{{ old('subject') }}">
            @error('subject') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
          </div>

          <div class="mb-4">
            <label class="block mb-1">Kategori</label>
            <select name="category_id" class="border rounded w-full p-2">
              <option value="">- Pilih -</option>
              @foreach(\App\Models\Category::orderBy('name')->get() as $c)
                <option value="{{ $c->id }}" @selected(old('category_id')==$c->id)>{{ $c->name }}</option>
              @endforeach
            </select>
            @error('category_id') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
          </div>

          {{-- ...di dalam form, setelah kategori --}}
          <div class="mb-2 text-sm text-gray-500">
             <b>Medium</b>
          </div>

          <div class="mb-4">
            <label class="block mb-1">Deskripsi</label>
            <textarea name="description" class="border rounded w-full p-2" rows="6" required maxlength="5000">{{ old('description') }}</textarea>
            @error('description') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
          </div>

          <div class="mb-6">
            <label class="block mb-1">Lampiran (opsional)</label>
            <input type="file" name="attachments[]" multiple class="block w-full text-sm">
            <div class="text-gray-500 text-sm mt-1">jpg, png, pdf, doc(x), xls(x) maks 5MB/berkas</div>
            @error('attachments.*') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
          </div>

          <button class="bg-blue-600 text-white px-5 py-2 rounded">Kirim Pengaduan</button>
        </form>
      </div>
    </div>
  </div>
</x-app-layout>

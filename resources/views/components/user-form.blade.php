@props(['user','mode' => 'create'])
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div>
    <label class="block mb-1">Nama</label>
    <input name="name" class="border rounded w-full p-2" value="{{ old('name',$user->name) }}" required>
    @error('name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block mb-1">Email</label>
    <input name="email" class="border rounded w-full p-2" value="{{ old('email',$user->email) }}" required>
    @error('email')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block mb-1">Role</label>
    <select name="role" class="border rounded w-full p-2" required>
      @foreach(['pengadu','admin','kepala_dinas'] as $r)
        <option value="{{ $r }}" @selected(old('role',$user->role)===$r)>{{ $r }}</option>
      @endforeach
    </select>
    @error('role')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="block mb-1">Telepon (opsional)</label>
    <input name="phone" class="border rounded w-full p-2" value="{{ old('phone',$user->phone) }}">
    @error('phone')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>

  <div class="md:col-span-2">
    <label class="block mb-1">Password {{ $mode==='edit' ? '(kosongkan jika tidak diubah)' : '' }}</label>
    <input name="password" type="password" class="border rounded w-full p-2" {{ $mode==='create' ? 'required' : '' }}>
    @error('password')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>

  <div class="md:col-span-2 flex items-center gap-2">
    <input type="checkbox" name="is_active" value="1" class="h-4 w-4"
      @checked(old('is_active', (int)($user->is_active ?? 1))==1)>
    <label>Aktif</label>
  </div>
</div>
<div class="mt-6 flex gap-2">
  <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
  <a href="{{ route('admin.users.index') }}" class="bg-gray-200 px-4 py-2 rounded">Batal</a>
</div>

<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Akun</h2>
      <a href="{{ route('admin.users.create') }}" class="bg-blue-600 text-white px-3 py-1 rounded">Buat Akun</a>
    </div>
  </x-slot>
  
  <x-flash />

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-2 mb-4">
        <input class="border rounded p-2" name="term" value="{{ request('term') }}" placeholder="Cari nama/email">
        <select class="border rounded p-2" name="role">
          <option value="">Semua Role</option>
          @foreach(['pengadu','admin','kepala_dinas'] as $r)
            <option value="{{ $r }}" @selected(request('role')===$r)>{{ $r }}</option>
          @endforeach
        </select>
        <select class="border rounded p-2" name="active">
          <option value="">Aktif/Nonaktif</option>
          <option value="1" @selected(request('active')==='1')>Aktif</option>
          <option value="0" @selected(request('active')==='0')>Nonaktif</option>
        </select>
        <button class="bg-white border px-3 rounded">Filter</button>
      </form>

      @foreach($users as $u)
        <div class="bg-white shadow rounded p-4 mb-3 flex items-center justify-between">
          <div>
            <div class="font-semibold">{{ $u->name }} <span class="text-xs bg-gray-100 px-2 py-1 rounded">{{ $u->role }}</span></div>
            <div class="text-sm text-gray-600">{{ $u->email }} @if($u->phone) · {{ $u->phone }} @endif</div>
            <div class="text-xs {{ $u->is_active ? 'text-green-600' : 'text-red-600' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</div>
          </div>
          <div class="flex gap-2">
            <form method="POST" action="{{ route('admin.users.reset_password',$u) }}" onsubmit="return confirm('Reset password user ini?')">
              @csrf
              <button class="bg-amber-600 text-white px-3 py-1 rounded">Reset Password</button>
            </form>
            <a href="{{ route('admin.users.edit',$u) }}" class="bg-indigo-600 text-white px-3 py-1 rounded">Edit</a>
            <form method="POST" action="{{ route('admin.users.destroy',$u) }}" onsubmit="return confirm('Hapus akun ini?')">
              @csrf @method('DELETE')
              <button class="bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
            </form>
          </div>
        </div>
      @endforeach

      <div class="mt-4">{{ $users->links() }}</div>
    </div>
  </div>
</x-app-layout>

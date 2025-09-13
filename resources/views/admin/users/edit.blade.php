<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Akun</h2></x-slot>
  <div class="py-6">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow rounded p-6">
        <form method="POST" action="{{ route('admin.users.update',$user) }}"> @csrf @method('PUT')
          <x-user-form :user="$user" mode="edit"/>
        </form>
      </div>
    </div>
  </div>
</x-app-layout>

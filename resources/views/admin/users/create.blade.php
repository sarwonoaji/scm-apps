<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah User</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('users.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="block text-sm font-medium">Name</label>
                            <input name="name" value="{{ old('name') }}" class="mt-1 block w-full border rounded px-2 py-2">
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-medium">Email</label>
                            <input name="email" value="{{ old('email') }}" class="mt-1 block w-full border rounded px-2 py-2">
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-medium">Password</label>
                            <input type="password" name="password" class="mt-1 block w-full border rounded px-2 py-2">
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-medium">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="mt-1 block w-full border rounded px-2 py-2">
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-medium">Role</label>
                            <select name="role_id" class="mt-1 block w-full border rounded px-2 py-2">
                                <option value="">-- Pilih Role --</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
                            <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

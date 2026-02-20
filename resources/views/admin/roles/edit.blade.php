<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Role</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('roles.update', $role->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3"><label class="block text-sm">Name</label><input name="name" value="{{ old('name', $role->name) }}" class="mt-1 block w-full border rounded px-2 py-2"></div>
                        <div class="mb-3"><label class="block text-sm">Description</label><input name="description" value="{{ old('description', $role->description) }}" class="mt-1 block w-full border rounded px-2 py-2"></div>
                        <div class="flex justify-end gap-2"><a href="{{ route('roles.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a><button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

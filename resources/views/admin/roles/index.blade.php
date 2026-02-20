<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Role Management</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <a href="{{ route('roles.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah Role</a>
                    <div class="mt-4">
                        <table class="min-w-full">
                            <thead><tr><th class="px-3 py-2">#</th><th class="px-3 py-2">Name</th><th class="px-3 py-2">Desc</th><th class="px-3 py-2">Aksi</th></tr></thead>
                            <tbody>
                                @foreach($roles as $r)
                                    <tr class="border-t"><td class="px-3 py-2">{{ $loop->iteration }}</td><td class="px-3 py-2">{{ $r->name }}</td><td class="px-3 py-2">{{ $r->description }}</td><td class="px-3 py-2"><a href="{{ route('roles.edit',$r->id) }}" class="text-yellow-600 mr-2">Edit</a><form action="{{ route('roles.destroy',$r->id) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form></td></tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-4">{{ $roles->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

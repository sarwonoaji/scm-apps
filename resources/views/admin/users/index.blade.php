<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">User Management</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @if(session('success')) <div class="bg-green-100 rounded p-3 mb-4">{{ session('success') }}</div> @endif
                    @if(session('error')) <div class="bg-red-100 rounded p-3 mb-4">{{ session('error') }}</div> @endif

                    <div class="flex justify-between mb-4">
                        <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah User</a>
                        <div></div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50"><tr><th class="px-3 py-2">#</th><th class="px-3 py-2">Name</th><th class="px-3 py-2">Email</th><th class="px-3 py-2">Aksi</th></tr></thead>
                            <tbody>
                                @foreach($users as $u)
                                    <tr class="border-t">
                                        <td class="px-3 py-2">{{ $loop->iteration + ($users->currentPage()-1)*$users->perPage() }}</td>
                                        <td class="px-3 py-2">{{ $u->name }}</td>
                                        <td class="px-3 py-2">{{ $u->email }}</td>
                                        <td class="px-3 py-2">
                                            <a href="{{ route('users.edit', $u->id) }}" class="text-yellow-600 mr-2">Edit</a>
                                            <form action="{{ route('users.destroy', $u->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus user ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">{{ $users->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Category Management') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="w-full px-2 sm:px-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <a href="{{ route('category.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">Tambah Category</a>
                        <input type="text" id="search-input" value="{{ request('search') }}" placeholder="Cari kode atau nama..." class="px-4 py-2 border rounded">
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
                    @endif

                    <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $cat)
                                    <tr>
                                        <td class="px-6 py-4">{{ $cat->code }}</td>
                                        <td class="px-6 py-4">{{ $cat->name }}</td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('category.edit', $cat) }}" class="text-yellow-600 mr-2">Edit</a>
                                            <form action="{{ route('category.destroy', $cat) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" onclick="return confirm('Hapus category?')" class="text-red-600">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-6 py-12 text-center">Tidak ada category</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">{!! $categories->appends(request()->query())->links() !!}</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('search-input')?.addEventListener('keyup', function(e){
            if (e.key === 'Enter') {
                window.location = '?search=' + encodeURIComponent(this.value);
            }
        });
    </script>
</x-app-layout>

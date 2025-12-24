<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Supplier') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('supplier.update', $supplier) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="code" class="block text-sm font-medium text-gray-700">Code</label>
                            <input type="text" name="code" id="code" value="{{ old('code', $supplier->code) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('code') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama', $supplier->nama) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('nama') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
                            <textarea name="alamat" id="alamat" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ old('alamat', $supplier->alamat) }}</textarea>
                            @error('alamat') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="pic" class="block text-sm font-medium text-gray-700">PIC</label>
                            <input type="text" name="pic" id="pic" value="{{ old('pic', $supplier->pic) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('pic') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="tanggal_berdiri" class="block text-sm font-medium text-gray-700">Tanggal Berdiri</label>
                            <input type="date" name="tanggal_berdiri" id="tanggal_berdiri" value="{{ old('tanggal_berdiri', $supplier->tanggal_berdiri ? $supplier->tanggal_berdiri->format('Y-m-d') : '') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('tanggal_berdiri') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Status Aktif</label>
                            <input type="hidden" name="status_aktif" value="0">
                            <input type="checkbox" name="status_aktif" id="status_aktif" value="1" {{ old('status_aktif', $supplier->status_aktif) ? 'checked' : '' }}>
                            <label for="status_aktif" class="ml-2 text-sm text-gray-700">Aktif</label>
                        </div>

                        <div class="flex items-center justify-end">
                            <a href="{{ route('supplier.index') }}" class="mr-4 text-gray-600 hover:text-gray-900">Cancel</a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

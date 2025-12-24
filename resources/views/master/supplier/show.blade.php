<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Supplier Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <strong>Code:</strong> {{ $supplier->code }}
                    </div>
                    <div class="mb-4">
                        <strong>Nama:</strong> {{ $supplier->nama }}
                    </div>
                    <div class="mb-4">
                        <strong>Alamat:</strong> {{ $supplier->alamat }}
                    </div>
                    <div class="mb-4">
                        <strong>PIC:</strong> {{ $supplier->pic }}
                    </div>
                    <div class="mb-4">
                        <strong>Tanggal Berdiri:</strong> {{ $supplier->tanggal_berdiri ? $supplier->tanggal_berdiri->format('d/m/Y') : '-' }}
                    </div>
                    <div class="mb-4">
                        <strong>Status Aktif:</strong> {{ $supplier->status_aktif ? 'Ya' : 'Tidak' }}
                    </div>

                    <div class="flex items-center justify-end">
                        <a href="{{ route('supplier.index') }}" class="mr-4 text-gray-600 hover:text-gray-900">Back</a>
                        <a href="{{ route('supplier.edit', $supplier) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-2">
                            Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
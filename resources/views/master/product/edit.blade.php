<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Product') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('product.update', $product) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Code</label>
                                <input name="code" value="{{ old('code', $product->code) }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Name</label>
                                <input name="name" value="{{ old('name', $product->name) }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Unit</label>
                                <select name="unit_id" id="unit-select" class="mt-1 block w-full border-gray-300 rounded-md">
                                    <option value="">-- Pilih Unit --</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Currency</label>
                                <select name="currency_id" id="currency-select" class="mt-1 block w-full border-gray-300 rounded-md">
                                    <option value="">-- Pilih Mata Uang --</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Price</label>
                                <input name="price" value="{{ old('price', $product->price) }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                            </div>

                            <div class="flex items-center space-x-4">
                                <label class="flex items-center">
                                    <input type="checkbox" name="active" {{ $product->active ? 'checked' : '' }} class="mr-2">
                                    <span>Active</span>
                                </label>
                            </div>

                            <div class="flex justify-end">
                                <a href="{{ route('product.index') }}" class="mr-2 inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded">Batal</a>
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectedUnit = {{ $product->unit_id ?? 'null' }};
            const selectedCurrency = {{ $product->currency_id ?? 'null' }};

            fetch('/loader/units')
                .then(r => r.json())
                .then(units => {
                    const sel = document.getElementById('unit-select');
                    units.forEach(u => {
                        const opt = document.createElement('option');
                        opt.value = u.id; opt.textContent = u.name;
                        if (selectedUnit && selectedUnit == u.id) opt.selected = true;
                        sel.appendChild(opt);
                    });
                });

            fetch('/loader/currencies')
                .then(r => r.json())
                .then(curr => {
                    const sel = document.getElementById('currency-select');
                    curr.forEach(c => {
                        const opt = document.createElement('option');
                        opt.value = c.id; opt.textContent = c.name + ' (' + c.code + ')';
                        if (selectedCurrency && selectedCurrency == c.id) opt.selected = true;
                        sel.appendChild(opt);
                    });
                });
        });
    </script>
</x-app-layout>

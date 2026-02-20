<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit PR') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('pr.update', $pr) }}">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">PR No</label>
                                <input name="pr_no" value="{{ old('pr_no', $pr->pr_no) }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date</label>
                                <input type="date" name="date" value="{{ old('date', $pr->date?->format('Y-m-d')) }}" class="mt-1 block w-full border-gray-300 rounded-md">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Request Date</label>
                                <input type="date" name="request_date" value="{{ old('request_date', $pr->request_date?->format('Y-m-d')) }}" class="mt-1 block w-full border-gray-300 rounded-md">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Division</label>
                                <input id="division-input" type="text" placeholder="Cari Division..." class="mt-1 block w-full border-gray-300 rounded-md" value="{{ $pr->division_name }}">
                                <input id="division-id" type="hidden" name="division_id" value="{{ $pr->division_id }}">
                                <div id="division-suggestions" class="bg-white border rounded mt-1 max-h-40 overflow-auto hidden"></div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Category</label>
                                <input id="category-input" type="text" placeholder="Cari Category..." class="mt-1 block w-full border-gray-300 rounded-md" value="{{ $pr->category_name }}">
                                <input id="category-id" type="hidden" name="category_id" value="{{ $pr->category_id }}">
                                <div id="category-suggestions" class="bg-white border rounded mt-1 max-h-40 overflow-auto hidden"></div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Remark</label>
                                <input name="remark" value="{{ old('remark', $pr->remark) }}" class="mt-1 block w-full border-gray-300 rounded-md">
                            </div>
                        </div>

                        <h3 class="font-semibold mb-2">Items</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200" id="items-table">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-3 py-2">#</th>
                                        <th class="px-3 py-2">Product</th>
                                        <th class="px-3 py-2">Qty</th>
                                        <th class="px-3 py-2">Unit</th>
                                        <th class="px-3 py-2">Price</th>
                                        <th class="px-3 py-2">Currency</th>
                                        <th class="px-3 py-2">Remark</th>
                                        <th class="px-3 py-2">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="items-tbody">
                                    @foreach($pr->items as $idx => $it)
                                        <tr class="item-row">
                                            <td class="px-2 py-1">{{ $idx+1 }}</td>
                                            <td class="px-2 py-1">
                                                    <input type="text" class="product-autocomplete block w-full border rounded" placeholder="Cari Product..." data-index="{{ $idx }}" value="{{ $it->product_code ? ($it->product_code.' - '.$it->product_name) : $it->product_name }}">
                                                    <input type="hidden" name="items[{{ $idx }}][product_id]" value="{{ $it->product_id }}">
                                                    <input type="hidden" name="items[{{ $idx }}][product_code]" value="{{ $it->product_code }}">
                                                    <input type="hidden" name="items[{{ $idx }}][product_name]" value="{{ $it->product_name }}">
                                                    <input type="hidden" name="items[{{ $idx }}][unit_id]" value="{{ $it->unit_id }}">
                                                    <input type="hidden" name="items[{{ $idx }}][unit_name]" value="{{ $it->unit_name }}">
                                                    <input type="hidden" name="items[{{ $idx }}][currency_id]" value="{{ $it->currency_id }}">
                                                    <input type="hidden" name="items[{{ $idx }}][currency_name]" value="{{ $it->currency_name }}">
                                                    <input type="hidden" name="items[{{ $idx }}][currency_code]" value="{{ $it->currency_code }}">
                                                    <input type="hidden" name="items[{{ $idx }}][currency_symbol]" value="{{ $it->currency_symbol }}">
                                                    <input type="hidden" name="items[{{ $idx }}][currency_rate]" value="{{ $it->currency_rate }}">
                                                    <input type="hidden" name="items[{{ $idx }}][product_price]" value="{{ $it->product_price }}">
                                                    <div class="product-suggestions hidden bg-white border rounded mt-1 max-h-40 overflow-auto"></div>
                                                </td>
                                            <td class="px-2 py-1"><input name="items[{{ $idx }}][quantity]" class="quantity input-qty block w-full border rounded" value="{{ $it->quantity }}"></td>
                                            <td class="px-2 py-1"><span class="unit-name">{{ $it->unit_name }}</span></td>
                                            <td class="px-2 py-1"><span class="price-display">{{ $it->product_price }}</span></td>
                                            <td class="px-2 py-1"><span class="currency-display">{{ $it->currency_code }}</span></td>
                                            <td class="px-2 py-1"><input name="items[{{ $idx }}][remark]" value="{{ $it->remark }}" class="block w-full border rounded"></td>
                                            <td class="px-2 py-1">
                                                <button type="button" class="add-row bg-green-500 text-white px-2 py-1 rounded">+</button>
                                                <button type="button" class="remove-row bg-red-500 text-white px-2 py-1 rounded">-</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex justify-end">
                            <a href="{{ route('pr.index') }}" class="mr-2 inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded">Batal</a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded">Simpan Perubahan</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            if (window.PRAutocomplete && typeof window.PRAutocomplete.init === 'function') {
                window.PRAutocomplete.init({ urls: {
                    productsUrl: '{{ route('pr.loader.products') }}',
                    divisionsUrl: '{{ route('pr.loader.divisions') }}',
                    categoriesUrl: '{{ route('pr.loader.categories') }}'
                }});
            }
        });
    </script>
</x-app-layout>

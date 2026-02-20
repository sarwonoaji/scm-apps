<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('PR Detail') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-4">
                            <h3 class="text-lg font-semibold">{{ $pr->pr_no }}</h3>
                            <div class="text-sm text-gray-600">Date: {{ $pr->date?->format('Y-m-d') }} | Request: {{ $pr->request_date?->format('Y-m-d') }}</div>
                            <div class="space-y-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">PR No</label>
                                    <div class="mt-1">{{ $pr->pr_no }}</div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Date</label>
                                    <div class="mt-1">{{ $pr->date?->format('Y-m-d') }}</div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Request Date</label>
                                    <div class="mt-1">{{ $pr->request_date?->format('Y-m-d') }}</div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Division</label>
                                    <div class="mt-1">{{ $pr->division_name }}</div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Category</label>
                                    <div class="mt-1">{{ $pr->category_name }}</div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Remark</label>
                                    <div class="mt-1">{{ $pr->remark }}</div>
                                </div>
                            </div>
                    </div>

                    <h4 class="font-semibold mb-2">Items</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2">#</th>
                                    <th class="px-4 py-2">Product</th>
                                    <th class="px-4 py-2">Qty</th>
                                    <th class="px-4 py-2">Unit</th>
                                    <th class="px-4 py-2">Price</th>
                                    <th class="px-4 py-2">Currency</th>
                                    <th class="px-4 py-2">Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pr->items as $i => $it)
                                    <tr>
                                        <td class="px-4 py-2">{{ $i+1 }}</td>
                                        <td class="px-4 py-2">{{ $it->product_code }} - {{ $it->product_name }}</td>
                                        <td class="px-4 py-2">{{ $it->quantity }}</td>
                                        <td class="px-4 py-2">{{ $it->unit_name }}</td>
                                        <td class="px-4 py-2">{{ $it->product_price }}</td>
                                        <td class="px-4 py-2">{{ $it->currency_code }}</td>
                                        <td class="px-4 py-2">{{ $it->remark }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('pr.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 rounded">Kembali</a>
                        @unless($pr->isapprovedsupervisor && $pr->isapprovedpurchasing)
                            @if(! $pr->is_posted)
                                <a href="{{ route('pr.edit', $pr) }}" class="ml-2 inline-flex items-center px-4 py-2 bg-yellow-100 text-yellow-800 rounded">Edit</a>
                            @endif
                            @if($pr->is_posted)
                                <button id="unpost-btn" class="ml-2 inline-flex items-center px-4 py-2 bg-red-600 text-white rounded">Unpost</button>
                            @endif
                        @endunless
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('unpost-btn')?.addEventListener('click', function(){
            if (!confirm('Kembalikan PR ke status unposted?')) return;
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch('{{ route('pr.unpost', $pr->id) }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }
            }).then(r=>{ if (!r.ok) throw new Error('fail'); return r.json(); }).then(()=> window.location.reload()).catch(()=> alert('Gagal unpost PR'));
        });
    </script>
</x-app-layout>

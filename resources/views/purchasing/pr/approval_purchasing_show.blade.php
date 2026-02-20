<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Purchasing Approval') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">{{ $pr->pr_no }}</h3>
                    <div class="space-y-2 mb-4">
                        <div><strong>Date:</strong> {{ $pr->date?->format('Y-m-d') }}</div>
                        <div><strong>Division:</strong> {{ $pr->division_name }}</div>
                        <div><strong>Category:</strong> {{ $pr->category_name }}</div>
                        <div><strong>Remark:</strong> {{ $pr->remark }}</div>
                    </div>

                    <h4 class="font-semibold mb-2">Items</h4>
                    <div class="overflow-x-auto mb-4">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50"><tr><th>#</th><th>Product</th><th>Qty</th><th>Unit</th></tr></thead>
                            <tbody>
                                @foreach($pr->items as $i => $it)
                                    <tr class="border-t"><td class="px-2 py-1">{{ $i+1 }}</td><td class="px-2 py-1">{{ $it->product_name }}</td><td class="px-2 py-1">{{ $it->quantity }}</td><td class="px-2 py-1">{{ $it->unit_name }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex gap-2">
                        <form action="{{ route('pr.approval.purchasing.approve', $pr->id) }}" method="POST">
                            @csrf
                            <button class="bg-blue-600 text-white px-4 py-2 rounded">Approve</button>
                        </form>
                        <button id="open-reject" class="px-4 py-2 bg-red-600 text-white rounded">Reject</button>
                        <a href="{{ route('pr.approval.purchasing') }}" class="px-4 py-2 bg-gray-200 rounded">Back</a>
                    </div>

                    <!-- Reject modal -->
                    <div id="reject-modal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center">
                        <div class="bg-white rounded shadow-lg w-11/12 max-w-lg p-4">
                            <h3 class="font-semibold mb-2">Reject PR - {{ $pr->pr_no }}</h3>
                            <form id="reject-form" action="{{ route('pr.approval.purchasing.reject', $pr->id) }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label class="block text-sm font-medium text-gray-700">Alasan Reject</label>
                                    <textarea name="reject_reason" id="reject-reason" rows="4" class="mt-1 block w-full border rounded" required></textarea>
                                </div>
                                <div class="flex justify-end gap-2">
                                    <button type="button" id="cancel-reject" class="px-4 py-2 bg-gray-200 rounded">Batal</button>
                                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">Submit Reject</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <script>
                        (function(){
                            const open = document.getElementById('open-reject');
                            const modal = document.getElementById('reject-modal');
                            const cancel = document.getElementById('cancel-reject');
                            open.addEventListener('click', ()=>{ modal.classList.remove('hidden'); modal.classList.add('flex'); });
                            cancel.addEventListener('click', ()=>{ modal.classList.add('hidden'); modal.classList.remove('flex'); });
                        })();
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="max-w-4xl mx-auto bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Edit PO - {{ $po->po_no }}</h2>

        <form method="POST" action="{{ route('po.update', $po->id) }}">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs text-gray-500">Date</label>
                    <input type="date" name="date" value="{{ $po->date?->format('Y-m-d') }}" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-xs text-gray-500">Supplier</label>
                    <select name="supplier_id" class="mt-1 block w-full rounded border-gray-300">
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id }}" {{ $s->id == $po->supplier_id ? 'selected' : '' }}>{{ $s->nama ?? $s->code }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-500">Ongkos Kirim Ditanggung</label>
                    <select name="shipping_bearer" class="mt-1 block w-full rounded border-gray-300">
                        <option value="penjual" {{ $po->shipping_bearer=='penjual' ? 'selected' : '' }}>Penjual</option>
                        <option value="pembeli" {{ $po->shipping_bearer=='pembeli' ? 'selected' : '' }}>Pembeli</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-500">Tipe Pembayaran</label>
                    <select id="paymentTypeEdit" name="payment_type" class="mt-1 block w-full rounded border-gray-300">
                        <option value="cash" {{ $po->payment_type=='cash' ? 'selected' : '' }}>Cash</option>
                        <option value="T/T BEFORE" {{ $po->payment_type=='T/T BEFORE' ? 'selected' : '' }}>T/T BEFORE</option>
                        <option value="T/T AFTER" {{ $po->payment_type=='T/T AFTER' ? 'selected' : '' }}>T/T AFTER</option>
                    </select>
                </div>
                <div id="paymentTermWrapEdit" class="col-span-2" style="display: {{ $po->payment_type=='T/T AFTER' ? 'block' : 'none' }};">
                    <label class="block text-xs text-gray-500">Tempo Pembayaran</label>
                    <input type="text" name="payment_term" value="{{ $po->payment_term }}" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs text-gray-500">Remark</label>
                    <textarea name="remark" class="mt-1 block w-full rounded border-gray-300" rows="3">{{ $po->remark }}</textarea>
                </div>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-medium">Items (read-only)</h3>
                <div class="mt-2 overflow-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50"><tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Product</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Qty</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Unit Price</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Total</th>
                        </tr></thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($po->items as $it)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $it->product_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700 text-right">{{ $it->quantity }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700 text-right">{{ number_format($it->unit_price,2) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700 text-right">{{ number_format($it->total_price,2) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex gap-2">
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
                <a href="{{ route('po.index') }}" class="px-4 py-2 rounded border">Cancel</a>
            </div>
        </form>

        <form method="POST" action="{{ route('po.destroy', $po->id) }}" class="mt-4">
            @csrf
            @method('DELETE')
            <button class="bg-red-600 text-white px-3 py-2 rounded" onclick="return confirm('Hapus PO ini?')">Delete PO</button>
        </form>
    </div>
</div>

<script>
document.getElementById('paymentTypeEdit')?.addEventListener('change', function(){
    const wrap = document.getElementById('paymentTermWrapEdit');
    if (this.value === 'T/T AFTER') wrap.style.display = 'block'; else wrap.style.display = 'none';
});
</script>

@endsection

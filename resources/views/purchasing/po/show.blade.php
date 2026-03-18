@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="max-w-4xl mx-auto bg-white shadow rounded-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-xl font-semibold">PO Detail</h2>
                <div class="text-sm text-gray-600">{{ $po->po_no }}</div>
            </div>
            <div class="text-right">
                <div class="text-sm text-gray-600">Date</div>
                <div class="font-medium">{{ $po->date }}</div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <div class="text-xs text-gray-500">Division</div>
                <div class="font-medium">{{ $po->division_name }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-500">Supplier</div>
                <div class="font-medium">{{ $po->supplier_name }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-500">Ongkos Kirim Ditanggung</div>
                <div class="font-medium">{{ $po->shipping_bearer ? ucfirst($po->shipping_bearer) : '-' }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-500">Tipe Pembayaran</div>
                <div class="font-medium">{{ $po->payment_type ?? '-' }} @if($po->payment_term) ({{ $po->payment_term }}) @endif</div>
            </div>
        </div>

        <h3 class="text-lg font-medium mb-2">Items</h3>
        <div class="overflow-auto">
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
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $it->product_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 text-right">{{ $it->quantity }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 text-right">{{ number_format($it->unit_price,2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 text-right">{{ number_format($it->total_price,2) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="px-6 py-3 text-right font-semibold">Grand Total</td>
                        <td class="px-6 py-3 text-right font-semibold">{{ number_format($po->total_amount,2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

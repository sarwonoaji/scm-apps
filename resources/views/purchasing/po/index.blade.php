@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold">Purchase Orders</h2>
            <a href="{{ route('po.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Create PO</a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50"><tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">PO No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Division</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Supplier</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Total</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Actions</th>
                </tr></thead>
                <tbody class="bg-white divide-y divide-gray-200">
                @foreach($pos as $po)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $po->po_no }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $po->date }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $po->division_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $po->supplier_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 text-right">{{ number_format($po->total_amount,2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            <a href="{{ route('po.show', $po->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">View</a>
                            <a href="{{ route('po.edit', $po->id) }}" class="text-green-600 hover:text-green-900 mr-3">Edit</a>
                            <form action="{{ route('po.destroy', $po->id) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button class="text-red-600" onclick="return confirm('Hapus PO ini?')">Delete</button></form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $pos->links() }}</div>
    </div>
</div>
@endsection

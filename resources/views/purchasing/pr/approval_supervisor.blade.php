<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Approval - Supervisor') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
                    @endif

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2">#</th>
                                <th class="px-3 py-2">PR No</th>
                                <th class="px-3 py-2">Date</th>
                                <th class="px-3 py-2">Division</th>
                                <th class="px-3 py-2">Category</th>
                                <th class="px-3 py-2">Remark</th>
                                <th class="px-3 py-2">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($prs as $i => $pr)
                                <tr>
                                    <td class="px-3 py-2">{{ $i + $prs->firstItem() }}</td>
                                    <td class="px-3 py-2">{{ $pr->pr_no }}</td>
                                    <td class="px-3 py-2">{{ $pr->date?->format('Y-m-d') }}</td>
                                    <td class="px-3 py-2">{{ $pr->division_name }}</td>
                                    <td class="px-3 py-2">{{ $pr->category_name }}</td>
                                    <td class="px-3 py-2">{{ $pr->remark }}</td>
                                    <td class="px-3 py-2">
                                        <a href="{{ route('pr.approval.supervisor.show', $pr->id) }}" class="inline-block mr-2 px-3 py-1 bg-blue-600 text-white rounded">Open</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $prs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

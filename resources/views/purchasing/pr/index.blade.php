<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('PR List') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="w-full px-2 sm:px-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between mb-4">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('pr.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Buat PR</a>
                            <button id="post-selected" class="bg-blue-600 text-white px-4 py-2 rounded">Posting</button>
                        </div>
                        <input type="text" id="search-input" placeholder="Cari..." class="border rounded px-3 py-2" value="{{ request('search') }}">
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 w-12">Pilih</th>
                                    <th class="px-4 py-2">PR No</th>
                                    <th class="px-4 py-2">Date</th>
                                    <th class="px-4 py-2">Request Date</th>
                                    <th class="px-4 py-2">Division</th>
                                    <th class="px-4 py-2">Category</th>
                                    <th class="px-4 py-2">Remark</th>
                                    <th class="px-4 py-2">Supervisor</th>
                                    <th class="px-4 py-2">Supervisor Reject</th>
                                    <th class="px-4 py-2">Purchasing</th>
                                    <th class="px-4 py-2">Purchasing Reject</th>
                                    <th class="px-4 py-2">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($prs as $pr)
                                            <tr @if($pr->isapprovedsupervisor && $pr->isapprovedpurchasing) class="bg-green-100" @elseif($pr->is_posted) class="bg-red-100" @endif>
                                                <td class="px-4 py-2"><input type="checkbox" class="pr-checkbox" data-id="{{ $pr->id }}" {{ $pr->is_posted ? 'disabled' : '' }}></td>
                                                <td class="px-4 py-2">{{ $pr->pr_no }}</td>
                                        <td class="px-4 py-2">{{ $pr->date?->format('Y-m-d') }}</td>
                                        <td class="px-4 py-2">{{ $pr->request_date?->format('Y-m-d') }}</td>
                                        <td class="px-4 py-2">{{ $pr->division_name }}</td>
                                        <td class="px-4 py-2">{{ $pr->category_name }}</td>
                                        <td class="px-4 py-2">{{ Str::limit($pr->remark, 60) }}</td>
                                        <td class="px-4 py-2">
                                            @if($pr->isapprovedsupervisor)
                                                <span class="text-sm text-green-600">Sudah</span>
                                            @else
                                                <span class="text-sm text-gray-600">Belum</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2">{{ $pr->supervisor_reject_reason }}</td>
                                        <td class="px-4 py-2">
                                            @if($pr->isapprovedpurchasing)
                                                <span class="text-sm text-green-600">Sudah</span>
                                            @else
                                                <span class="text-sm text-gray-600">Belum</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2">{{ $pr->purchasing_reject_reason }}</td>
                                        <td class="px-4 py-2">
                                            <a href="{{ route('pr.show', $pr) }}" class="text-blue-600 mr-2">View</a>
                                            <a href="{{ route('pr.edit', $pr) }}" class="text-yellow-600 mr-2">Edit</a>
                                            @if($pr->is_posted)
                                                <span class="text-sm text-green-600">Posted</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="10" class="px-4 py-6 text-center">Tidak ada PR</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">{!! $prs->appends(request()->query())->links() !!}</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('search-input')?.addEventListener('keyup', function(e){
            if (e.key === 'Enter') {
                const val = encodeURIComponent(this.value);
                window.location = '?search=' + val;
            }
        });

        document.getElementById('post-selected')?.addEventListener('click', function(){
            const ids = Array.from(document.querySelectorAll('.pr-checkbox:checked')).map(i=>i.dataset.id);
            if (!ids.length) return alert('Pilih minimal satu PR untuk diposting');
            if (!confirm('Posting ' + ids.length + ' PR terpilih?')) return;
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch('{{ route('pr.posting') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ ids: ids })
            }).then(r=>{
                if (!r.ok) throw new Error('Request failed');
                return r.json();
            }).then(()=> window.location.reload()).catch(()=> alert('Gagal memposting PR'));
        });
    </script>
</x-app-layout>

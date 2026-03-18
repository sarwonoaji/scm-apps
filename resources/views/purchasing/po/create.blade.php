@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Create Purchase Order</h2>

            <form method="POST" action="{{ route('po.store') }}" id="poForm">
                @csrf
                <div class="grid grid-cols-3 gap-6">
                    <div class="col-span-1 space-y-4">
                        <div>
                            <label class="block text-sm text-gray-700">Division</label>
                            <select id="divisionSelect" name="division_id" class="mt-1 block w-full rounded border-gray-300"></select>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-700">Supplier</label>
                            <select id="supplierSelect" name="supplier_id" class="mt-1 block w-full rounded border-gray-300"></select>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-700">Ongkos Kirim Ditanggung</label>
                            <select id="shippingBearer" name="shipping_bearer" class="mt-1 block w-full rounded border-gray-300">
                                <option value="penjual">Penjual</option>
                                <option value="pembeli">Pembeli</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-700">Tipe Pembayaran</label>
                            <select id="paymentType" name="payment_type" class="mt-1 block w-full rounded border-gray-300">
                                <option value="cash">Cash</option>
                                <option value="T/T BEFORE">T/T BEFORE</option>
                                <option value="T/T AFTER">T/T AFTER</option>
                            </select>
                        </div>

                        <div id="paymentTermWrap" style="display:none;">
                            <label class="block text-sm text-gray-700">Tempo Pembayaran</label>
                            <input type="text" id="paymentTerm" name="payment_term" class="mt-1 block w-full rounded border-gray-300" placeholder="Contoh: 30 hari atau 2026-04-15">
                        </div>

                        <div>
                            <label class="block text-sm text-gray-700">Remark</label>
                            <textarea name="remark" class="mt-1 block w-full rounded border-gray-300" rows="4"></textarea>
                        </div>

                        <div>
                            <button id="submitBtn" disabled class="w-full bg-blue-600 text-white py-2 rounded disabled:opacity-50">Create PO</button>
                        </div>
                    </div>

                    <div class="col-span-2">
                        <div class="mb-4">
                            <label class="block text-sm text-gray-700">Select PR(s)</label>
                            <div id="prsList" class="mt-2 grid grid-cols-2 gap-3 max-h-48 overflow-auto"></div>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium">PO Items</h3>
                            <div class="mt-2 overflow-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50"><tr>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Product</th>
                                        <th class="px-4 py-2 text-right text-sm font-medium text-gray-500">Qty</th>
                                        <th class="px-4 py-2 text-right text-sm font-medium text-gray-500">Unit Price</th>
                                        <th class="px-4 py-2 text-right text-sm font-medium text-gray-500">Total</th>
                                    </tr></thead>
                                    <tbody id="poItemsBody" class="bg-white divide-y divide-gray-200"></tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" class="px-4 py-2 text-right font-semibold">Grand Total</td>
                                            <td class="px-4 py-2 text-right font-semibold" id="grandTotal">0.00</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const divisionSelect = document.getElementById('divisionSelect');
    const supplierSelect = document.getElementById('supplierSelect');
    const prsList = document.getElementById('prsList');
    const poItemsBody = document.getElementById('poItemsBody');
    const grandTotalEl = document.getElementById('grandTotal');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('poForm');

    // load divisions
    fetch('{{ route('pr.loader.divisions') }}')
        .then(r=>r.json()).then(list=>{
            divisionSelect.innerHTML = '<option value="">-- select division --</option>';
            list.forEach(d=>{ const name = d.name || d.nama || d.code; divisionSelect.insertAdjacentHTML('beforeend', `<option value="${d.id}">${name}</option>`); });
        });

    // load suppliers
    fetch('{{ route('po.loader.suppliers') }}')
        .then(r=>r.json()).then(list=>{
            supplierSelect.innerHTML = '<option value="">-- select supplier --</option>';
            list.forEach(s=>{ const name = s.nama || s.name || s.code; supplierSelect.insertAdjacentHTML('beforeend', `<option value="${s.id}">${name}</option>`); });
        });

    divisionSelect.addEventListener('change', () => {
        const divId = divisionSelect.value;
        prsList.innerHTML = '';
        poItemsBody.innerHTML = '';
        grandTotalEl.textContent = '0.00';
        submitBtn.disabled = true;
        if (!divId) return;
        fetch(`{{ route('po.loader.prs') }}?division_id=${divId}`)
            .then(r=>r.json()).then(list=>{
                list.forEach(pr=>{
                    const card = document.createElement('div');
                    card.className = 'border rounded p-2 bg-gray-50';
                    card.innerHTML = `
                        <label class="flex items-start gap-2">
                            <input type="checkbox" class="pr-checkbox mt-1" value="${pr.id}"> 
                            <div>
                                <div class="font-medium">${pr.pr_no}</div>
                                <div class="text-xs text-gray-600">${pr.remark || ''}</div>
                            </div>
                        </label>`;
                    prsList.appendChild(card);
                });
                prsList.querySelectorAll('.pr-checkbox').forEach(cb=>cb.addEventListener('change', onPrSelection));
            });
    });

    function onPrSelection(){
        // remove previous dynamic inputs
        form.querySelectorAll('input[data-dynamic-pr]').forEach(n=>n.remove());
        const checked = Array.from(document.querySelectorAll('.pr-checkbox:checked')).map(i=>i.value);
        poItemsBody.innerHTML = '';
        let grandTotal = 0;

        if (checked.length === 0){
            submitBtn.disabled = true;
            grandTotalEl.textContent = '0.00';
            return;
        }

        checked.forEach(id=>{
            // add hidden inputs for submission of pr_ids
            const input = document.createElement('input'); input.type='hidden'; input.name='pr_ids[]'; input.value = id; input.setAttribute('data-dynamic-pr','1'); form.appendChild(input);
            fetch(`{{ route('po.loader.pritems') }}?pr_id=${id}`)
                .then(r=>r.json()).then(items=>{
                    items.forEach(it=>{
                        const qty = parseFloat(it.quantity) || 0;
                        const price = parseFloat(it.product_price) || 0;
                        const total = qty * price;
                        grandTotal += total;

                        // build inputs for this item so user can edit qty and unit_price
                        const idx = Math.random().toString(36).substring(2,9);
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td class="px-4 py-2 text-sm text-gray-700">${it.product_name}
                                <input type="hidden" name="items[][product_id]" value="${it.product_id}">
                                <input type="hidden" name="items[][product_code]" value="${it.product_code}">
                                <input type="hidden" name="items[][product_name]" value="${it.product_name}">
                                <input type="hidden" name="items[][unit_id]" value="${it.unit_id}">
                                <input type="hidden" name="items[][unit_name]" value="${it.unit_name}">
                                <input type="hidden" name="items[][currency_id]" value="${it.currency_id}">
                                <input type="hidden" name="items[][currency_name]" value="${it.currency_name}">
                                <input type="hidden" name="items[][currency_code]" value="${it.currency_code}">
                                <input type="hidden" name="items[][currency_symbol]" value="${it.currency_symbol}">
                                <input type="hidden" name="items[][currency_rate]" value="${it.currency_rate}">
                                <input type="hidden" name="items[][pr_id]" value="${id}">
                            </td>
                            <td class="px-4 py-2 text-right text-sm text-gray-700"><input type="number" step="0.01" name="items[][quantity]" value="${qty}" class="w-24 text-right qty-input"></td>
                            <td class="px-4 py-2 text-right text-sm text-gray-700"><input type="number" step="0.01" name="items[][unit_price]" value="${price.toFixed(2)}" class="w-28 text-right price-input"></td>
                            <td class="px-4 py-2 text-right text-sm text-gray-700 item-total">${total.toFixed(2)}</td>`;
                        poItemsBody.appendChild(tr);
                        grandTotalEl.textContent = grandTotal.toFixed(2);
                    });

                    // attach change handlers to recalc totals when qty or price changes
                    poItemsBody.querySelectorAll('.qty-input, .price-input').forEach(inp=>{
                        inp.addEventListener('input', function(){
                            let sum = 0;
                            poItemsBody.querySelectorAll('tr').forEach(row=>{
                                const q = parseFloat(row.querySelector('input[name^="items"][name$="[quantity]"]')?.value || row.querySelector('input[type="number"]')?.value || 0) || 0;
                                const p = parseFloat(row.querySelector('input[name^="items"][name$="[unit_price]"]')?.value || 0) || 0;
                                const tcell = row.querySelector('.item-total');
                                const t = q * p;
                                if (tcell) tcell.textContent = t.toFixed(2);
                                sum += t;
                            });
                            grandTotalEl.textContent = sum.toFixed(2);
                        });
                    });
                });
        });

        submitBtn.disabled = !(supplierSelect.value && checked.length>0);
    }

    supplierSelect.addEventListener('change', ()=>{
        const anyChecked = document.querySelectorAll('.pr-checkbox:checked').length>0;
        submitBtn.disabled = !(supplierSelect.value && anyChecked);
    });
    
    // payment type toggle
    const paymentType = document.getElementById('paymentType');
    const paymentTermWrap = document.getElementById('paymentTermWrap');
    const paymentTerm = document.getElementById('paymentTerm');
    function togglePaymentTerm(){
        if (!paymentType) return;
        if (paymentType.value === 'T/T AFTER'){
            paymentTermWrap.style.display = 'block';
            paymentTerm.required = true;
        } else {
            paymentTermWrap.style.display = 'none';
            paymentTerm.required = false;
            paymentTerm.value = '';
        }
    }
    if (paymentType) paymentType.addEventListener('change', togglePaymentTerm);
    togglePaymentTerm();
});
</script>

@endsection

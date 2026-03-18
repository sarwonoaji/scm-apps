<?php

namespace App\Http\Controllers\Purchasing;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PoHeader;
use App\Models\PoItem;
use App\Models\PrHeader;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use App\Helpers\AuditHelper;

class PoController extends Controller
{
    public function index(Request $request)
    {
        $query = PoHeader::where('is_deleted', false)->orderBy('created_at', 'desc');
        $pos = $query->paginate(10);
        return view('purchasing.po.index', compact('pos'));
    }

    private function generatePoNo()
    {
        $prefix = 'PO-' . date('Ymd');
        $last = PoHeader::where('po_no', 'like', $prefix . '%')->orderBy('po_no', 'desc')->first();
        if (! $last) {
            $seq = 1;
        } else {
            $parts = explode('-', $last->po_no);
            $lastSeq = intval(end($parts));
            $seq = $lastSeq + 1;
        }
        return $prefix . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    public function create()
    {
        // view will fetch divisions via loader and call loaderPrs endpoint
        return view('purchasing.po.create');
    }

    public function loaderPrs(Request $request)
    {
        $request->validate(['division_id' => 'required|integer']);
        $divisionId = $request->division_id;

        // Only include PRs that are posted and approved by purchasing
        $prs = PrHeader::where('is_deleted', false)
            ->where('division_id', $divisionId)
            ->where('is_posted', true)
            ->where('isapprovedpurchasing', true)
            ->where(function($q){ $q->whereNull('is_in_po')->orWhere('is_in_po', false); })
            ->get(['id','pr_no','date','division_id','division_name','remark']);

        return response()->json($prs);
    }

    public function loaderPrItems(Request $request)
    {
        $request->validate(['pr_id' => 'required|integer']);
        $pr = PrHeader::with('items')->find($request->pr_id);
        if (! $pr) return response()->json([], 404);
        return response()->json($pr->items);
    }

    public function loaderSuppliers()
    {
        $suppliers = Supplier::where('is_deleted', false)->get(['id','code','nama']);
        return response()->json($suppliers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'po_no' => 'nullable|string|max:100|unique:po_headers,po_no',
            'date' => 'nullable|date',
            'division_id' => 'required|integer',
            'supplier_id' => 'required|integer',
            'pr_ids' => 'required|array|min:1',
            'pr_ids.*' => 'integer',
            'items' => 'required|array|min:1',
            'items.*.pr_id' => 'required|integer',
            'items.*.product_id' => 'nullable|integer',
            'items.*.quantity' => 'required|numeric',
            'items.*.unit_price' => 'nullable|numeric',
            'shipping_bearer' => 'required|string|in:penjual,pembeli',
            'payment_type' => ['required','string'],
            'payment_term' => 'nullable|string|max:100',
        ]);

        DB::transaction(function() use ($request) {
            $poData = [
                'po_no' => $request->po_no ?: $this->generatePoNo(),
                'date' => $request->date,
                'division_id' => $request->division_id,
                'division_name' => null,
                'pr_ids' => $request->pr_ids,
                'supplier_id' => $request->supplier_id,
                'shipping_bearer' => $request->shipping_bearer,
                'payment_type' => $request->payment_type,
                'payment_term' => $request->payment_term,
                'supplier_name' => null,
                'remark' => $request->remark,
                'total_amount' => 0,
                'is_deleted' => false,
            ];

            // fill division name
            if ($request->division_id) {
                $div = DB::table('divisions')->where('id', $request->division_id)->first();
                if ($div) $poData['division_name'] = $div->name ?? $div->nama ?? null;
            }

            // fill supplier name
            $supplier = Supplier::find($request->supplier_id);
            if ($supplier) $poData['supplier_name'] = $supplier->nama ?? $supplier->name ?? null;

            $poData = AuditHelper::addAuditFields($poData, 'create');

            $po = PoHeader::create($poData);

            $total = 0;

            // create items from submitted items (quantities can be adjusted)
            foreach ($request->items as $it) {
                $qty = $it['quantity'] ?? 0;
                $unitPrice = $it['unit_price'] ?? 0;
                $itemTotal = $qty * $unitPrice;

                $itemData = [
                    'po_id' => $po->id,
                    'pr_id' => $it['pr_id'] ?? null,
                    'product_id' => $it['product_id'] ?? null,
                    'product_code' => $it['product_code'] ?? null,
                    'product_name' => $it['product_name'] ?? null,
                    'quantity' => $qty,
                    'unit_id' => $it['unit_id'] ?? null,
                    'unit_name' => $it['unit_name'] ?? null,
                    'currency_id' => $it['currency_id'] ?? null,
                    'currency_name' => $it['currency_name'] ?? null,
                    'currency_code' => $it['currency_code'] ?? null,
                    'currency_symbol' => $it['currency_symbol'] ?? null,
                    'currency_rate' => $it['currency_rate'] ?? 1,
                    'unit_price' => $unitPrice,
                    'total_price' => $itemTotal,
                    'remark' => $it['remark'] ?? null,
                ];

                PoItem::create($itemData);
                $total += $itemTotal;
            }

            // mark PRs as included in PO
            $prIds = array_unique($request->pr_ids);
            PrHeader::whereIn('id', $prIds)->update(AuditHelper::addAuditFields(['is_in_po' => true], 'update'));

            $po->update(AuditHelper::addAuditFields(['total_amount' => $total], 'update'));
        });

        return redirect()->route('po.index')->with('success', 'PO created successfully.');
    }

    public function show($id)
    {
        $po = PoHeader::with('items')->findOrFail($id);
        return view('purchasing.po.show', compact('po'));
    }

    public function edit($id)
    {
        $po = PoHeader::with('items')->findOrFail($id);
        $suppliers = Supplier::where('is_deleted', false)->get(['id','code','nama']);
        return view('purchasing.po.edit', compact('po','suppliers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'nullable|date',
            'supplier_id' => 'required|integer',
            'shipping_bearer' => 'required|string|in:penjual,pembeli',
            'payment_type' => ['required','string'],
            'payment_term' => 'nullable|string|max:100',
            'remark' => 'nullable|string',
        ]);

        DB::transaction(function() use ($request, $id) {
            $po = PoHeader::findOrFail($id);

            $data = [
                'date' => $request->date,
                'supplier_id' => $request->supplier_id,
                'supplier_name' => null,
                'shipping_bearer' => $request->shipping_bearer,
                'payment_type' => $request->payment_type,
                'payment_term' => $request->payment_term,
                'remark' => $request->remark,
            ];

            $supplier = Supplier::find($request->supplier_id);
            if ($supplier) $data['supplier_name'] = $supplier->nama ?? $supplier->name ?? null;

            $data = AuditHelper::addAuditFields($data, 'update');
            $po->update($data);
        });

        return redirect()->route('po.index')->with('success', 'PO updated successfully.');
    }

    public function destroy($id)
    {
        $po = PoHeader::findOrFail($id);
        $data = AuditHelper::addAuditFields([], 'delete');
        $po->update($data);
        return redirect()->route('po.index')->with('success', 'PO deleted.');
    }
}

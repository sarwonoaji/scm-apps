<?php

namespace App\Http\Controllers\Purchasing;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PrHeader;
use App\Models\PrItem;
use App\Models\Division;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Helpers\AuditHelper;

class PrController extends Controller
{
    public function index(Request $request)
    {
        $query = PrHeader::where('is_deleted', false)->orderBy('created_at', 'desc');

        if ($request->has('search') && !empty($request->search)) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('pr_no', 'like', "%$s%")
                  ->orWhere('division_name', 'like', "%$s%")
                  ->orWhere('category_name', 'like', "%$s%");
            });
        }

        $prs = $query->paginate(10);
        return view('purchasing.pr.index', compact('prs'));
    }

    public function create()
    {
        return view('purchasing.pr.create');
    }

    private function generatePrNo()
    {
        $prefix = 'PR-' . date('Ymd');

        $last = PrHeader::where('pr_no', 'like', $prefix . '%')
            ->orderBy('pr_no', 'desc')
            ->first();

        if (! $last) {
            $seq = 1;
        } else {
            $parts = explode('-', $last->pr_no);
            $lastSeq = intval(end($parts));
            $seq = $lastSeq + 1;
        }

        return $prefix . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    public function store(Request $request)
    {
        $request->validate([
            'pr_no' => 'nullable|string|max:100|unique:pr_headers,pr_no',
            'date' => 'nullable|date',
            'request_date' => 'nullable|date',
            'division_id' => 'nullable|integer',
            'category_id' => 'nullable|integer',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|integer',
            'items.*.quantity' => 'required|numeric',
        ]);

        DB::transaction(function () use ($request) {
            $data = [
                'pr_no' => $request->pr_no ?: $this->generatePrNo(),
                'date' => $request->date,
                'request_date' => $request->request_date,
                'division_id' => $request->division_id,
                'division_name' => null,
                'category_id' => $request->category_id,
                'category_name' => null,
                'remark' => $request->remark,
                'is_deleted' => false,
            ];

            if ($request->division_id) {
                $div = Division::find($request->division_id);
                if ($div) $data['division_name'] = $div->name;
            }
            if ($request->category_id) {
                $cat = Category::find($request->category_id);
                if ($cat) $data['category_name'] = $cat->name;
            }

            $data = AuditHelper::addAuditFields($data, 'create');

            $pr = PrHeader::create($data);

            foreach ($request->items as $item) {
                $itemData = [
                    'pr_id' => $pr->id,
                    'product_id' => $item['product_id'] ?? null,
                    'product_code' => $item['product_code'] ?? null,
                    'product_name' => $item['product_name'] ?? null,
                    'quantity' => $item['quantity'] ?? 0,
                    'unit_id' => $item['unit_id'] ?? null,
                    'unit_name' => $item['unit_name'] ?? null,
                    'currency_id' => $item['currency_id'] ?? null,
                    'currency_name' => $item['currency_name'] ?? null,
                    'currency_code' => $item['currency_code'] ?? null,
                    'currency_symbol' => $item['currency_symbol'] ?? null,
                    'currency_rate' => $item['currency_rate'] ?? 1,
                    'product_price' => $item['product_price'] ?? 0,
                    'remark' => $item['remark'] ?? null,
                ];

                PrItem::create($itemData);
            }
        });

        return redirect()->route('pr.create')->with('success', 'PR created successfully.');
    }

    public function show($id)
    {
        $pr = PrHeader::with('items')->findOrFail($id);
        return view('purchasing.pr.show', compact('pr'));
    }

    public function edit($id)
    {
        $pr = PrHeader::with('items')->findOrFail($id);
        $products = Product::where('is_deleted', false)->get([
            'id','code','name','unit_id','unit_name','currency_id','currency_name','currency_code','currency_symbol','currency_rate','price'
        ]);

        return view('purchasing.pr.edit', compact('pr','products'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pr_no' => 'required|string|max:100|unique:pr_headers,pr_no,' . $id,
            'date' => 'nullable|date',
            'request_date' => 'nullable|date',
            'division_id' => 'nullable|integer',
            'category_id' => 'nullable|integer',
            'items' => 'required|array|min:1',
            'items.*.quantity' => 'required|numeric',
        ]);

        DB::transaction(function() use ($request, $id) {
            $pr = PrHeader::findOrFail($id);

            $data = [
                'pr_no' => $request->pr_no,
                'date' => $request->date,
                'request_date' => $request->request_date,
                'division_id' => $request->division_id,
                'division_name' => null,
                'category_id' => $request->category_id,
                'category_name' => null,
                'remark' => $request->remark,
            ];

            if ($request->division_id) {
                $div = Division::find($request->division_id);
                if ($div) $data['division_name'] = $div->name;
            }
            if ($request->category_id) {
                $cat = Category::find($request->category_id);
                if ($cat) $data['category_name'] = $cat->name;
            }

            $data = AuditHelper::addAuditFields($data, 'update');
            $pr->update($data);

            // simple approach: remove existing items and recreate
            PrItem::where('pr_id', $pr->id)->delete();

            foreach ($request->items as $item) {
                $itemData = [
                    'pr_id' => $pr->id,
                    'product_id' => $item['product_id'] ?? null,
                    'product_code' => $item['product_code'] ?? null,
                    'product_name' => $item['product_name'] ?? null,
                    'quantity' => $item['quantity'] ?? 0,
                    'unit_id' => $item['unit_id'] ?? null,
                    'unit_name' => $item['unit_name'] ?? null,
                    'currency_id' => $item['currency_id'] ?? null,
                    'currency_name' => $item['currency_name'] ?? null,
                    'currency_code' => $item['currency_code'] ?? null,
                    'currency_symbol' => $item['currency_symbol'] ?? null,
                    'currency_rate' => $item['currency_rate'] ?? 1,
                    'product_price' => $item['product_price'] ?? 0,
                    'remark' => $item['remark'] ?? null,
                ];
                PrItem::create($itemData);
            }
        });

        return redirect()->route('pr.index')->with('success', 'PR updated successfully.');
    }

    // Loaders
    public function loaderDivisions()
    {
        $divisions = Division::where('is_deleted', false)->get(['id', 'code', 'name']);
        return response()->json($divisions);
    }

    public function loaderCategories()
    {
        $categories = Category::where('is_deleted', false)->get(['id', 'code', 'name']);
        return response()->json($categories);
    }

    public function loaderProducts()
    {
        $products = Product::where('is_deleted', false)->get([
            'id', 'code', 'name', 'unit_id', 'unit_name', 'currency_id', 'currency_name', 'currency_code', 'currency_symbol', 'currency_rate', 'price'
        ]);
        return response()->json($products);
    }

    public function posting(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer'
        ]);

        $ids = $request->ids;

        $prs = PrHeader::whereIn('id', $ids)->get();
        foreach ($prs as $pr) {
            $data = AuditHelper::addAuditFields(['is_posted' => true], 'update');
            $pr->update($data);
        }

        return response()->json(['success' => true]);
    }

    // Supervisor approval listing
    public function supervisorIndex(Request $request)
    {
        $query = PrHeader::where('is_deleted', false)
            ->where('is_posted', true)
            ->where('isapprovedsupervisor', false)
            ->orderBy('created_at', 'desc');

        $prs = $query->paginate(10);
        return view('purchasing.pr.approval_supervisor', compact('prs'));
    }

    public function supervisorApprove(Request $request, $id)
    {
        $pr = PrHeader::findOrFail($id);
        $data = [
            'isapprovedsupervisor' => true,
            'approvedsupervisor_by' => null,
            'approvedsupervisor_by_name' => Auth::user()?->name,
            'approvedsupervisor_date' => now(),
        ];
        $data = AuditHelper::addAuditFields($data, 'update');
        $pr->update($data);

        return redirect()->route('pr.approval.supervisor')->with('success', 'PR approved by supervisor.');
    }

    public function supervisorShow($id)
    {
        $pr = PrHeader::with('items')->findOrFail($id);
        return view('purchasing.pr.approval_supervisor_show', compact('pr'));
    }

    public function supervisorReject(Request $request, $id)
    {
        $request->validate(['reject_reason' => 'required|string|max:2000']);
        $pr = PrHeader::findOrFail($id);
        $data = [
            'isapprovedsupervisor' => false,
            'approvedsupervisor_by' => null,
            'approvedsupervisor_date' => null,
            'approvedsupervisor_by_name' => null,
            'supervisor_rejected_by' => null,
            'supervisor_rejected_by_name' => Auth::user()?->name,
            'supervisor_rejected_date' => now(),
            'supervisor_reject_reason' => $request->input('reject_reason'),
        ];
        $data = AuditHelper::addAuditFields($data, 'update');
        $pr->update($data);

        return redirect()->route('pr.approval.supervisor')->with('success', 'PR rejected by supervisor.');
    }

    // Purchasing approval listing
    public function purchasingIndex(Request $request)
    {
        $query = PrHeader::where('is_deleted', false)
            ->where('is_posted', true)
            ->where('isapprovedsupervisor', true)
            ->where('isapprovedpurchasing', false)
            ->orderBy('created_at', 'desc');

        $prs = $query->paginate(10);
        return view('purchasing.pr.approval_purchasing', compact('prs'));
    }

    public function purchasingApprove(Request $request, $id)
    {
        $pr = PrHeader::findOrFail($id);
        $data = [
            'isapprovedpurchasing' => true,
            'approvedpurchasing_by' => null,
            'approvedpurchasing_by_name' => Auth::user()?->name,
            'approvedpurchasing_date' => now(),
        ];
        $data = AuditHelper::addAuditFields($data, 'update');
        $pr->update($data);

        return redirect()->route('pr.approval.purchasing')->with('success', 'PR approved by purchasing.');
    }

    public function purchasingShow($id)
    {
        $pr = PrHeader::with('items')->findOrFail($id);
        return view('purchasing.pr.approval_purchasing_show', compact('pr'));
    }

    public function purchasingReject(Request $request, $id)
    {
        $request->validate(['reject_reason' => 'required|string|max:2000']);
        $pr = PrHeader::findOrFail($id);
        $data = [
            'isapprovedpurchasing' => false,
            'approvedpurchasing_by' => null,
            'approvedpurchasing_by_name' => null,
            'approvedpurchasing_date' => null,
            'purchasing_rejected_by' => null,
            'purchasing_rejected_by_name' => Auth::user()?->name,
            'purchasing_rejected_date' => now(),
            'purchasing_reject_reason' => $request->input('reject_reason'),
        ];
        $data = AuditHelper::addAuditFields($data, 'update');
        $pr->update($data);

        return redirect()->route('pr.approval.purchasing')->with('success', 'PR rejected by purchasing.');
    }

    public function unpost($id)
    {
        $pr = PrHeader::findOrFail($id);
        $data = AuditHelper::addAuditFields(['is_posted' => false], 'update');
        $pr->update($data);

        return response()->json(['success' => true]);
    }
}

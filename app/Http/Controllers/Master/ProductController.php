<?php

namespace App\Http\Controllers\Master;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Unit;
use App\Models\Currencies;
use App\Helpers\AuditHelper;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_deleted', false);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', '%' . $search . '%')
                  ->orWhere('name', 'like', '%' . $search . '%');
            });
        }

        if ($request->ajax()) {
            $products = $query->paginate(10);
            return response()->json([
                'products' => $products->items(),
                'pagination' => $products->links()->toHtml(),
                'total' => $products->total(),
                'from' => $products->firstItem(),
                'to' => $products->lastItem(),
            ]);
        }

        $products = $query->paginate(10);

        return view('master.product.index', compact('products'));
    }

    public function create()
    {
        return view('master.product.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:products,code',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        $data = [
            'code' => $request->code,
            'name' => $request->name,
            'price' => $request->price,
            'active' => $request->has('active') ? (bool)$request->active : true,
            'is_deleted' => false,
        ];

        if ($request->unit_id) {
            $unit = Unit::find($request->unit_id);
            if ($unit) {
                $data['unit_id'] = $unit->id;
                $data['unit_name'] = $unit->name;
            }
        }

        if ($request->currency_id) {
            $cur = Currencies::find($request->currency_id);
            if ($cur) {
                $data['currency_id'] = $cur->id;
                $data['currency_name'] = $cur->name;
                $data['currency_code'] = $cur->code;
                $data['currency_symbol'] = $cur->symbol;
                $data['currency_rate'] = $cur->rate;
            }
        }

        $data = AuditHelper::addAuditFields($data, 'create');

        Product::create($data);

        return redirect()->route('product.index')->with('success', 'Product created successfully.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('master.product.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:products,code,' . $id,
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        $product = Product::findOrFail($id);

        $data = [
            'code' => $request->code,
            'name' => $request->name,
            'price' => $request->price,
            'active' => $request->has('active') ? (bool)$request->active : $product->active,
        ];

        if ($request->unit_id) {
            $unit = Unit::find($request->unit_id);
            if ($unit) {
                $data['unit_id'] = $unit->id;
                $data['unit_name'] = $unit->name;
            }
        }

        if ($request->currency_id) {
            $cur = Currencies::find($request->currency_id);
            if ($cur) {
                $data['currency_id'] = $cur->id;
                $data['currency_name'] = $cur->name;
                $data['currency_code'] = $cur->code;
                $data['currency_symbol'] = $cur->symbol;
                $data['currency_rate'] = $cur->rate;
            }
        }

        $data = AuditHelper::addAuditFields($data, 'update');

        $product->update($data);

        return redirect()->route('product.index')->with('success', 'Product updated successfully.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $data = ['is_deleted' => true];
        $data = AuditHelper::addAuditFields($data, 'delete');
        $product->update($data);

        return redirect()->route('product.index')->with('success', 'Product deleted successfully.');
    }

    // AJAX: toggle active
    public function toggleActive(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->active = $request->has('active') ? (bool)$request->active : !$product->active;
        $data = ['active' => $product->active];
        $data = AuditHelper::addAuditFields($data, 'update');
        $product->update($data);

        return response()->json(['success' => true, 'active' => $product->active]);
    }

    // Loader endpoints
    public function unitLoader()
    {
        $units = Unit::where('is_deleted', false)->get(['id', 'name']);
        return response()->json($units);
    }

    public function currencyLoader()
    {
        $currencies = Currencies::where('is_deleted', false)->get(['id', 'name', 'code', 'symbol', 'rate']);
        return response()->json($currencies);
    }
}

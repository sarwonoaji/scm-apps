<?php

namespace App\Http\Controllers\Master;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Currencies;
use App\Helpers\AuditHelper;

class CurrenciesController extends Controller
{
    public function index(Request $request)
    {
        $query = Currencies::where('is_deleted', false);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        if ($request->ajax()) {
            $currencies = $query->paginate(10);
            return response()->json([
                'currencies' => $currencies->items(),
                'pagination' => $currencies->links()->toHtml(),
                'total' => $currencies->total(),
                'from' => $currencies->firstItem(),
                'to' => $currencies->lastItem(),
            ]);
        }

        $currencies = $query->paginate(10);

        return view('master.mata-uang.index', compact('currencies'));
    }

    public function create()
    {
        return view('master.mata-uang.create');
    }

    public function store(Request $request)
    {
        $request->validate([  
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:Currencies,code',
            'symbol' => 'required|string|max:10',
            'rate' => 'required|numeric',
        ]);

        $data = [
            'name' => $request->name,
            'code' => $request->code,
            'symbol' => $request->symbol,
            'rate' => $request->rate,
            'is_deleted' => false,
        ];

        $data = AuditHelper::addAuditFields($data, 'create');

        Currencies::create($data);

        return redirect()->route('currencies.index')->with('success', 'Currency created successfully.');
    }

    public function show($id)
    {
        $currency = Currencies::findOrFail($id);
        return view('master.mata-uang.show', compact('currency'));
    }

    public function edit($id)
    {
        $currency = Currencies::findOrFail($id);
        return view('master.mata-uang.edit', compact('currency'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:Currencies,code,' . $id,
            'symbol' => 'required|string|max:10',
            'rate' => 'required|numeric',
        ]);

        $currency = Currencies::findOrFail($id);
        $data = [
            'name' => $request->name,
            'code' => $request->code,
            'symbol' => $request->symbol,   
            'rate' => $request->rate,
        ];
           

       $data = AuditHelper::addAuditFields($data, 'update');

        $currency->update($data);

        return redirect()->route('currencies.index')->with('success', 'Currency updated successfully.');
    }

    public function destroy($id)
    {
        $currency = Currencies::findOrFail($id);
        $data = [
            'is_deleted' => true,
        ];

        $data = AuditHelper::addAuditFields($data, 'delete');
        $currency->update($data);

        return redirect()->route('currencies.index')->with('success', 'Currency deleted successfully.');
    }
}

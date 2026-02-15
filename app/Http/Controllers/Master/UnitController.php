<?php

namespace App\Http\Controllers\Master;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Helpers\AuditHelper;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::where('is_deleted', false);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        if ($request->ajax()) {
            $units = $query->paginate(10);
            return response()->json([
                'units' => $units->items(),
                'pagination' => $units->links()->toHtml(),
                'total' => $units->total(),
                'from' => $units->firstItem(),
                'to' => $units->lastItem(),
            ]);
        }

        $units = $query->paginate(10);

        return view('master.satuan.index', compact('units'));
    }

    public function create()
    {
        return view('master.satuan.create');
    }

    public function store(Request $request)
    {
        $request->validate([  
            'name' => 'required|string|max:255',
        ]);

        $data = [
            'name' => $request->name,
            'is_deleted' => false,
        ];

        $data = AuditHelper::addAuditFields($data, 'create');

        Unit::create($data);

        return redirect()->route('unit.index')->with('success', 'Unit created successfully.');
    }

    public function show($id)
    {
        $unit = Unit::findOrFail($id);
        return view('master.satuan.show', compact('unit'));
    }

    public function edit($id)
    {
        $unit = Unit::findOrFail($id);
        return view('master.satuan.edit', compact('unit'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $unit = Unit::findOrFail($id);
        $data = [
            'name' => $request->name,
        ];
           

       $data = AuditHelper::addAuditFields($data, 'update');

        $unit->update($data);

        return redirect()->route('unit.index')->with('success', 'Unit updated successfully.');
    }

    public function destroy($id)
    {
        $unit = Unit::findOrFail($id);
        $data = [
            'is_deleted' => true,
        ];

        $data = AuditHelper::addAuditFields($data, 'delete');
        $unit->update($data);

        return redirect()->route('unit.index')->with('success', 'Unit deleted successfully.');
    }
}

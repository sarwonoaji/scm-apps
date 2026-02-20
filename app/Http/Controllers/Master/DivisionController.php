<?php

namespace App\Http\Controllers\Master;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Helpers\AuditHelper;

class DivisionController extends Controller
{
    public function index(Request $request)
    {
        $query = Division::where('is_deleted', false);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', '%' . $search . '%')
                  ->orWhere('name', 'like', '%' . $search . '%');
            });
        }

        if ($request->ajax()) {
            $items = $query->paginate(10);
            return response()->json([
                'divisions' => $items->items(),
                'pagination' => $items->links()->toHtml(),
                'total' => $items->total(),
                'from' => $items->firstItem(),
                'to' => $items->lastItem(),
            ]);
        }

        $divisions = $query->paginate(10);
        return view('master.division.index', compact('divisions'));
    }

    public function create()
    {
        return view('master.division.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:divisions,code',
            'name' => 'required|string|max:255',
        ]);

        $data = [
            'code' => $request->code,
            'name' => $request->name,
            'is_deleted' => false,
        ];

        $data = AuditHelper::addAuditFields($data, 'create');
        Division::create($data);

        return redirect()->route('division.index')->with('success', 'Division created successfully.');
    }

    public function edit($id)
    {
        $division = Division::findOrFail($id);
        return view('master.division.edit', compact('division'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:divisions,code,' . $id,
            'name' => 'required|string|max:255',
        ]);

        $division = Division::findOrFail($id);
        $data = [
            'code' => $request->code,
            'name' => $request->name,
        ];

        $data = AuditHelper::addAuditFields($data, 'update');
        $division->update($data);

        return redirect()->route('division.index')->with('success', 'Division updated successfully.');
    }

    public function destroy($id)
    {
        $division = Division::findOrFail($id);
        $data = ['is_deleted' => true];
        $data = AuditHelper::addAuditFields($data, 'delete');
        $division->update($data);

        return redirect()->route('division.index')->with('success', 'Division deleted successfully.');
    }
}

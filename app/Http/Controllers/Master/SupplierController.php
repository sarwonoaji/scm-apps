<?php

namespace App\Http\Controllers\Master;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Helpers\AuditHelper;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::where('is_deleted', false);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('alamat', 'like', '%' . $search . '%')
                  ->orWhere('pic', 'like', '%' . $search . '%');
            });
        }

        if ($request->ajax()) {
            $suppliers = $query->paginate(10);
            return response()->json([
                'suppliers' => $suppliers->items(),
                'pagination' => $suppliers->links()->toHtml(),
                'total' => $suppliers->total(),
                'from' => $suppliers->firstItem(),
                'to' => $suppliers->lastItem(),
            ]);
        }

        $suppliers = $query->paginate(10);

        return view('master.supplier.index', compact('suppliers'));
    }

    public function create()
    {
        return view('master.supplier.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'pic' => 'required|string|max:255',
            'tanggal_berdiri' => 'nullable|date',
            'status_aktif' => 'boolean',
        ]);

        $data = [
            'code' => $request->code,
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'pic' => $request->pic,
            'tanggal_berdiri' => $request->tanggal_berdiri,
            'status_aktif' => $request->status_aktif ?? true,
            'is_deleted' => false,
        ];

        $data = AuditHelper::addAuditFields($data, 'create');

        Supplier::create($data);

        return redirect()->route('supplier.index')->with('success', 'Supplier created successfully.');
    }

    public function show($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('master.supplier.show', compact('supplier'));
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('master.supplier.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|string|max:50',
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'pic' => 'required|string|max:255',
            'tanggal_berdiri' => 'nullable|date',
            'status_aktif' => 'boolean',
        ]);

        $supplier = Supplier::findOrFail($id);
        $data = [
            'code' => $request->code,
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'pic' => $request->pic,
            'tanggal_berdiri' => $request->tanggal_berdiri,
            'status_aktif' => $request->status_aktif,
        ];

       $data = AuditHelper::addAuditFields($data, 'update');

        $supplier->update($data);

        return redirect()->route('supplier.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $data = [
            'is_deleted' => true,
        ];

        $data = AuditHelper::addAuditFields([], 'delete');
        $supplier->update($data);

        return redirect()->route('supplier.index')->with('success', 'Supplier deleted successfully.');
    }
}

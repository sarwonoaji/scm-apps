<?php

namespace App\Http\Controllers\Master;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Helpers\AuditHelper;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::where('is_deleted', false);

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
                'categories' => $items->items(),
                'pagination' => $items->links()->toHtml(),
                'total' => $items->total(),
                'from' => $items->firstItem(),
                'to' => $items->lastItem(),
            ]);
        }

        $categories = $query->paginate(10);
        return view('master.category.index', compact('categories'));
    }

    public function create()
    {
        return view('master.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:categories,code',
            'name' => 'required|string|max:255',
        ]);

        $data = [
            'code' => $request->code,
            'name' => $request->name,
            'is_deleted' => false,
        ];

        $data = AuditHelper::addAuditFields($data, 'create');

        Category::create($data);

        return redirect()->route('category.index')->with('success', 'Category created successfully.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('master.category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:categories,code,' . $id,
            'name' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $data = [
            'code' => $request->code,
            'name' => $request->name,
        ];

        $data = AuditHelper::addAuditFields($data, 'update');
        $category->update($data);

        return redirect()->route('category.index')->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $data = ['is_deleted' => true];
        $data = AuditHelper::addAuditFields($data, 'delete');
        $category->update($data);

        return redirect()->route('category.index')->with('success', 'Category deleted successfully.');
    }
}

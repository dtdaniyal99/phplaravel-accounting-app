<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Unit;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        
        // Search aur Category Filter query
        $query = Item::with(['category', 'unit']);
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('code', 'like', '%' . $search . '%');
            });
        }

        if ($categoryId && $categoryId != 'all') {
            $query->where('category_id', $categoryId);
        }
        
        $items = $query->orderBy('code', 'asc')->get();
        
        $categories = ItemCategory::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        
        $lastItem = Item::latest()->first();
        $nextCode = 'ITM-' . str_pad(($lastItem ? $lastItem->id + 1 : 1), 4, '0', STR_PAD_LEFT);

        $lastCat = ItemCategory::latest()->first();
        $nextCatCode = 'CAT-' . str_pad(($lastCat ? $lastCat->id + 1 : 1), 3, '0', STR_PAD_LEFT);

        $lastUnit = Unit::latest()->first();
        $nextUnitCode = 'UNT-' . str_pad(($lastUnit ? $lastUnit->id + 1 : 1), 3, '0', STR_PAD_LEFT);

        $editItem = null;
        if ($request->has('edit')) {
            $editItem = Item::find($request->edit);
        }

        return view('items.index', compact('items', 'categories', 'units', 'nextCode', 'nextCatCode', 'nextUnitCode', 'editItem', 'search', 'categoryId'));
    }
        // Quick Add Category
        public function storeCategory(Request $request)
        {
            $request->validate(['name' => 'required|string']);
            ItemCategory::create($request->only('name', 'code'));
            return redirect()->route('items.index')->with('success', 'Category Successfully Add Ho Gai!');
        }
    
        // Quick Add Unit
        public function storeUnit(Request $request)
        {
            $request->validate([
                'name' => 'required|string',
                'short_code' => 'required|string'
            ]);
            Unit::create($request->only('name', 'short_code'));
            return redirect()->route('items.index')->with('success', 'Unit Successfully Add Ho Gai!');
        }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:items,code',
            'name' => 'required|string',
            'category_id' => 'nullable|exists:item_categories,id',
            'unit_id' => 'nullable|exists:units,id',
            'purchase_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'opening_stock' => 'nullable|numeric',
        ]);

        Item::create([
            'code' => $request->code,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'unit_id' => $request->unit_id,
            'purchase_price' => $request->purchase_price,
            'sale_price' => $request->sale_price,
            'opening_stock' => $request->opening_stock ?? 0,
            'reorder_level' => $request->reorder_level ?? 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('items.index')->with('success', 'Item Successfully Add Ho Gaya!');
    }
           // 1. Edit Form Dikhana (Ab ye direct index page par redirect karega)
    public function edit(Item $item)
    {
        return redirect()->route('items.index', ['edit' => $item->id]);
    }
    
        // 2. Update Database
        public function update(Request $request, Item $item)
        {
            $request->validate([
                'name' => 'required|string',
                'category_id' => 'nullable|exists:item_categories,id',
                'unit_id' => 'nullable|exists:units,id',
                'purchase_price' => 'required|numeric',
                'sale_price' => 'required|numeric',
            ]);
    
            $item->update([
                'name' => $request->name,
                'category_id' => $request->category_id,
                'unit_id' => $request->unit_id,
                'purchase_price' => $request->purchase_price,
                'sale_price' => $request->sale_price,
                'opening_stock' => $request->opening_stock ?? 0,
                'reorder_level' => $request->reorder_level ?? 0,
                'is_active' => $request->has('is_active') ? 1 : 0,
            ]);
    
            return redirect()->route('items.index')->with('success', 'Item Updated Successfully!');
        }
    
        // 3. Delete from Database
        public function destroy(Item $item)
        {
            $item->delete();
            return redirect()->route('items.index')->with('success', 'Item Deleted Successfully!');
        }
}
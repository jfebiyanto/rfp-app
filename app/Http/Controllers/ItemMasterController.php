<?php

namespace App\Http\Controllers;

use App\Models\ItemMaster;
use App\Models\VendorMaster;
use Illuminate\Http\Request;

class ItemMasterController extends Controller
{
    public function index()
    {
        $items = ItemMaster::with('preferredVendor')->orderBy('name')->paginate(10);

        return view('item-master.index', compact('items'));
    }

    public function create()
    {
        $vendors = VendorMaster::active()->orderBy('name')->get();

        return view('item-master.create', compact('vendors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_code' => 'required|string|max:50|unique:item_master,item_code',
            'name' => 'required|string|max:255',
            'foreign_name' => 'nullable|string|max:255',
            'item_group' => 'required|in:Spareparts,Fluids,Services,Engines',
            'inventory_item' => 'boolean',
            'unit_of_measure' => 'required|string|max:50',
            'part_number' => 'nullable|string|max:255',
            'preferred_vendor_id' => 'nullable|exists:vendor_master,id',
        ]);

        $validated['inventory_item'] = $request->boolean('inventory_item');

        ItemMaster::create($validated);

        return redirect()->route('item-master.index')
            ->with('success', 'Item created successfully.');
    }

    public function edit(ItemMaster $itemMaster)
    {
        $vendors = VendorMaster::active()->orderBy('name')->get();

        return view('item-master.edit', compact('itemMaster', 'vendors'));
    }

    public function update(Request $request, ItemMaster $itemMaster)
    {
        $validated = $request->validate([
            'item_code' => 'required|string|max:50|unique:item_master,item_code,' . $itemMaster->id,
            'name' => 'required|string|max:255',
            'foreign_name' => 'nullable|string|max:255',
            'item_group' => 'required|in:Spareparts,Fluids,Services,Engines',
            'inventory_item' => 'boolean',
            'unit_of_measure' => 'required|string|max:50',
            'part_number' => 'nullable|string|max:255',
            'preferred_vendor_id' => 'nullable|exists:vendor_master,id',
            'is_active' => 'boolean',
        ]);

        $validated['inventory_item'] = $request->boolean('inventory_item');
        $validated['is_active'] = $request->boolean('is_active');

        $itemMaster->update($validated);

        return redirect()->route('item-master.index')
            ->with('success', 'Item updated successfully.');
    }

    public function show(ItemMaster $itemMaster)
    {
        $itemMaster->load('preferredVendor');

        return view('item-master.show', compact('itemMaster'));
    }
}

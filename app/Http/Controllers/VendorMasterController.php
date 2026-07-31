<?php

namespace App\Http\Controllers;

use App\Models\VendorMaster;
use Illuminate\Http\Request;

class VendorMasterController extends Controller
{
    public function index()
    {
        $vendors = VendorMaster::orderBy('name')->paginate(10);

        return view('vendor-master.index', compact('vendors'));
    }

    public function create()
    {
        return view('vendor-master.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_code' => 'required|string|max:50|unique:vendor_master,vendor_code',
            'name' => 'required|string|max:255',
            'group' => 'required|in:General,Sparepart,Services',
            'currency' => 'required|string|max:10',
            'address' => 'nullable|string',
            'liable_to_vat' => 'boolean',
            'tax_number' => 'nullable|string|max:50',
            'contact_person_name' => 'nullable|string|max:255',
            'contact_person_title' => 'nullable|string|max:255',
        ]);

        $validated['liable_to_vat'] = $request->boolean('liable_to_vat');

        VendorMaster::create($validated);

        return redirect()->route('vendor-master.index')
            ->with('success', 'Vendor created successfully.');
    }

    public function edit(VendorMaster $vendorMaster)
    {
        return view('vendor-master.edit', compact('vendorMaster'));
    }

    public function update(Request $request, VendorMaster $vendorMaster)
    {
        $validated = $request->validate([
            'vendor_code' => 'required|string|max:50|unique:vendor_master,vendor_code,' . $vendorMaster->id,
            'name' => 'required|string|max:255',
            'group' => 'required|in:General,Sparepart,Services',
            'currency' => 'required|string|max:10',
            'address' => 'nullable|string',
            'liable_to_vat' => 'boolean',
            'tax_number' => 'nullable|string|max:50',
            'contact_person_name' => 'nullable|string|max:255',
            'contact_person_title' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['liable_to_vat'] = $request->boolean('liable_to_vat');
        $validated['is_active'] = $request->boolean('is_active');

        $vendorMaster->update($validated);

        return redirect()->route('vendor-master.index')
            ->with('success', 'Vendor updated successfully.');
    }

    public function show(VendorMaster $vendorMaster)
    {
        return view('vendor-master.show', compact('vendorMaster'));
    }
}

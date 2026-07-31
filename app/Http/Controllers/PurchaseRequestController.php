<?php

namespace App\Http\Controllers;

use App\Models\ItemMaster;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\VendorMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseRequestController extends Controller
{
    public function index()
    {
        $purchaseRequests = PurchaseRequest::with('creator', 'approver', 'items')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('purchase-requests.index', compact('purchaseRequests'));
    }

    public function create()
    {
        $items = ItemMaster::active()->orderBy('name')->get();
        $vendors = VendorMaster::active()->orderBy('name')->get();

        return view('purchase-requests.create', compact('items', 'vendors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'requester' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'urgency_level' => 'required|in:Low,Moderate,High,Critical',
            'request_date' => 'required|date',
            'required_date' => 'required|date|after_or_equal:request_date',
            'items' => 'required|array|min:1',
            'items.*.item_master_id' => 'nullable|exists:item_master,id',
            'items.*.vendor_id' => 'nullable|exists:vendor_master,id',
            'items.*.part_number' => 'required|string|max:255',
            'items.*.part_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.info_price' => 'nullable|numeric|min:0',
            'items.*.preferred_vendor' => 'nullable|string|max:255',
            'items.*.sub_total' => 'nullable|numeric|min:0',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['status'] = 'pending';

        $items = $validated['items'];
        unset($validated['items']);

        $purchaseRequest = PurchaseRequest::create($validated);

        foreach ($items as $item) {
            $item['purchase_request_id'] = $purchaseRequest->id;
            PurchaseRequestItem::create($item);
        }

        return redirect()->route('purchase-requests.index')
            ->with('success', 'Purchase request created successfully.');
    }

    public function show(PurchaseRequest $purchaseRequest)
    {
        $purchaseRequest->load('creator', 'approver', 'items');

        return view('purchase-requests.show', compact('purchaseRequest'));
    }

    public function edit(PurchaseRequest $purchaseRequest)
    {
        if ($purchaseRequest->status !== 'pending') {
            return redirect()->route('purchase-requests.index')
                ->with('error', 'Can only edit pending requests.');
        }

        $purchaseRequest->load('items');
        $items = ItemMaster::active()->orderBy('name')->get();
        $vendors = VendorMaster::active()->orderBy('name')->get();

        return view('purchase-requests.edit', compact('purchaseRequest', 'items', 'vendors'));
    }

    public function update(Request $request, PurchaseRequest $purchaseRequest)
    {
        if ($purchaseRequest->status !== 'pending') {
            return redirect()->route('purchase-requests.index')
                ->with('error', 'Can only edit pending requests.');
        }

        $validated = $request->validate([
            'requester' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'urgency_level' => 'required|in:Low,Moderate,High,Critical',
            'request_date' => 'required|date',
            'required_date' => 'required|date|after_or_equal:request_date',
            'items' => 'required|array|min:1',
            'items.*.item_master_id' => 'nullable|exists:item_master,id',
            'items.*.vendor_id' => 'nullable|exists:vendor_master,id',
            'items.*.part_number' => 'required|string|max:255',
            'items.*.part_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.info_price' => 'nullable|numeric|min:0',
            'items.*.preferred_vendor' => 'nullable|string|max:255',
            'items.*.sub_total' => 'nullable|numeric|min:0',
        ]);

        $items = $validated['items'];
        unset($validated['items']);

        $purchaseRequest->update($validated);

        // Delete old items and create new ones
        $purchaseRequest->items()->delete();
        foreach ($items as $item) {
            $item['purchase_request_id'] = $purchaseRequest->id;
            PurchaseRequestItem::create($item);
        }

        return redirect()->route('purchase-requests.index')
            ->with('success', 'Purchase request updated successfully.');
    }

    public function approve(Request $request, PurchaseRequest $purchaseRequest)
    {
        if (!Auth::user()->is_admin) {
            return redirect()->route('purchase-requests.index')
                ->with('error', 'Only administrators can approve requests.');
        }

        if ($purchaseRequest->status !== 'pending') {
            return redirect()->route('purchase-requests.index')
                ->with('error', 'Request has already been processed.');
        }

        $purchaseRequest->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
        ]);

        return redirect()->route('purchase-requests.index')
            ->with('success', 'Purchase request approved successfully.');
    }

    public function reject(Request $request, PurchaseRequest $purchaseRequest)
    {
        if (!Auth::user()->is_admin) {
            return redirect()->route('purchase-requests.index')
                ->with('error', 'Only administrators can reject requests.');
        }

        if ($purchaseRequest->status !== 'pending') {
            return redirect()->route('purchase-requests.index')
                ->with('error', 'Request has already been processed.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $purchaseRequest->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return redirect()->route('purchase-requests.index')
            ->with('success', 'Purchase request rejected.');
    }

    public function destroy(PurchaseRequest $purchaseRequest)
    {
        if (!Auth::user()->is_admin) {
            return redirect()->route('purchase-requests.index')
                ->with('error', 'Only administrators can delete requests.');
        }

        $purchaseRequest->delete();

        return redirect()->route('purchase-requests.index')
            ->with('success', 'Purchase request deleted successfully.');
    }
}

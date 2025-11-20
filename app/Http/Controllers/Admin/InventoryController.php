<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryItem::with(['creator', 'updater']);

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by stock status
        if ($request->filled('stock_status')) {
            match ($request->stock_status) {
                'low' => $query->lowStock(),
                'out' => $query->where('quantity_in_stock', 0),
                'expiring' => $query->expiringSoon(),
                'expired' => $query->expired(),
                default => null,
            };
        }

        // Search by name or brand
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('generic_name', 'like', "%{$search}%");
            });
        }

        // Active items by default
        if (! $request->has('show_inactive')) {
            $query->active();
        }

        $items = $query->latest()->paginate(20);

        // Get counts for filters
        $counts = [
            'low_stock' => InventoryItem::active()->lowStock()->count(),
            'expiring_soon' => InventoryItem::active()->expiringSoon()->count(),
            'expired' => InventoryItem::active()->expired()->count(),
            'out_of_stock' => InventoryItem::active()->where('quantity_in_stock', 0)->count(),
        ];

        return view('admin.inventory.index', compact('items', 'counts'));
    }

    public function create()
    {
        return view('admin.inventory.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:medicine,vitamin,vaccine',
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'generic_name' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'dosage_form' => 'nullable|string|max:255',
            'strength' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'quantity_in_stock' => 'required|integer|min:0',
            'minimum_stock_level' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'batch_number' => 'nullable|string|max:255',
            'manufacture_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:manufacture_date',
            'unit_cost' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'supplier_name' => 'nullable|string|max:255',
            'supplier_contact' => 'nullable|string|max:255',
            'storage_location' => 'nullable|string|max:255',
            'storage_requirements' => 'nullable|string',
            'handling_instructions' => 'nullable|string',
            'is_active' => 'boolean',
            'requires_prescription' => 'boolean',
            'is_controlled_substance' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        $item = InventoryItem::create($validated);

        // Record initial stock movement
        if ($item->quantity_in_stock > 0) {
            $item->movements()->create([
                'type' => 'in',
                'quantity' => $item->quantity_in_stock,
                'quantity_before' => 0,
                'quantity_after' => $item->quantity_in_stock,
                'reason' => 'Initial stock',
                'unit_cost' => $item->unit_cost,
                'total_cost' => $item->unit_cost * $item->quantity_in_stock,
                'transaction_date' => now(),
                'performed_by' => Auth::id(),
            ]);
        }

        return redirect()->route('admin.inventory.index')
            ->with('success', 'Inventory item created successfully.');
    }

    public function show(InventoryItem $inventoryItem)
    {
        $inventoryItem->load(['creator', 'updater', 'movements.performer']);

        $movements = $inventoryItem->movements()
            ->with('performer')
            ->latest('transaction_date')
            ->paginate(10);

        return view('admin.inventory.show', compact('inventoryItem', 'movements'));
    }

    public function edit(InventoryItem $inventoryItem)
    {
        return view('admin.inventory.edit', compact('inventoryItem'));
    }

    public function update(Request $request, InventoryItem $inventoryItem)
    {
        $validated = $request->validate([
            'type' => 'required|in:medicine,vitamin,vaccine',
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'generic_name' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'dosage_form' => 'nullable|string|max:255',
            'strength' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'minimum_stock_level' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'batch_number' => 'nullable|string|max:255',
            'manufacture_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:manufacture_date',
            'unit_cost' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'supplier_name' => 'nullable|string|max:255',
            'supplier_contact' => 'nullable|string|max:255',
            'storage_location' => 'nullable|string|max:255',
            'storage_requirements' => 'nullable|string',
            'handling_instructions' => 'nullable|string',
            'is_active' => 'boolean',
            'requires_prescription' => 'boolean',
            'is_controlled_substance' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::id();

        $inventoryItem->update($validated);

        return redirect()->route('admin.inventory.show', $inventoryItem)
            ->with('success', 'Inventory item updated successfully.');
    }

    public function destroy(InventoryItem $inventoryItem)
    {
        $inventoryItem->delete();

        return redirect()->route('admin.inventory.index')
            ->with('success', 'Inventory item deleted successfully.');
    }

    public function adjustStock(Request $request, InventoryItem $inventoryItem)
    {
        $validated = $request->validate([
            'adjustment_type' => 'required|in:set,add,remove',
            'quantity' => 'required|integer|min:0',
            'reason' => 'required|string|max:500',
        ]);

        $user = Auth::user();

        match ($validated['adjustment_type']) {
            'set' => $inventoryItem->adjustStock($validated['quantity'], $user, $validated['reason']),
            'add' => $inventoryItem->addStock($validated['quantity'], $user, $validated['reason']),
            'remove' => $inventoryItem->removeStock($validated['quantity'], $user, $validated['reason']),
        };

        return back()->with('success', 'Stock adjusted successfully.');
    }

    public function markExpired(Request $request, InventoryItem $inventoryItem)
    {
        $validated = $request->validate([
            'quantity' => 'nullable|integer|min:1|max:'.$inventoryItem->quantity_in_stock,
        ]);

        $inventoryItem->markAsExpired(
            Auth::user(),
            $validated['quantity'] ?? null
        );

        return back()->with('success', 'Item marked as expired and stock adjusted.');
    }

    public function markDamaged(Request $request, InventoryItem $inventoryItem)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:'.$inventoryItem->quantity_in_stock,
            'reason' => 'required|string|max:500',
        ]);

        $inventoryItem->markAsDamaged(
            $validated['quantity'],
            Auth::user(),
            $validated['reason']
        );

        return back()->with('success', 'Item marked as damaged and stock adjusted.');
    }

    public function movements(InventoryItem $inventoryItem)
    {
        $movements = $inventoryItem->movements()
            ->with(['performer', 'reference'])
            ->latest('transaction_date')
            ->paginate(20);

        return view('admin.inventory.movements', compact('inventoryItem', 'movements'));
    }

    public function lowStock()
    {
        $items = InventoryItem::with(['creator', 'updater'])
            ->active()
            ->lowStock()
            ->latest()
            ->paginate(20);

        return view('admin.inventory.low-stock', compact('items'));
    }

    public function expiring()
    {
        $items = InventoryItem::with(['creator', 'updater'])
            ->active()
            ->expiringSoon()
            ->orderBy('expiry_date')
            ->paginate(20);

        return view('admin.inventory.expiring', compact('items'));
    }

    public function trashed()
    {
        $items = InventoryItem::onlyTrashed()
            ->with(['creator', 'updater'])
            ->latest('deleted_at')
            ->paginate(20);

        return view('admin.inventory.trashed', compact('items'));
    }

    public function restore($id)
    {
        $item = InventoryItem::onlyTrashed()->findOrFail($id);
        $item->restore();

        return redirect()
            ->route('admin.inventory.trashed')
            ->with('success', "{$item->name} has been restored successfully.");
    }

    public function forceDelete($id)
    {
        $item = InventoryItem::onlyTrashed()->findOrFail($id);
        $itemName = $item->name;
        $item->forceDelete();

        return redirect()
            ->route('admin.inventory.trashed')
            ->with('success', "{$itemName} has been permanently deleted.");
    }
}

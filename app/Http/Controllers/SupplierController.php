<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\SupplierPayment;

class SupplierController extends Controller
{
        /**
     * Display a listing of all active suppliers, with optional search.
     */
    public function index(Request $request)
    {
        $query = Supplier::query();

        // ✅ Apply search filter if provided
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('company', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('contact', 'like', "%{$search}%");
            });
        }

        // ✅ Order and paginate results
        $suppliers = $query->orderBy('name')->paginate(20);

        // ✅ Keep search term in pagination links
        $suppliers->appends($request->only('search'));

        return view('suppliers.index', compact('suppliers'));
    }

    /**
     * Display a listing of soft-deleted suppliers (trash).
     */
    public function trash()
    {
        $suppliers = Supplier::onlyTrashed()->orderBy('name')->paginate(20);
        return view('suppliers.trash', compact('suppliers'));
    }

    /**
     * Show the form for creating a new supplier.
     */
    public function create()
    {
        return view('suppliers.create');
    }

    /**
     * Store a newly created supplier in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'company'        => 'nullable|string|max:150',
            'contact_person' => 'nullable|string|max:150',
            'contact'        => 'nullable|string|max:100',
            'email'          => 'nullable|email|max:255',
            'address'        => 'nullable|string|max:255',
            'category'       => 'nullable|string|max:100',
            'status'         => 'required|in:active,inactive',
            'supplier_code'  => 'nullable|string|max:100',
            'notes'          => 'nullable|string',
        ]);

        Supplier::create($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier added successfully.');
    }

    /**
     * Display the specified supplier.
     */
    public function show(Supplier $supplier)
    {
        return view('suppliers.show', compact('supplier'));
    }

    /**
     * Show the form for editing the specified supplier.
     */
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    /**
     * Update the specified supplier in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'company'        => 'nullable|string|max:150',
            'contact_person' => 'nullable|string|max:150',
            'contact'        => 'nullable|string|max:100',
            'email'          => 'nullable|email|max:255',
            'address'        => 'nullable|string|max:255',
            'category'       => 'nullable|string|max:100',
            'status'         => 'required|in:active,inactive',
            'supplier_code'  => 'nullable|string|max:100',
            'notes'           => 'nullable|string',
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier updated successfully.');
    }

    /**
     * Soft delete the specified supplier.
     */
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully.');
    }

    /**
     * Restore a soft-deleted supplier.
     */
    public function restore(Supplier $supplier)
    {
        $supplier->restore();

        return redirect()->route('suppliers.trash')
            ->with('success', 'Supplier restored successfully.');
    }

        /**
     * Permanently delete a soft-deleted supplier.
     */
    public function forceDelete(Supplier $supplier)
    {
        // Ensure we are targeting a trashed supplier
        $trashedSupplier = Supplier::onlyTrashed()->findOrFail($supplier->id);

        $trashedSupplier->forceDelete();

        return redirect()->route('suppliers.trash')
            ->with('success', 'Supplier permanently deleted.');
    }

        /**
     * List all purchase orders with filters.
     */
    public function purchaseOrdersIndex()
    {
        // Suppliers for filter dropdown
        $suppliers = Supplier::orderBy('name')->get();

        // Filtered orders query
        $orders = PurchaseOrder::with([
            'supplier',
            'items' => function ($query) {
                $query->with('drug');
            }
        ])
        ->when(request('supplier_id'), fn($q) =>
            $q->where('supplier_id', request('supplier_id'))
        )
        ->when(request('date_from'), fn($q) =>
            $q->whereDate('ordered_at', '>=', request('date_from'))
        )
        ->when(request('date_to'), fn($q) =>
            $q->whereDate('ordered_at', '<=', request('date_to'))
        )
        ->latest()
        ->paginate(15)
        ->withQueryString();

        return view('suppliers.purchase-orders.index', compact('orders', 'suppliers'));
    }

    /**
     * Show the form for creating a new purchase order.
     */
    public function purchaseOrdersCreate()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $drugs = \App\Models\Drug::orderBy('name')->get();

        return view('suppliers.purchase-orders.create', compact('suppliers', 'drugs'));
    }

    /**
     * Store a new purchase order under a supplier.
     */
    public function purchaseOrdersStore(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'po_number'   => 'required|unique:purchase_orders,po_number',
            'ordered_at'  => 'required|date',
            'expected_at' => 'nullable|date',
            'currency'    => 'required|string|max:10',
            'notes'       => 'nullable|string',

            'items.*.drug_id'       => 'nullable|integer|exists:drugs,id',
            'items.*.description'   => 'nullable|string',
            'items.*.unit'          => 'required|string',
            'items.*.quantity'      => 'required|numeric|min:1',
            'items.*.unit_price'    => 'required|numeric|min:0',
            'items.*.tax_rate'      => 'nullable|numeric|min:0',
            'items.*.discount_rate' => 'nullable|numeric|min:0',
        ]);

        $supplier = Supplier::findOrFail($data['supplier_id']);
        $po = $supplier->purchaseOrders()->create($data);

        if ($request->has('items')) {
            foreach ($request->items as $item) {
                $po->items()->create($item);
            }
        }

        // 🔹 Recalculate totals after items are added
        $po->load('items');
        $po->recalcTotals();

        return redirect()
            ->route('suppliers.purchase-orders.show', $po->id)
            ->with('success', 'Purchase Order created successfully.');
    }

    /**
     * Show a single purchase order.
     */
    public function purchaseOrdersShow($poId)
    {
        $po = PurchaseOrder::with(['supplier', 'items.drug'])
            ->findOrFail($poId);

        return view('suppliers.purchase-orders.show', compact('po'));
    }

    /**
     * Show the form for editing a purchase order (only if draft).
     */
    public function purchaseOrdersEdit($poId)
    {
        $po = PurchaseOrder::with(['supplier', 'items.drug'])->findOrFail($poId);

        if ($po->status !== 'draft') {
            return redirect()->route('suppliers.purchase-orders.show', $po->id)
                ->withErrors('Only draft orders can be edited.');
        }

        $suppliers = Supplier::orderBy('name')->get();
        $drugs = \App\Models\Drug::orderBy('name')->get();

        return view('suppliers.purchase-orders.edit', compact('po', 'suppliers', 'drugs'));
    }

    /**
     * Update a purchase order (only if draft).
     */
    public function purchaseOrdersUpdate(Request $request, $poId)
    {
        $po = PurchaseOrder::findOrFail($poId);

        if ($po->status !== 'draft') {
            return redirect()->route('suppliers.purchase-orders.show', $po->id)
                ->withErrors('Only draft orders can be updated.');
        }

        $data = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'ordered_at'  => 'required|date',
            'expected_at' => 'nullable|date',
            'currency'    => 'required|string|max:10',
            'notes'       => 'nullable|string',
        ]);

        $po->update($data);

        // 🔹 Recalculate totals after update
        $po->load('items');
        $po->recalcTotals();

        return redirect()->route('suppliers.purchase-orders.show', $po->id)
            ->with('success', 'Purchase Order updated successfully.');
    }

    /**
     * Approve a purchase order.
     */
    public function purchaseOrdersApprove($poId)
    {
        $po = PurchaseOrder::findOrFail($poId);

        if ($po->status !== 'draft') {
            return redirect()->route('suppliers.purchase-orders.show', $po->id)
                ->withErrors('Only draft orders can be approved.');
        }

        $po->update([
            'status'      => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        return redirect()->route('suppliers.purchase-orders.show', $po->id)
            ->with('success', 'Purchase Order approved.');
    }

    /**
     * Reject a purchase order (only if draft).
     */
    public function purchaseOrdersReject($poId)
    {
        $po = PurchaseOrder::findOrFail($poId);

        if ($po->status !== 'draft') {
            return redirect()->route('suppliers.purchase-orders.show', $po->id)
                ->withErrors('Only draft orders can be rejected.');
        }

        $po->update([
            'status'      => 'rejected',
            'rejected_at' => now(),
            'rejected_by' => auth()->id(),
        ]);

        return redirect()->route('suppliers.purchase-orders.show', $po->id)
            ->with('success', 'Purchase Order rejected.');
    }

    /**
     * Mark a purchase order as received (only if approved).
     */
    public function purchaseOrdersReceive($poId)
    {
        $po = PurchaseOrder::findOrFail($poId);

        if ($po->status !== 'approved') {
            return redirect()->route('suppliers.purchase-orders.show', $po->id)
                ->withErrors('Only approved orders can be received.');
        }

        $po->update([
            'status'      => 'received',
            'received_at' => now(),
            'received_by' => auth()->id(),
        ]);

        // 🔹 Recalculate totals when received
        $po->load('items');
        $po->recalcTotals();

        return redirect()->route('suppliers.purchase-orders.show', $po->id)
            ->with('success', 'Purchase Order marked as received.');
    }
    
    public function purchaseOrdersDestroy($id)
    {
        // Find the purchase order by ID
        $order = PurchaseOrder::findOrFail($id);
    
        // Soft delete it (requires SoftDeletes trait in the model)
        $order->delete();
    
        return redirect()->route('suppliers.purchase-orders.index')
                         ->with('success', 'Purchase order deleted successfully.');
    }

    public function purchaseOrdersTrash()
    {
        $orders = PurchaseOrder::onlyTrashed()->get();
    
        return view('suppliers.purchase-orders.trash', compact('orders'));
    }
    
    public function purchaseOrdersRestore($id)
    {
        $order = PurchaseOrder::onlyTrashed()->findOrFail($id);
        $order->restore();
    
        return redirect()->route('suppliers.purchase-orders.trash')
                         ->with('success', 'Purchase order restored successfully.');
    }
    
    public function purchaseOrdersForceDelete($id)
    {
        $order = PurchaseOrder::onlyTrashed()->findOrFail($id);
        $order->forceDelete();
    
        return redirect()->route('suppliers.purchase-orders.trash')
                         ->with('success', 'Purchase order deleted permanently.');
    }

    

        /**
     * Global Supplier Payments dashboard.
     */
    public function payments(Request $request)
    {
        $term = $request->input('q');

        $payments = SupplierPayment::with(['supplier', 'purchaseOrder'])
            ->when($term, function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $q->whereHas('supplier', function ($sq) use ($term) {
                            $sq->where('name', 'like', "%{$term}%");
                        })
                    ->orWhereHas('purchaseOrder', function ($pq) use ($term) {
                            $pq->where('po_number', 'like', "%{$term}%");
                        })
                    ->orWhere('method', 'like', "%{$term}%")
                    ->orWhere('reference', 'like', "%{$term}%")
                    ->orWhere('notes', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->appends(['q' => $term]); // keep search term in pagination links

        return view('suppliers.payments.index', compact('payments', 'term'));
    }

    /**
     * List all payments for a given supplier.
     */
    public function paymentsIndex(Request $request, $supplierId)
    {
        $supplier = Supplier::findOrFail($supplierId);
        $term = $request->input('q');

        $payments = $supplier->payments()
            ->with('purchaseOrder')
            ->when($term, function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $q->whereHas('purchaseOrder', function ($pq) use ($term) {
                            $pq->where('po_number', 'like', "%{$term}%");
                        })
                    ->orWhere('method', 'like', "%{$term}%")
                    ->orWhere('reference', 'like', "%{$term}%")
                    ->orWhere('notes', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->appends(['q' => $term]);

        return view('suppliers.payments.index', compact('supplier', 'payments', 'term'));
    }

    /**
     * Show form to create a new payment.
     * Handles both supplier-scoped and global creation.
     */
    public function paymentsCreate($supplierId = null)
    {
        if ($supplierId) {
            // Scoped: creating payment for a specific supplier
            $supplier = Supplier::findOrFail($supplierId);
            $purchaseOrders = $supplier->purchaseOrders()->latest()->get();

            return view('suppliers.payments.create', compact('supplier', 'purchaseOrders'));
        }

        // Global: creating payment from dashboard (choose supplier)
        $suppliers = Supplier::orderBy('name')->get();
        $purchaseOrders = collect(); // empty by default

        return view('suppliers.payments.create', compact('suppliers', 'purchaseOrders'));
    }

    /**
     * Store a new payment for a supplier.
     */
    public function paymentsStore(Request $request, $supplierId)
    {
        $supplier = Supplier::findOrFail($supplierId);

        $validated = $request->validate([
            'amount'            => 'required|numeric|min:0',
            'payment_date'      => 'required|date',
            'method'            => 'nullable|string|max:50',
            'reference'         => 'nullable|string|max:100',
            'notes'             => 'nullable|string',
            'purchase_order_id' => 'nullable|exists:purchase_orders,id',
        ]);

        $payment = $supplier->payments()->create($validated);

        // 🔹 If linked to a PO, recalc totals
        if ($payment->purchase_order_id) {
            $po = PurchaseOrder::find($payment->purchase_order_id);
            if ($po) {
                $po->recalcTotals();
            }
        }

        return redirect()->route('suppliers.payments.index', $supplierId)
            ->with('success', 'Payment recorded successfully.');
    }

    /**
     * Show a single payment.
     */
    public function paymentsShow($paymentId)
    {
        $payment = SupplierPayment::with(['supplier', 'purchaseOrder'])->findOrFail($paymentId);

        return view('suppliers.payments.show', compact('payment'));
    }

        /**
     * Show form to edit a payment.
     */
    public function paymentsEdit($paymentId)
    {
        // Find the payment by ID or fail with 404
        $payment = SupplierPayment::findOrFail($paymentId);

        // Get the supplier related to this payment
        $supplier = $payment->supplier;

        // Fetch all purchase orders for this supplier (latest first)
        $purchaseOrders = $supplier
            ? $supplier->purchaseOrders()->latest()->get()
            : collect(); // fallback if supplier is missing

        // Return the edit view with all required data
        return view('suppliers.payments.edit', [
            'payment'        => $payment,
            'supplier'       => $supplier,
            'purchaseOrders' => $purchaseOrders,
        ]);
    }

        /**
     * Update an existing payment.
     */
    public function paymentsUpdate(Request $request, $paymentId)
    {
        $payment = SupplierPayment::findOrFail($paymentId);

        $validated = $request->validate([
            'amount'            => 'required|numeric|min:0.01', // safer: no zero payments
            'payment_date'      => 'required|date',
            'method'            => 'nullable|string|max:50',
            'reference'         => 'nullable|string|max:100',
            'notes'             => 'nullable|string|max:255',
            'purchase_order_id' => 'nullable|exists:purchase_orders,id',
        ]);

        $payment->update($validated);

        // 🔹 If linked to a PO, recalc totals
        if ($payment->purchase_order_id) {
            $po = PurchaseOrder::find($payment->purchase_order_id);
            if ($po) {
                $po->recalcTotals();
            }
        }

        // ✅ Fix redirect: pass parameter correctly
        return redirect()
            ->route('suppliers.payments.show', ['payment' => $payment->id])
            ->with('success', 'Payment updated successfully.');
    }

        /**
     * Soft delete (trash) a payment.
     */
    public function paymentsDestroy($paymentId)
    {
        // Find the payment or fail
        $payment = SupplierPayment::findOrFail($paymentId);

        // Soft delete the payment
        $payment->delete();

        // Redirect to the global payments list or supplier-scoped list
        return redirect()
            ->route('suppliers.payments') // global index
            ->with('success', 'Payment deleted successfully.');
    }

        /**
     * Show all trashed supplier payments.
     */
    public function paymentsTrash()
    {
        $trashedPayments = SupplierPayment::onlyTrashed()->with('supplier')->latest()->get();

        return view('suppliers.payments.trash', compact('trashedPayments'));
    }

    /**
     * Restore a trashed payment.
     */
    public function paymentsRestore($id)
    {
        $payment = SupplierPayment::onlyTrashed()->findOrFail($id);
        $payment->restore();

        // 🔹 If linked to a PO, recalc totals
        if ($payment->purchase_order_id) {
            $po = PurchaseOrder::find($payment->purchase_order_id);
            if ($po) {
                $po->recalcTotals();
            }
        }

        return back()->with('success', 'Payment restored.');
    }

    /**
     * Permanently delete a trashed payment.
     */
    public function paymentsForceDelete($id)
    {
        $payment = SupplierPayment::onlyTrashed()->findOrFail($id);
        $poId = $payment->purchase_order_id;

        $payment->forceDelete();

        // 🔹 If linked to a PO, recalc totals
        if ($poId) {
            $po = PurchaseOrder::find($poId);
            if ($po) {
                $po->recalcTotals();
            }
        }

        return back()->with('success', 'Payment permanently deleted.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Point;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{
    /**
     * Display a listing of purchases.
     */
    public function index()
    {
        $purchases = Purchase::with('customer')->latest()->paginate(10);
        return view('purchases.index', compact('purchases'));
    }

    /**
     * Show the form for creating a new purchase.
     */
    public function create()
    {
        $customers = Customer::all();
        return view('purchases.create', compact('customers'));
    }

    /**
     * Store a newly created purchase in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'total_amount' => 'required|numeric|min:0',
        ]);

        // Points logic: Tsh 1000 = 1 point


        // Save purchase
        $purchase = Purchase::create([
            'customer_id' => $validated['customer_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'total_amount' => $validated['total_amount'],
            'points_earned' => floor($validated['total_amount'] / 1000), // Tsh 4000 = 1 point
            'purchased_at' => now(),
            'created_by' => Auth::id(), // 👈 Add this line
        ]);

        // Save points entry
        Point::create([
            'customer_id' => $validated['customer_id'],
            'points_earned' => $purchase->points_earned,
            'earned_at' => now(),
            'redemption_status' => 'available',
        ]);

        return redirect()->route('purchases.index')->with('success', 'Purchase added successfully.');
    }

    /**
     * Display the specified purchase.
     */
    public function show(Purchase $purchase)
    {
        return view('purchases.show', compact('purchase'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Purchase $purchase)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Purchase $purchase)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase)
    {
        $purchase->delete();

        return redirect()->route('purchases.index')->with('success', 'purchase deleted.');
    }
}

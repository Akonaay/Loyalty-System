<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Point;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PointController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::with('points')->get();
        return view('points.index', compact('customers'));
    }


    // Show specific customer's point history
    public function history($id)
    {
        $customer = Customer::with('points')->findOrFail($id);
        return view('points.history', compact('customer'));
    }


    // Redeem points
    public function redeem(Request $request, $id)
    {
        $customer = Customer::with('points')->findOrFail($id);
        $totalPoints = $customer->points->sum('points_earned') - $customer->points->sum('points_redeemed');

        if ($totalPoints < 1) {
            return back()->with('error', 'Not enough points to redeem.');
        }

        // Define redemption ratio: 1 point = Tsh 1000 discount (example)
        $discountValue = $totalPoints * 1000;

        Point::create([
            'customer_id' => $customer->id,
            'points_earned' => 0,
            'points_redeemed' => $totalPoints,
            'discount_value' => $discountValue,
            'redemption_status' => 'redeemed',
            'redeemed_at' => now(),
            'created_by' => Auth::id(), // 👈 Add this line
        ]);

        return redirect()->route('points.index')->with('success', "Redeemed {$totalPoints} points for Tsh {$discountValue} discount!");
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Point $point)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Point $point)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Point $point)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Point $point)
    {
        //
    }
}

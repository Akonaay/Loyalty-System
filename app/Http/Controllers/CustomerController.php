<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        $customers = $user->role === 'admin'
            ? Customer::latest()->paginate(10)
            : Customer::where('created_by', $user->id)->latest()->paginate(10);

        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'title' => ['required', 'in:ms,mrs,mr'],
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:customers',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',
            'favorite_jewellers' => 'nullable|array',
        ]);


        $validated['favorite_jewellers'] = json_encode($request->favorite_jewellers);
        $validated['created_by'] = Auth::id();

        Customer::create($validated);

        return redirect()->route('customers.index')->with('success', 'Customer added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        $this->authorizeAccess($customer);
        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        $this->authorizeAccess($customer);
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $this->authorizeAccess($customer);

        $validated = $request->validate([
            'title' => ['required', 'in:Ms,Mrs,Mr'],
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',
            'favorite_jewellers' => 'nullable|array',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        $this->authorizeAccess($customer);
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer deleted.');
    }


    protected function authorizeAccess(Customer $customer)
    {
        if (Auth::user()->role === 'cr' && $customer->created_by !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}

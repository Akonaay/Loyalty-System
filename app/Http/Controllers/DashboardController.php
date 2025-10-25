<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Purchase;
use App\Models\Point;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the dashboard view based on user role.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return $this->adminDashboard();
        }

        if ($user->role === 'cr') {
            $pointsEarned = Point::where('created_by', Auth::id())->sum('points_earned');
            $pointsRedeemed = Point::where('created_by', Auth::id())->sum('points_redeemed');

            $customersCount = Customer::where('created_by', Auth::id())->count();
            $purchasesCount = Purchase::where('created_by', Auth::id())->count();

            return view('dashboard.cr', compact(
                'pointsEarned',
                'pointsRedeemed',
                'customersCount',
                'purchasesCount'
            ));
        }

        abort(403, 'Unauthorized access.');

        // If CRs are tied to created_by field
        // $userId = Auth::id();


    }

    /**
     * Admin dashboard view — show all system metrics.
     */
    protected function adminDashboard()
    {
        $data = [
            'totalCustomers' => Customer::count(),
            'totalPurchases' => Purchase::count(),
            'totalPointsEarned' => Point::sum('points_earned'),
            'totalPointsRedeemed' => Point::sum('points_redeemed'),
        ];

        return view('dashboard.admin', $data);
    }

    /**
     * Customer Representative (CR) dashboard view — show user-specific metrics.
     */
    protected function crDashboard()
    {
        $userId = Auth::id();

        $data = [
            'myCustomers' => Customer::where('created_by', $userId)->count(),
            'myPurchases' => Purchase::where('created_by', $userId)->count(),
            'myPointsEarned' => Point::where('created_by', $userId)->sum('points_earned'),
            'myPointsRedeemed' => Point::where('created_by', $userId)->sum('points_redeemed'),
        ];

        return view('dashboard.cr', $data);
    }
}

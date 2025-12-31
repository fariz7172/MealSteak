<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Outlet;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'staff' && $user->outlet_id) {
            $todaySales = Order::where('outlet_id', $user->outlet_id)
                ->whereDate('created_at', today())
                ->sum('total_amount');
            
            $totalOrders = Order::where('outlet_id', $user->outlet_id)
                ->whereDate('created_at', today())
                ->count();

            return view('admin.dashboard_staff', compact('todaySales', 'totalOrders'));
        }

        $todaySales = Order::whereDate('created_at', today())->sum('total_amount');
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalOutlets = Outlet::count();

        return view('admin.dashboard', compact('todaySales', 'totalOrders', 'totalProducts', 'totalOutlets'));
    }
}

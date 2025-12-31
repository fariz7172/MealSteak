<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Outlet;

class KitchenController extends Controller
{
    public function index(Request $request)
    {
        $outletId = $request->query('outlet_id');
        
        // If staff or kitchen, force assigned outlet
        $user = auth()->user();
        if (($user->role === 'staff' || $user->role === 'kitchen') && $user->outlet_id) {
            $outletId = $user->outlet_id;
        }

        $query = Order::with(['items.product', 'outlet'])
            ->whereIn('status', ['pending', 'cooking', 'ready'])
            ->latest();

        if ($outletId) {
            $query->where('outlet_id', $outletId);
        }

        $orders = $query->get();
        
        // Fetch completed orders for history (today, limit 20)
        $completedQuery = Order::with(['items.product', 'outlet'])
            ->where('status', 'completed')
            ->whereDate('created_at', today())
            ->latest();

        if ($outletId) {
            $completedQuery->where('outlet_id', $outletId);
        }

        $completedOrders = $completedQuery->take(20)->get();
        
        // Outlets for filter (if admin)
        if (($user->role === 'staff' || $user->role === 'kitchen') && $user->outlet_id) {
            $outlets = Outlet::where('id', $user->outlet_id)->get();
            $skipOutletSelection = true;
        } else {
            $outlets = Outlet::all();
            $skipOutletSelection = false;
        }

        // If AJAX request (for polling), return partial view or JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => view('kitchen.orders_list', compact('orders'))->render(),
                'history_html' => view('kitchen.orders_list', ['orders' => $completedOrders])->render()
            ]);
        }

        return view('kitchen.index', compact('orders', 'completedOrders', 'outlets', 'skipOutletSelection'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:cooking,ready,completed'
        ]);

        $order->update(['status' => $request->status]);

        return response()->json(['success' => true]);
    }
}

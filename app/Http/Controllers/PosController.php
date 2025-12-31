<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Outlet;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // If staff, force outlet_id from user profile
        if ($user->role === 'staff' && $user->outlet_id) {
            $outletId = $user->outlet_id;
        } else {
            $outletId = $request->query('outlet_id');
        }
        
        $categories = Category::with(['products' => function($query) use ($outletId) {
            $query->where('status', 'available');
            
            if ($outletId) {
                $query->whereHas('outlets', function($q) use ($outletId) {
                    $q->where('outlets.id', $outletId);
                });
            }
        }])->get();
        
        // If staff, only pass their assigned outlet. If admin, pass all.
        if ($user->role === 'staff' && $user->outlet_id) {
            $outlets = Outlet::where('id', $user->outlet_id)->get();
            $skipOutletSelection = true;
        } else {
            $outlets = Outlet::all();
            $skipOutletSelection = false;
        }

        return view('pos.index', compact('categories', 'outlets', 'skipOutletSelection'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'outlet_id' => 'required|exists:outlets,id',
            'cart' => 'required|array',
            'cart.*.id' => 'required|exists:products,id',
            'cart.*.quantity' => 'required|integer|min:1',
            'total_amount' => 'required|numeric',
            'payment_method' => 'required|string'
        ]);

        try {
            DB::beginTransaction();

            $order = Order::create([
                'outlet_id' => $request->outlet_id,
                'customer_name' => $request->customer_name ?? 'Guest',
                'total_amount' => $request->total_amount,
                'tax' => $request->tax ?? 0,
                'payment_method' => $request->payment_method,
                'payment_method' => $request->payment_method,
                'status' => 'pending' // Initial status for KDS
            ]);

            foreach ($request->cart as $item) {
                $product = Product::find($item['id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'order_id' => $order->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error creating order: ' . $e->getMessage()
            ], 500);
        }
    }
}

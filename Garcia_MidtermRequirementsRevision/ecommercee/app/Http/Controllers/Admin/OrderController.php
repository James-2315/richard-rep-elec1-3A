<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('orders')
            ->join('products', 'orders.product_id', '=', 'products.id')
            ->join('customers', 'orders.customer_id', '=', 'customers.id')
            ->select('orders.*', 'products.name as product_name', 'customers.name as customer_name');

        if ($request->has('search') && $request->search != '') {
            $query->where('customers.name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('orders.status', $request->status);
        }

        $orders = $query->get();

        return view('admin.orders.orders', compact('orders'));
    }

    public function store(Request $request)
    {
        $product = DB::table('products')->where('id', $request->product_id)->first();

        if (!$product) {
            return redirect('/admin/orders')->with('error', 'Product not found.');
        }

        $totalPrice = $product->price * $request->quantity;

        DB::table('orders')->insert([
            'customer_name' => $request->customer_name,
            'product_id'    => $request->product_id,
            'quantity'      => $request->quantity,
            'total_price'   => $totalPrice,
            'status'        => 'pending',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return redirect('/admin/orders')->with('message', 'Order added successfully');
    }

    public function updateStatus(Request $request, $id)
    {
        DB::table('orders')
            ->where('id', $id)
            ->update([
                'status'     => $request->input('status'),
                'updated_at' => now()
            ]);

        return redirect('/admin/orders')->with('success', 'Order status updated successfully.');
    }

    public function destroy($id)
    {
        DB::table('orders')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Order deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function create()
    {
        $products = DB::table('products')->get();
        return view('ecommerce.add_order', compact('products'));
    }

    public function index()
{
    $orders = DB::table('orders')
        ->join('products', 'orders.product_id', '=', 'products.id')
        ->select('orders.*', 'products.name as product_name') 
        ->get();

    return view('ecommerce.orders', compact('orders'));
}



    public function store(Request $request)
    {
        $product = DB::table('products')->where('id', $request->product_id)->first();
        if (!$product) {
            return redirect('/orders')->with('error', 'Product not found.');
        }

        $totalPrice = $product->price * $request->quantity;

        DB::table('orders')->insert([
            'customer_name' => $request->customer_name, 
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/orders')->with('message', 'Order added successfully');
    }





    public function updateStatus(Request $request, $id)
    {
        DB::table('orders')->where('id', $id)->update([
            'status' => trim($request->status),
            'updated_at' => now(),
        ]);

        return redirect('/orders')->with('message', 'Order status updated successfully');
    }





    public function destroy($id)
    {
        DB::table('orders')->where('id', $id)->delete();
        return redirect('/orders')->with('message', 'Order deleted successfully');
    }
}


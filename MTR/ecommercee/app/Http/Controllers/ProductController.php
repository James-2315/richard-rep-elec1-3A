<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = DB::table('products')
        ->join('categories', 'products.category_id', '=', 'categories.id')
        ->select('products.*', 'categories.name as category_name')
        ->get();

    $categories = DB::table('categories')->get(); 

    return view('ecommerce.products', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        DB::table('products')->insert([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect('/products')->with('message', 'Product added successfully');
    }

    public function update(Request $request, $id)
{
    DB::table('products')->where('id', $id)->update([
        'category_id' => $request->category_id,
        'name' => $request->name,
        'price' => $request->price,
        'quantity' => $request->quantity,
        'description' => $request->description,
        'updated_at' => now(),
    ]);

    return redirect('/products')->with('message', 'Product updated successfully');
}


    public function destroy($id)
    {
        DB::table('products')->where('id', $id)->delete();
        return redirect('/products')->with('message', 'Product deleted successfully');
    }


    public function edit($id)
{
    $product = DB::table('products')->where('id', $id)->first();
    $categories = DB::table('categories')->get();

    return view('ecommerce.edit', compact('product', 'categories'));
}

}


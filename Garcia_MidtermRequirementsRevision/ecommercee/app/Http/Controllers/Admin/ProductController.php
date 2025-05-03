<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name');

        if ($request->filled('category')) {
            $query->where('products.category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('products.name', 'LIKE', '%' . $request->search . '%');
        }

        $products = $query->paginate(12);
        $categories = DB::table('categories')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'quantity'    => 'required|integer',
            'size'        => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        DB::table('products')->insert([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'price'       => $request->price,
            'quantity'    => $request->quantity,
            'size'        => $request->size,
            'description' => $request->description,
            'image'       => $imagePath,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect()->route('admin.products.index')->with('message', 'Product added successfully');
    }

    public function edit($id)
    {
        $product    = DB::table('products')->where('id', $id)->first();
        $categories = DB::table('categories')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'quantity'    => 'required|integer',
            'size'        => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product   = DB::table('products')->where('id', $id)->first();
        $imagePath = $product->image;

        if ($request->hasFile('image')) {
            if ($product->image) {
                \Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        DB::table('products')->where('id', $id)->update([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'price'       => $request->price,
            'quantity'    => $request->quantity,
            'size'        => $request->size,
            'description' => $request->description,
            'image'       => $imagePath,
            'updated_at'  => now(),
        ]);

        return redirect()->route('admin.products.index')->with('message', 'Product updated successfully');
    }
    

    public function destroy($id)
    {
        DB::table('products')->where('id', $id)->delete();

        return redirect()->route('admin.products.index')->with('message', 'Product deleted successfully');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = DB::table('categories')->get();
        return view('admin.categories.category', compact('categories'));
    }

    public function store(Request $request)
    {
        DB::table('categories')->insert([
            'name'       => $request->name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/admin/categories')->with('message', 'Category added successfully');
    }

    public function edit($id)
    {
        $category   = DB::table('categories')->where('id', $id)->first();
        $categories = DB::table('categories')->get();
        return view('admin.categories.edit', compact('category', 'categories'));
    }

    public function update(Request $request, $id)
    {
        DB::table('categories')->where('id', $id)->update([
            'name'       => $request->name,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        DB::table('categories')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Category deleted successfully.');
    }
}

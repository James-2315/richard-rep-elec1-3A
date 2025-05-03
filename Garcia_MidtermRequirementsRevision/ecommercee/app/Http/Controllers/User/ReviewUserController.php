<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ReviewUserController extends Controller
{
    public function index()
    {
        $reviews = DB::table('reviews')
            ->join('products', 'reviews.product_id', '=', 'products.id')
            ->select('reviews.*', 'products.name as product_name')
            ->get();

        return view('ecommerce.reviews', compact('reviews'));
    }

    public function store(Request $request)
    {
        DB::table('reviews')->insert([
            'product_id'   => $request->product_id,
            'customer_name'=> $request->customer_name,
            'rating'       => $request->rating,
            'comment'      => $request->comment,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect('/reviews')->with('message', 'Review added successfully');
    }

    public function update(Request $request, $id)
    {
        DB::table('reviews')->where('id', $id)->update([
            'rating'     => $request->rating,
            'comment'    => $request->comment,
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Review updated']);
    }

    public function destroy($id)
    {
        DB::table('reviews')->where('id', $id)->delete();
        return redirect('/reviews')->with('message', 'Review deleted successfully');
    }
}

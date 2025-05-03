<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('reviews')
            ->join('products', 'reviews.product_id', '=', 'products.id')
            ->join('customers', 'reviews.customer_id', '=', 'customers.id')
            ->select(
                'reviews.*',
                'products.name as product_name',
                'customers.name as customer_name'
            );

        if ($request->filled('product')) {
            $query->where('products.name', 'like', '%' . $request->product . '%');
        }

        if ($request->filled('year')) {
            $query->whereYear('reviews.created_at', $request->year);
        }

        $reviews = $query->orderBy('reviews.created_at', 'desc')->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function store(Request $request)
    {
        DB::table('reviews')->insert([
            'product_id'     => $request->product_id,
            'customer_name'  => $request->customer_name,
            'rating'         => $request->rating,
            'comment'        => $request->comment,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return redirect()->route('admin.reviews.index')->with('message', 'Review added successfully');
    }

    public function deleteReviews($id)
    {
        DB::table('reviews')->where('id', $id)->delete();

        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted successfully.');
    }

    public function updateReview(Request $request, $id)
    {
        DB::table('reviews')->where('id', $id)->update([
            'rating'     => $request->rating,
            'comment'    => $request->comment,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.reviews.index')->with('success', 'Review updated successfully.');
    }
}

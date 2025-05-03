<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function showHomepage()
    {
        $products   = DB::table('products')->get();
        $categories = DB::table('categories')->get();
        return view('homepage', compact('products', 'categories'));
    }

    public function trackOrder()
    {
        $userId = auth()->id();
        $orders = DB::table('orders')->where('user_id', $userId)->get();
        return view('user.orders.track', compact('orders'));
    }

    public function home(Request $request)
    {
        $query = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'like', "%$search%")
                  ->orWhere('products.description', 'like', "%$search%");
            });
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('products.category_id', $request->category);
        }

        $products   = $query->paginate(12);
        $categories = DB::table('categories')->get();

        return view('user.homepage', compact('products', 'categories'));
    }

    public function index(Request $request)
    {
        $query = DB::table('products');

        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%");
            });
        }

        $products   = $query->paginate(9);
        $categories = DB::table('categories')->get();

        return view('user.products.index', compact('products', 'categories'));
    }

    public function addToCart(Request $request, $id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found');
        }

        $quantity = $request->input('quantity', 1);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $newQty = $cart[$id]['quantity'] + $quantity;
            if ($newQty > $product->quantity) {
                return redirect()->back()->with('error', 'Not enough stock available');
            }
            $cart[$id]['quantity'] = $newQty;
        } else {
            if ($product->quantity < $quantity) {
                return redirect()->back()->with('error', 'Not enough stock available');
            }
            $cart[$id] = [
                'name'     => $product->name,
                'price'    => $product->price,
                'quantity' => $quantity,
                'size' => $request->size,
                'image'    => $product->image ?? 'https://via.placeholder.com/150',
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('user.cart.view')->with('success', 'Product added to cart');
    }

    public function myOrders()
    {
        $orders = DB::table('orders')
            ->where('customer_id', session('user_id'))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.orders.my_orders', compact('orders'));
    }

    public function showProfile()
    {
        $user = DB::table('customers')->where('id', session('user_id'))->first();
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255',
            'password' => 'nullable|string|min:6',
        ]);

        $user = DB::table('customers')->where('id', session('user_id'))->first();

        DB::table('customers')->where('id', $user->id)->update([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password ? bcrypt($request->password) : $user->password,
        ]);

        session([
            'user_name'  => $request->name,
            'user_email' => $request->email,
        ]);

        return redirect()->route('user.profile')->with('success', 'Profile updated successfully.');
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('user.cart.view')->with('success', 'Product removed from cart');
    }

    public function viewCart()
    {
        return view('user.cart.cart');
    }

    public function updateCartQuantity(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return redirect()->back();
        }

        $product = DB::table('products')->where('id', $id)->first();

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found');
        }

        if ($request->action === 'increase') {
            $newQty = $cart[$id]['quantity'] + 1;
            if ($newQty > $product->quantity) {
                return redirect()->back()->with('error', 'Not enough stock available');
            }
            $cart[$id]['quantity'] = $newQty;
        } elseif ($request->action === 'decrease') {
            if ($cart[$id]['quantity'] > 1) {
                $cart[$id]['quantity'] -= 1;
            }
        }

        session()->put('cart', $cart);
        return redirect()->route('user.cart.view');
    }

    public function checkout(Request $request)
    {
        $cart = session('cart');
        $customerId = session('user_id');

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Cart is empty');
        }

        DB::beginTransaction();

        try {
            foreach ($cart as $productId => $item) {
                $product = DB::table('products')->where('id', $productId)->first();

                if (!$product || $product->quantity < $item['quantity']) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Not enough stock for ' . $item['name']);
                }

                DB::table('orders')->insert([
                    'customer_id' => $customerId,
                    'product_id'  => $productId,
                    'quantity'    => $item['quantity'],
                    'total_price' => $item['price'] * $item['quantity'],
                    'status'      => 'pending',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

                DB::table('products')->where('id', $productId)
                    ->decrement('quantity', $item['quantity']);
            }

            DB::commit();
            session()->forget('cart');
            return redirect()->back()->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong during checkout');
        }
    }

    public function addReview(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string',
        ]);

        DB::table('reviews')->insert([
            'product_id'  => $request->product_id,
            'customer_id' => session('user_id'),
            'rating'      => $request->rating,
            'comment'     => $request->comment,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect()->back()->with('success', 'Review submitted successfully.');
    }

    public function deleteReview($id)
    {
        $review = DB::table('reviews')->where('id', $id)->first();

        if (!$review || $review->customer_id != session('user_id')) {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        DB::table('reviews')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Review deleted.');
    }

    public function showProduct($id)
    {
        $product = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name')
            ->where('products.id', $id)
            ->first();

        if (!$product) {
            abort(404, 'Product not found');
        }

        $recommended = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name')
            ->where('products.category_id', $product->category_id)
            ->where('products.id', '!=', $product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('user.product.show', compact('product', 'recommended'));
    }

    public function buyNow(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity'   => 'required|integer|min:1',
        ]);

        $product = DB::table('products')->where('id', $request->product_id)->first();
        $customerId = session('user_id');

        if (!$product) {
            return back()->with('error', 'Product not found.');
        }

        if ($product->quantity < $request->quantity) {
            return back()->with('error', 'Not enough stock available.');
        }

        DB::beginTransaction();

        try {
            DB::table('orders')->insert([
                'customer_id' => $customerId,
                'product_id'  => $product->id,
                'quantity'    => $request->quantity,
                'total_price' => $product->price * $request->quantity,
                'status'      => 'pending',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            DB::table('products')->where('id', $product->id)
                ->decrement('quantity', $request->quantity);

            DB::commit();
            return redirect()->route('user.orders')->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong during order process.');
        }
    }
}

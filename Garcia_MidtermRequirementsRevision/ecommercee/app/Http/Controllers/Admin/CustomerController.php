<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function customers()
    {
        $customers = DB::table('customers')->orderBy('created_at', 'desc')->get();
        return view('admin.users.customers', compact('customers'));
    }

    public function editCustomer($id)
    {
        $customer = DB::table('customers')->where('id', $id)->first();
        return view('admin.users.edit', compact('customer'));
    }

    public function updateCustomer(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255',
            'password' => 'nullable|string|min:6',
        ]);

        $customer = DB::table('customers')->where('id', $id)->first();

        DB::table('customers')->where('id', $id)->update([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => $request->filled('password') ? bcrypt($request->password) : $customer->password,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.users.customers')->with('success', 'Customer updated successfully!');
    }

    public function deleteCustomer($id)
    {
        DB::table('customers')->where('id', $id)->delete();
        return redirect()->route('admin.users.customers')->with('success', 'Customer deleted successfully!');
    }
}

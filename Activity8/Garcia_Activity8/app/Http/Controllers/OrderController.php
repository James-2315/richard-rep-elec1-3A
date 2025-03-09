<?php

namespace App\Http\Controllers; // Defines the namespace for the controller

use Illuminate\Http\Request; // Imports the Request class for handling HTTP requests

class OrderController extends Controller
{
    /* Handles the customer view. */
    public function customer($customer_id = '', $name = '', $address = '')
    {
        return view('customer', compact('customer_id', 'name', 'address'));
        // Loads the 'customer' view and passes the customer details to it
    }

    /* Handles the item view. */
    public function item($item_no = '', $name = '', $price = '')
    {
        return view('item', compact('item_no', 'name', 'price'));
        // Loads the 'item' view and passes the item details to it
    }

    /* Handles the order view. */
    public function order($customer_id = '', $name = '', $order_no = '', $date = '')
    {
        return view('order', compact('customer_id', 'name', 'order_no', 'date'));
        // Loads the 'order' view and passes the order details to it
    }

    /* Handles the order details view. */
    public function orderDetails($trans_no = '', $order_no = '', $item_id = '', $name = '', $price = '', $qty = '')
    {
        return view('orderdetails', compact('trans_no', 'order_no', 'item_id', 'name', 'price', 'qty'));
        // Loads the 'orderdetails' view and passes the order detail parameters to it
    }
}

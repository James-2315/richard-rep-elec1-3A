<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Order</title> 
</head>
<body>
    <h2>Activity8</h2> 

    <!-- Navigation links to 4 views -->
    <a href="{{ route('customer') }}">Customer</a> | 
    <a href="{{ route('item') }}">Item</a> | 
    <a href="{{ route('order') }}">Order</a> | 
    <a href="{{ route('orderdetails') }}">Order Details</a>

    <h2>Order</h2> 

    <!-- Form to display order-related details -->
    <form>
        <label>Customer ID:</label>
        <input type="text" name="customer_id" value="{{ $customer_id }}"><br><br> <!-- Displays customer ID -->

        <label>Name:</label>
        <input type="text" name="name" value="{{ $name }}"><br><br> <!-- Displays customer name -->

        <label>Order No:</label>
        <input type="text" name="order_no" value="{{ $order_no }}"><br><br> <!-- Displays order number -->

        <label>Date:</label>
        <input type="date" name="date" value="{{ $date }}"><br> <!-- Displays order date -->
    </form>
</body>
</html>

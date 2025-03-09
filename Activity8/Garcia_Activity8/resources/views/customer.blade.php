<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer</title>
</head>
<body>
    <h2>Activity8</h2>
    
    <!-- Navigation links to 4 views -->
    <a href="{{ route('customer') }}">Customer</a> | 
    <a href="{{ route('item') }}">Item</a> | 
    <a href="{{ route('order') }}">Order</a> | 
    <a href="{{ route('orderdetails') }}">Order Details</a>

    <h2>Customer</h2>

    <!-- Form to display customer-related details -->
    <form>
        <label>Customer ID:</label>
        <input type="text" name="customer_id" value="{{ $customer_id }}"><br><br> <!-- Displays customer ID -->

        <label>Name:</label>
        <input type="text" name="name" value="{{ $name }}"><br><br> <!-- Displays customer name -->

        <label>Address:</label>
        <input type="text" name="address" value="{{ $address }}"><br> <!-- Displays customer address -->
    </form>
</body>
</html>

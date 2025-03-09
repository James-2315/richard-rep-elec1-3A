<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item</title>
</head>
<body>
    <h2>Activity8</h2>

    <!-- Navigation links to 4 views -->
    <a href="{{ route('customer') }}">Customer</a> | 
    <a href="{{ route('item') }}">Item</a> | 
    <a href="{{ route('order') }}">Order</a> | 
    <a href="{{ route('orderdetails') }}">Order Details</a>

    <h2>Item</h2> 

    <!-- Form to display item-related details -->
    <form>
        <label>Item No:</label>
        <input type="text" name="item_no" value="{{ $item_no }}"><br><br> <!-- Displays item number -->

        <label>Name:</label>
        <input type="text" name="name" value="{{ $name }}"><br><br> <!-- Displays item name -->

        <label>Price:</label>
        <input type="text" name="price" value="{{ $price }}"><br> <!-- Displays item price -->
    </form>
</body>
</html>
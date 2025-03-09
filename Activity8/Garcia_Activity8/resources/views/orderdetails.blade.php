<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
</head>
<body>
    <h2>Activity8</h2> 

    <!-- Navigation links to 4 views-->
    <a href="{{ route('customer') }}">Customer</a> | 
    <a href="{{ route('item') }}">Item</a> | 
    <a href="{{ route('order') }}">Order</a> | 
    <a href="{{ route('orderdetails') }}">Order Details</a>

    <h2>Order Details</h2> 
    
    <!-- Form to display order details with input fields -->
    <form>
        <label>Transaction No:</label>
        <input type="text" name="trans_no" value="{{ $trans_no }}"><br><br> <!-- Displays transaction number -->

        <label>Order No:</label>
        <input type="text" name="order_no" value="{{ $order_no }}"><br><br> <!-- Displays order number -->

        <label>Item ID:</label>
        <input type="text" name="item_id" value="{{ $item_id }}"><br><br> <!-- Displays item ID -->

        <label>Name:</label>
        <input type="text" name="name" value="{{ $name }}"><br><br> <!-- Displays item/customer name -->

        <label>Price:</label>
        <input type="text" name="price" value="{{ $price }}"><br><br> <!-- Displays item price -->

        <label>Quantity:</label>
        <input type="number" name="qty" value="{{ $qty }}"><br> <!-- Displays item quantity -->
    </form>
</body>
</html>

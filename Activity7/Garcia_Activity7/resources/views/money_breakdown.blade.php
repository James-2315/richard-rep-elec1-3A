<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Breakdown</title>
    <style>
        .even { color: red; font-weight: bold; } /* Red text for even numbers */
        .odd { color: green; font-weight: bold; } /* Green text for odd numbers */
    </style>
</head>
<body>
    <h2>Activity7</h2>

    <!-- Display the money amount with the even/odd class applied -->
    <h3>Money: <span class="{{ $colorClass }}">{{ number_format($originalAmount) }}</span></h3>

    <ul>
        <!-- Loop through the breakdown array and display each denomination -->
        @foreach ($breakdown as $denom => $count)
            <li><strong>{{ $denom }}:</strong> {{ $count }}</li>
        @endforeach
    </ul>

    <!-- Display the amount in words -->
    <h3>In Words: <span class="{{ $colorClass }}">{{ $amountInWords }}</span></h3>
</body>
</html>

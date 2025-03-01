<?php

namespace App\Http\Controllers; // Defines the namespace for the controller

use Illuminate\Http\Request; // Imports the Request class for handling HTTP requests

class Kwarta extends Controller
{
    // Function to compute the money breakdown
    public function computeBreakdown($amount)
    {
        $denominations = [1000, 500, 100, 50, 20, 10, 5, 1]; // List of currency denominations
        $breakdown = []; // Array to store the breakdown of bills
        $originalAmount = $amount; // Store the original amount before calculation

        // Loop through each denomination to calculate how many bills are needed
        foreach ($denominations as $denom) {
            $breakdown[$denom] = intval($amount / $denom); // Get the number of bills/coins
            $amount %= $denom; // Get the remaining amount after using the denomination
        }

        // Convert amount to words (e.g., 125 → "one hundred twenty-five")
        $amountInWords = ucfirst($this->convertNumberToWords($originalAmount));

        // Determine if the number is even or odd and assign a CSS class
        $colorClass = ($originalAmount % 2 == 0) ? 'even' : 'odd';

        // Return the view and pass the computed data
        return view('money_breakdown', compact('breakdown', 'originalAmount', 'amountInWords', 'colorClass'));
    }

    // Function to convert numbers into words (supports numbers up to 999,999)
    private function convertNumberToWords($num) {
        $ones = [ // Array for numbers 0-19
            0 => "zero", 1 => "one", 2 => "two", 3 => "three", 4 => "four",
            5 => "five", 6 => "six", 7 => "seven", 8 => "eight", 9 => "nine",
            10 => "ten", 11 => "eleven", 12 => "twelve", 13 => "thirteen",
            14 => "fourteen", 15 => "fifteen", 16 => "sixteen", 17 => "seventeen",
            18 => "eighteen", 19 => "nineteen"
        ];

        $tens = [ // Array for multiples of ten
            2 => "twenty", 3 => "thirty", 4 => "forty", 5 => "fifty",
            6 => "sixty", 7 => "seventy", 8 => "eighty", 9 => "ninety"
        ];

        if ($num < 20) {
            return $ones[$num]; // Directly return words for numbers 0-19
        } elseif ($num < 100) {
            return $tens[intval($num / 10)] . ($num % 10 ? " " . $ones[$num % 10] : ""); // Handle tens and units
        } elseif ($num < 1000) {
            return $ones[intval($num / 100)] . " hundred" . ($num % 100 ? " " . $this->convertNumberToWords($num % 100) : ""); // Handle hundreds
        } elseif ($num < 1000000) {
            return $this->convertNumberToWords(intval($num / 1000)) . " thousand" . ($num % 1000 ? " " . $this->convertNumberToWords($num % 1000) : ""); // Handle thousands
        } else {
            return "Number is too large"; // Limit to 999,999
        }
    }
}

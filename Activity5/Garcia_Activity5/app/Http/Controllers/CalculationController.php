<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculationController extends Controller
{
    public function calculate($operation1, $val1, $val2, $operation2, $val3, $val4)
    {
        // Kinoconvert nito yung values to integers
        $val1 = (int) $val1;
        $val2 = (int) $val2;
        $val3 = (int) $val3;
        $val4 = (int) $val4;

        // Dito pineperform yung first operation
        $result1 = $this->performCalculation($operation1, $val1, $val2);
        
        // Dito pineperform yung second operation
        $result2 = $this->performCalculation($operation2, $val3, $val4);

        // Dito chinecheck kung may errors
        if (is_string($result1) || is_string($result2)) {
            return response()->json(['error' => 'Invalid operation or division by zero'], 400);
        }

        return view('result', compact('operation1', 'val1', 'val2', 'result1', 'operation2', 'val3', 'val4', 'result2'));
    }

    private function performCalculation($operation, $num1, $num2)
    {
        // Dito naman yung mga operations na gagamitin. At kung nag input ka naman ng wala sa operations ay may error na lalabas "Invalid operation".
        switch ($operation) {
            case 'add':
                return $num1 + $num2;
            case 'subtract':
                return $num1 - $num2;
            case 'multiply':
                return $num1 * $num2;
            case 'divide':
                return $num2 == 0 ? "Error: Division by zero" : $num1 / $num2;
            default:
                return "Error: Invalid operation";
        }
    }
}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculation Result</title>
    <style>
        /* Kapag EVEN ang result, magiging green ang kulay ng background */
        .green-box { background-color: green; color: white; padding: 10px; display: inline-block; }

        /* Kapag ODD ang result, magiging blue ang kulay ng background */
        .blue-box { background-color: blue; color: white; padding: 10px; display: inline-block; }

        /* Kapag EVEN ang value, magiging orange ang kulay ng text */
        .orange-text { color: orange; }

        /* Kapag ODD ang value, magiging blue ang kulay ng text */
        .blue-text { color: blue; }
    </style>
</head>
<body>
    <h4>Name: Richard James Garcia <br> Year/Section: BSIT-3A</h4>
    
    <!-- Ito yung una at pangalawang value, at nagbibigay ito ng kulay depende kung EVEN ang lalabas ay orange at kapag ODD naman ang lalabas ay blue -->
    <p>Value 1: <span class="{{ $val1 % 2 == 0 ? 'orange-text' : 'blue-text' }}">{{ $val1 }}</span></p>
    <p>Value 2: <span class="{{ $val2 % 2 == 0 ? 'orange-text' : 'blue-text' }}">{{ $val2 }}</span></p>

    <!-- Ipinapakita kung anong operation ang ginamit kung add, multiply, subtract, divide -->
    <p>Operator: {{ $operation1 }}</p>

    <!-- Ipinapakita ang dito ang resulta ng unang operation. 
         Kapag EVEN, magiging green ang background; kapag ODD, magiging blue ang background -->
    <p>Result:
        <span class="{{ $result1 % 2 == 0 ? 'green-box' : 'blue-box' }}">{{ $result1 }}</span>
    </p>

    <br>

    <!-- Ito yung una at pangalawang value, at nagbibigay ito ng kulay depende kung EVEN ang lalabas ay orange at kapag ODD naman ang lalabas ay blue -->
    <p>Value 1: <span class="{{ $val3 % 2 == 0 ? 'orange-text' : 'blue-text' }}">{{ $val3 }}</span></p>
    <p>Value 2: <span class="{{ $val4 % 2 == 0 ? 'orange-text' : 'blue-text' }}">{{ $val4 }}</span></p>

    <!-- Ipinapakita kung anong operation ang ginamit kung add, multiply, subtract, divide -->
    <p>Operator: {{ $operation2 }}</p>

    <!-- Ipinapakita ang resulta ng pangalawang operation. 
         Kapag EVEN, magiging green ang background; kapag ODD, magiging blue ang background -->
    <p>Result:
        <span class="{{ $result2 % 2 == 0 ? 'green-box' : 'blue-box' }}">{{ $result2 }}</span>
    </p>

</body>
</html>

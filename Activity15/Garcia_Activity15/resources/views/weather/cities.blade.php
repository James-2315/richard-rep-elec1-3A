<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Weather — Three Cities</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 py-10">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold text-center mb-8">Current Weather</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($weatherData as $data)
                <div class="bg-white shadow-lg rounded-2xl p-6 text-center">
                    <h2 class="text-xl font-semibold mb-2">{{ $data['city'] }}</h2>

                    @if(isset($data['error']))
                        <p class="text-red-500">{{ $data['error'] }}</p>
                    @else
                        <p class="text-5xl font-bold mb-3">{{ $data['temperature'] }}&deg;C</p>
                        <p class="capitalize">{{ $data['description'] }}</p>
                        <p class="text-sm text-gray-500">Humidity: {{ $data['humidity'] }}%</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cat Fact</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-yellow-100">
    <div class="bg-white p-8 rounded-xl shadow-lg text-center max-w-md">
        <h1 class="text-2xl font-bold mb-4">Random Cat Fact 🐱</h1>
        <p class="text-gray-700 text-lg italic">{{ $fact }}</p>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-red-50 flex items-center justify-center h-screen">
    <div class="bg-white shadow-lg rounded-2xl p-8 text-center max-w-md">
        <h1 class="text-2xl font-semibold text-red-600 mb-3">❌ {{ $title }}</h1>
        <p class="text-gray-600 mb-6">{{ $message }}</p>
        <a href="/" class="bg-red-600 text-white px-5 py-2 rounded-lg hover:bg-red-700">Kembali ke Beranda</a>
    </div>
</body>
</html>
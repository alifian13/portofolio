<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $experience->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">
    <div class="max-w-3xl mx-auto mt-10 p-6">
        <a href="/" class="text-blue-500 hover:underline mb-6 inline-block">&larr; Kembali ke Beranda</a>
        
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-2">{{ $experience->title }}</h1>
            <h2 class="text-xl text-blue-600 font-medium mb-8">{{ $experience->institution }} ({{ $experience->duration }})</h2>
            
            <div class="prose max-w-none text-gray-700 leading-relaxed text-lg">
                {!! $experience->content !!}
            </div>
        </div>
    </div>
</body>
</html>
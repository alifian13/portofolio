<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $mountain->name }} | Ekspedisi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">
    
    <div class="relative w-full h-96">
        <img src="{{ asset('storage/' . $mountain->cover_image) }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col items-center justify-center text-center px-4">
            <h1 class="text-5xl font-extrabold text-white mb-4 drop-shadow-md">{{ $mountain->name }}</h1>
            <a href="javascript:history.back()" class="text-white hover:text-gray-300 font-medium border border-white px-4 py-2 rounded-full backdrop-blur-sm transition">&larr; Kembali ke Daftar Ekspedisi</a>
        </div>
    </div>

    <div class="max-w-3xl mx-auto mt-10 p-6 mb-20 bg-white rounded-2xl shadow-sm border border-gray-100 -mt-16 relative z-10">
        <div class="prose max-w-none text-gray-700 leading-relaxed text-lg p-4">
            {!! $mountain->content !!}
        </div>
    </div>

</body>
</html>
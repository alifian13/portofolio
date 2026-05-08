<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">
    <div class="max-w-4xl mx-auto mt-10 p-6 mb-20">
        <a href="/" class="text-green-600 hover:underline mb-6 inline-block">&larr; Kembali ke Beranda</a>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            @if($project->image_path)
                <img src="{{ asset('storage/' . $project->image_path) }}" alt="{{ $project->title }}" class="w-full h-80 object-cover">
            @endif
            
           <div class="p-8">
                <span class="inline-block bg-green-100 text-green-800 text-sm font-bold px-3 py-1 rounded-full mb-4">{{ $project->tech_stack }}</span>
                <h1 class="text-4xl font-extrabold text-gray-900 mb-6">{{ $project->title }}</h1>
                
                @if(str_contains(strtolower($project->title), 'ekspedisi'))
                    <p class="text-lg text-gray-700 mb-6">Pilih lokasi pendakian untuk melihat cerita dan galeri foto perjalanan saya:</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach($mountains as $gunung)
                        <a href="{{ route('mountain.show', $gunung->id) }}" class="relative group block rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition duration-300 h-64">
                            <img src="{{ asset('storage/' . $gunung->cover_image) }}" alt="{{ $gunung->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-50 transition duration-300"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <h3 class="text-white text-3xl font-bold tracking-wider drop-shadow-lg">{{ $gunung->name }}</h3>
                            </div>
                        </a>
                        @endforeach
                    </div>
                @else
                    <div class="prose max-w-none text-gray-700 leading-relaxed text-lg">
                        {!! $project->content !!}
                    </div>
                @endif
            </div>
            </div>
    </div>
</body>
</html>
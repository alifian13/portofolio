<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio | {{ $profile->name ?? 'My Portfolio' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <!-- Navbar -->
    <nav class="bg-white shadow-md p-4 sticky top-0 z-50">
        <div class="max-w-4xl mx-auto font-bold text-xl">{{ $profile->name ?? 'Portofolio' }}</div>
    </nav>

    <!-- Hero / Tentang Saya -->
    <header class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded-lg shadow">
        @if($profile->photo_path)
            <div class="flex-shrink-0 relative">
                <div class="w-48 h-48 rounded-full border-4 border-white shadow-lg overflow-hidden relative z-10">
                    <img src="{{ asset('storage/' . $profile->photo_path) }}" alt="{{ $profile->name }}" class="w-full h-full object-cover shadow-inner">
                </div>
                <div class="absolute -bottom-2 -right-2 w-12 h-12 bg-blue-100 rounded-full z-0 shadow-md"></div>
            </div>
        @endif
        <div class="flex-1 text-center md:text-left">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-3 tracking-tight">Halo, Saya {{ $profile->name ?? '...' }} 👋</h1>
            <p class="text-xl text-gray-700 leading-relaxed max-w-3xl">{{ $profile->bio ?? '...' }}</p>
            <div class="mt-8">
                <a href="{{ asset('storage/documents/CV_Rizky_Alifian_Ilham.pdf') }}" 
                target="_blank" 
                class="inline-block bg-blue-600 text-white font-semibold px-6 py-3 rounded-full shadow-md hover:bg-blue-700 transition">
                Cek CV Saya &rarr;
                </a>
            </div>
        </div>
    </header>

    <!-- Pengalaman -->
    <section class="max-w-5xl mx-auto mt-16 p-6">
        <h2 class="text-3xl font-extrabold text-gray-800 mb-8 flex items-center">
            <span class="bg-blue-600 w-2 h-8 mr-3 rounded"></span> Perjalanan Karier & Studi
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($experiences as $exp)
            <a href="{{ route('experience.show', $exp->id) }}" class="group block bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 hover:border-blue-100 transform hover:-translate-y-1 transition duration-300">
                <h3 class="font-bold text-xl text-gray-900 group-hover:text-blue-600 transition">{{ $exp->title }}</h3>
                <div class="text-sm font-medium text-blue-500 mb-3">{{ $exp->institution }} • {{ $exp->duration }}</div>
                <p class="text-gray-600 line-clamp-2">{{ $exp->description }}</p>
                <div class="mt-4 text-sm font-semibold text-gray-400 group-hover:text-blue-500">Baca selengkapnya &rarr;</div>
            </a>
            @endforeach
        </div>
    </section>

    <!-- Project & Foto -->
   <section class="max-w-5xl mx-auto mt-16 p-6 mb-20">
        <h2 class="text-3xl font-extrabold text-gray-800 mb-8 flex items-center">
            <span class="bg-green-500 w-2 h-8 mr-3 rounded"></span> Proyek & Eksplorasi
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($projects as $project)
            <a href="{{ route('project.show', $project->id) }}" class="group block bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden transform hover:-translate-y-1 transition duration-300 flex flex-col">
                <div class="relative h-56 overflow-hidden bg-gray-100">
                    @if($project->image_path)
                        <img src="{{ asset('storage/' . $project->image_path) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                        <div class="flex items-center justify-center h-full text-gray-400">Tidak ada foto</div>
                    @endif
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-green-700 shadow">
                        {{ $project->tech_stack }}
                    </div>
                </div>
                <div class="p-6 flex-1">
                    <h3 class="font-bold text-xl text-gray-900 mb-2 group-hover:text-green-600 transition">{{ $project->title }}</h3>
                    <p class="text-gray-600 text-sm line-clamp-3">{{ $project->description }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </section>
      <!-- sertifikat dan publikasi -->
    <section class="max-w-5xl mx-auto mt-16 p-6">
        <h2 class="text-3xl font-extrabold text-gray-800 mb-8 flex items-center">
            <span class="bg-yellow-500 w-2 h-8 mr-3 rounded"></span> Sertifikasi
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach ($certificates as $cert)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                <div class="h-40 bg-gray-200">
                    @if($cert->image_path)
                        <img src="{{ asset('storage/' . $cert->image_path) }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-lg text-gray-900">{{ $cert->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $cert->issuer }}</p>
                    @if($cert->credential_link)
                        <a href="{{ $cert->credential_link }}" target="_blank" class="mt-3 inline-block text-xs font-bold text-blue-600 hover:underline underline-offset-4">Verifikasi Sertifikat &rarr;</a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section class="max-w-5xl mx-auto mt-16 p-6 mb-24">
        <h2 class="text-3xl font-extrabold text-gray-800 mb-8 flex items-center">
            <span class="bg-purple-600 w-2 h-8 mr-3 rounded"></span> Publikasi Ilmiah
        </h2>
        <div class="space-y-4">
            @foreach ($publications as $pub)
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="bg-purple-100 text-purple-700 text-xs font-bold px-2 py-1 rounded">{{ $pub->sinta_rank }}</span>
                        <span class="text-xs text-gray-400">{{ $pub->year }}</span>
                    </div>
                    <h3 class="font-bold text-xl text-gray-900">{{ $pub->title }}</h3>
                    <p class="text-gray-500 italic text-sm">{{ $pub->journal }}</p>
                </div>
                <div class="flex-shrink-0">
                    <a href="{{ $pub->link }}" target="_blank" class="px-5 py-2 bg-gray-100 hover:bg-purple-600 hover:text-white rounded-full text-sm font-semibold transition">
                        Baca Artikel
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </section>

</body>
</html>
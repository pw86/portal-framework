<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} - Portal Pranalika</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans">
    
    <nav class="bg-blue-700 p-4 shadow-md">
        <div class="max-w-4xl mx-auto flex justify-between items-center text-white">
            <a href="{{ route('home') }}" class="font-bold text-xl tracking-wide">&larr; Kembali ke Beranda</a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto p-4 mt-8 mb-16">
        <div class="bg-white rounded-xl shadow-lg p-6 md:p-10">
            
            <span class="bg-blue-100 text-blue-800 text-sm font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
                {{ $post->category->name ?? 'Umum' }}
            </span>
            
            <h1 class="text-3xl md:text-5xl font-bold text-gray-900 mt-4 mb-4 leading-tight">
                {{ $post->title }}
            </h1>
            
            <div class="flex items-center text-sm text-gray-500 mb-8 border-b pb-6">
                <span>Penulis: <strong class="text-gray-800">{{ $post->user->name ?? 'Redaksi' }}</strong></span>
                <span class="mx-3">&bull;</span>
                <span>Diperbarui pada: {{ $post->updated_at->format('d M Y, H:i') }} WIB</span>
            </div>

            @if($post->image)
                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-auto max-h-[500px] object-cover rounded-lg mb-8 shadow-sm">
            @endif

            <div class="prose max-w-none text-gray-800 leading-relaxed text-lg text-justify">
                {!! nl2br(e($post->content)) !!}
            </div>
            
        </div>
    </div>

</body>
</html>

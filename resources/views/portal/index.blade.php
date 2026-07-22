<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita Pranalika</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">
    
    <nav class="bg-blue-700 p-4 shadow-md">
        <div class="max-w-7xl mx-auto flex justify-between items-center text-white">
            <a href="{{ route('home') }}" class="font-bold text-2xl tracking-wide">PORTAL PRANALIKA</a>
            
            <div>
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-blue-200 font-semibold">Ke Dashboard Admin &rarr;</a>
                @else
                    <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-800 px-4 py-2 rounded font-semibold transition">Login Redaksi</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto p-4 mt-8">
        <h2 class="text-3xl font-extrabold mb-8 text-gray-800 border-b-4 border-blue-500 inline-block pb-2">Berita Terkini</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($posts as $post)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    @if($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-52 object-cover">
                    @else
                        <div class="w-full h-52 bg-gray-300 flex items-center justify-center text-gray-500 italic">Tanpa Gambar</div>
                    @endif
                    
                    <div class="p-5">
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-600">
                            {{ $post->category->name ?? 'Umum' }}
                        </span>
                        
                        <h3 class="font-bold text-xl mt-2 mb-3 leading-tight">
                            <a href="{{ route('post.show', $post->slug) }}" class="hover:text-blue-700 transition">{{ $post->title }}</a>
                        </h3>
                        
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            {{ Str::limit(strip_tags($post->content), 120) }}
                        </p>
                        
                        <div class="flex justify-between items-center border-t pt-4 mt-4">
                            <span class="text-xs text-gray-500">{{ $post->created_at->diffForHumans() }}</span>
                            <a href="{{ route('post.show', $post->slug) }}" class="text-blue-600 hover:text-blue-800 text-sm font-bold">Baca &rarr;</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20 bg-white rounded-xl shadow-sm border border-dashed border-gray-300">
                    <p class="text-gray-500 text-lg">Belum ada berita yang dipublikasikan saat ini.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $posts->links() }}
        </div>
    </div>

</body>
</html>

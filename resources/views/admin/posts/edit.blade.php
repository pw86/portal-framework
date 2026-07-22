@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Edit Berita</h1>

    <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow-md">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block mb-1">Judul Berita</label>
            <input type="text" name="title" class="w-full border p-2 rounded" required value="{{ old('title', $post->title) }}">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Kategori</label>
            <select name="category_id" class="w-full border p-2 rounded" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $post->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Isi Berita</label>
            <textarea name="content" rows="6" class="w-full border p-2 rounded" required>{{ old('content', $post->content) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Gambar Thumbnail (Kosongkan jika tidak diubah)</label>
            @if($post->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $post->image) }}" alt="Thumbnail" class="h-20 rounded">
                </div>
            @endif
            <input type="file" name="image" class="w-full border p-2 rounded" accept="image/*">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Status</label>
            <select name="status" class="w-full border p-2 rounded" required>
                <option value="draft" {{ $post->status == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ $post->status == 'published' ? 'selected' : '' }}>Published</option>
            </select>
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update Berita</button>
        <a href="{{ route('admin.posts.index') }}" class="ml-2 text-gray-500">Batal</a>
    </form>
</div>
@endsection

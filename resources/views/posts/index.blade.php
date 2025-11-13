@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
  <h1 class="text-2xl font-bold mb-4">📚 Meus Posts</h1>

  <a href="{{ route('posts.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Novo Post</a>

  <div class="mt-6">
   @foreach ($posts as $post)
  <div class="border-b py-4">
    @if ($post->imagem)
      <img src="{{ asset('storage/' . $post->imagem) }}" alt="{{ $post->titulo }}" class="w-full max-w-md mb-2 rounded">
    @endif
    <h2 class="text-xl font-semibold">{{ $post->titulo }}</h2>
    <p class="text-gray-600">{{ Str::limit($post->conteudo, 100) }}</p>
    <a href="{{ route('posts.show', $post) }}" class="text-blue-600">Ler mais</a>
    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm">Editar</a>

<form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline-block;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir este post?')">Excluir</button>
</form>

  </div>
@endforeach

  </div>
</div>
@endsection

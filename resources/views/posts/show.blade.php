@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
  <a href="{{ route('posts.index') }}" class="text-blue-600">← Voltar</a>

  <div class="mt-4 bg-white p-4 rounded shadow">
    <h1 class="text-3xl font-bold mb-2">{{ $post->titulo }}</h1>

    @if ($post->imagem)
      <img src="{{ asset('storage/' . $post->imagem) }}" alt="{{ $post->titulo }}" class="w-full max-w-lg mb-4 rounded">
    @endif

    <p class="text-gray-700 whitespace-pre-line">{{ $post->conteudo }}</p>
    <p class="text-sm text-gray-500 mt-4">Publicado em {{ $post->created_at->format('d/m/Y H:i') }}</p>
  </div>
</div>
@endsection

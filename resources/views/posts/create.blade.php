@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
  <h1 class="text-2xl font-bold mb-4">✏️ Novo Post</h1>

  <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    <div>
      <label for="titulo" class="block font-semibold">Título</label>
      <input type="text" name="titulo" id="titulo" class="border p-2 w-full" required>
    </div>

    <div>
      <label for="conteudo" class="block font-semibold">Conteúdo</label>
      <textarea name="conteudo" id="conteudo" rows="6" class="border p-2 w-full" required></textarea>
    </div>

    <div>
      <label for="imagem" class="block font-semibold">Imagem (opcional)</label>
      <input type="file" name="imagem" id="imagem" class="border p-2 w-full">
    </div>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Publicar</button>
  </form>
</div>
@endsection

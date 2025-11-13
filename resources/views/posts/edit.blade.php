@extends('layouts.app')

@section('content')
<div class="container">
    <h1>✏️ Editar Post</h1>

    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" name="titulo" id="titulo" class="form-control" value="{{ old('titulo', $post->titulo) }}" required>
        </div>

        <div class="mb-3">
            <label for="conteudo" class="form-label">Conteúdo</label>
            <textarea name="conteudo" id="conteudo" class="form-control" rows="5" required>{{ old('conteudo', $post->conteudo) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="imagem" class="form-label">Imagem (opcional)</label>
            <input type="file" name="imagem" id="imagem" class="form-control">
            @if ($post->imagem)
                <p class="mt-2">Imagem atual:</p>
                <img src="{{ asset('storage/' . $post->imagem) }}" width="200" class="rounded">
            @endif
        </div>

        <button type="submit" class="btn btn-success">Salvar alterações</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection

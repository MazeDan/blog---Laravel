<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate(
            [
                'titulo' => 'required|string|max:255',
                'conteudo' => 'required|string',
                'imagem' => 'nullable|image|max:2048',
            ]);

            if($request->hasFile('imagem')){
                $caminho = $request->file('imagem')->store('imagens', 'public');
                $dados['imagem'] = $caminho;
            }

            Post::create($dados);
            return redirect()->route('posts.index')->with('success', 'Post criado com sucesso!');
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
         $dados = $request->validate(
            [
                'titulo' => 'required|string|max:255',
                'conteudo' => 'required|string',
                'imagem' => 'nullable|image|max:2048',
            ]);

             $post = Post::findOrFail($id); 
             
            if($request->hasFile('imagem')){
                $caminho = $request->file('imagem')->store('imagens', 'public');
                $dados['imagem'] = $caminho;
            }

            $post->update($dados);
            return redirect()->route(route: 'posts.index')->with('success', 'Post atualizado com sucesso!');

    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route(route: 'posts.index')->with('success', 'Post deletado com sucesso!');

    }
}

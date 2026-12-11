<?php

namespace App\Http\Controllers;
use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all();
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(ArticleRequest $request)
{
    Article::create([
        'title' => $request->title,
        'description' => $request->description,
        "img" => $request->file("img") ? $request->file("img")->store("images", "public") : "/media/default.jpg"
    ]);

    return redirect()->route('articles.index');
}
}
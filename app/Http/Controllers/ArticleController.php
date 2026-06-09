<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all();

        return view('articles',['articles'=>$articles,]);
    }

    public function show($id)
    {
        $article = Article::findOrFail($id);

        return view('article', [
            'article' => $article,
        ]);
    }
}

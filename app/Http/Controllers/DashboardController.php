<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Article;

class DashboardController extends Controller
{
    public function index(){
        return view('dashboard', [
            'articles' => Article::all(),
        ]);
    }
    public function create(){
        return view('create');
    }

    // la méthode store pour enregistrer un article

    public function store(request $request){

        //validation des données
        $request->validate([
            'titre' => 'required',
            'contenu' => 'required',
            'auteur' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // recupération de l'image et enregistrement dans le dossier uploads
        $image = $request->file('image');
        $monImage = time().'.'.$image->getClientOriginalName();
        $image->move(public_path('uploads'), $monImage);


        // création d'un nouvel article
        $article = new Article();
        $article->titre = $request->titre;
        $article->contenu = $request->contenu;
        $article->auteur = $request->auteur;
        $article->image = $monImage;
        $article->save();

        return redirect()->route('dashboard')->with('success', 'Article créé avec succès');
    }
    public function edit($id){
        $article = Article::findOrFail($id);
        return view('edit', [
            'article' => $article,
        ]);
    }

    // la méthode update pour mettre à jour un article
    public function update(request $request, $id){

        //validation des données
        $article = Article::findOrFail($id);
        $request->validate([
            'titre' => 'required',
            'contenu' => 'required',
            'auteur' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // mise à jour des données
        $article->titre = $request->titre;
        $article->contenu = $request->contenu;
        $article->auteur = $request->auteur;

        // nouvelle image s'il y en a une
        if ($request->hasFile('image')){
            // suppression de l'ancienne image
            if($article->image && file_exists(public_path('uploads/'.$article->image))){
                unlink(public_path('uploads/'.$article->image));
            }
            // recupération de la nouvelle image
            $image = $request->file('image');
            $monImage = time().'.'.$image->getClientOriginalName();
            $image->move(public_path('uploads'), $monImage);
            $article->image = $monImage;
        }
        $article->save();
        return redirect()->route('dashboard')->with('success', 'Article mis à jour avec succès');
    }

    // la méthode delete pour afficher la page de confirmation de suppression
    public function delete($id){
        $article = Article::findOrFail($id);
        return view('delete', [
            'article' => $article,
        ]);
    }
    
    // la méthode destroy pour supprimer un article
    public function destroy($id){
        $article = Article::findOrFail($id);
       if($article->image && file_exists(public_path('uploads/'.$article->image))){
        unlink(public_path('uploads/'.$article->image));
       }
       $article->delete();
       return redirect()->route('dashboard')->with('success', 'Article supprimé avec succès');
    }
}

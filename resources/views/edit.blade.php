<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Modifier l'article</title>
</head>
<body>
    <div class="container">
        <h1>Modifier l'article</h1>

        @if ($errors->any())
            <p class="erreur">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('update', $article->id) }}" enctype="multipart/form-data">
            @csrf

            <label for="titre">Titre</label>
            <input type="text" name="titre" id="titre" value="{{ old('titre', $article->titre) }}" required>

            <label for="contenu">Contenu</label>
            <textarea name="contenu" id="contenu" rows="6" required>{{ old('contenu', $article->contenu) }}</textarea>

            <label for="auteur">Auteur</label>
            <input type="text" name="auteur" id="auteur" value="{{ old('auteur', $article->auteur) }}" required>

            @if ($article->image)
                <p>Image actuelle :</p>
                <img src="{{ asset('uploads/' . $article->image) }}" alt="{{ $article->titre }}" width="200">
            @endif

            <label for="image">Nouvelle image (optionnel)</label>
            <input type="file" name="image" id="image" accept="image/*">

            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </form>

        <a href="{{ route('dashboard') }}">← Retour au dashboard</a>
    </div>
</body>
</html>

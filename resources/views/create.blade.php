<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Créer un article</title>
</head>
<body>
    <div class="container">
        <h1>Créer un article</h1>

        @if ($errors->any())
            <p class="erreur">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('store') }}" enctype="multipart/form-data">
            @csrf

            <label for="titre">Titre</label>
            <input type="text" name="titre" id="titre" value="{{ old('titre') }}" required>

            <label for="contenu">Contenu</label>
            <textarea name="contenu" id="contenu" rows="6" required>{{ old('contenu') }}</textarea>

            <label for="auteur">Auteur</label>
            <input type="text" name="auteur" id="auteur" value="{{ old('auteur') }}" required>

            <label for="image">Image</label>
            <input type="file" name="image" id="image" accept="image/*" required>

            <button type="submit" class="btn btn-primary">Créer l'article</button>
        </form>

        <a href="{{ route('dashboard') }}">← Retour au dashboard</a>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Supprimer l'article</title>
</head>
<body>
    <div class="container">
        <h2>Confirmer la suppression</h2>

        <p>Voulez-vous vraiment supprimer :</p>
        <p><strong>{{ $article->titre }}</strong></p>

        <form method="POST" action="{{ route('destroy', $article->id) }}">
            @csrf
            <button type="submit" class="btn btn-danger">Oui, supprimer</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Dashboard Admin</title>
</head>
<body>
    <div class="container">
        <h1>Dashboard Admin</h1>
        <p>Bienvenue {{ auth()->user()->nom_utilisateur }} !</p>

        @if (session('success'))
            <p class="succes">{{ session('success') }}</p>
        @endif

        <a href="{{ route('create') }}" class="btn btn-primary">+ Créer un article</a>
        @include('logout')

        <h2>Mes articles</h2>
        <table class="dashboard-table">
            <tr>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            @foreach ($articles as $article)
                <tr>
                    <td>{{ $article->titre }}</td>
                    <td>{{ $article->auteur }}</td>
                    <td>{{ $article->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('edit',$article->id)}}">Éditer</a> |
                        <a href="{{ route('delete',$article->id)}}">Supprimer</a>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</body>
</html>

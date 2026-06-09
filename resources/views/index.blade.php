<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Mon Blog</title>
</head>
<body>
    <div class="container">
        <h1>MON BLOG</h1>

        <div class="articles-grid">
            @forelse ($articles as $article)
                <div class="card">
                    @if ($article->image)
                        <img src="{{ asset('uploads/' . $article->image) }}" alt="{{ $article->titre }}">
                    @endif

                    <div class="card-body">
                        <h3>{{ $article->titre }}</h3>
                        <p>{{ $article->created_at->format('d/m/Y H:i') }}</p>
                        <p>{{ Str::limit($article->contenu, 100) }}</p>
                        <a href="{{ route('article.show', $article->id) }}">Lire l'article</a>
                    </div>
                </div>
            @empty
                <p>Aucun article pour le moment.</p>
            @endforelse
        </div>

        @auth
            <a href="#" class="btn btn-primary">Créer un article</a>
        @endauth
    </div>
</body>
</html>

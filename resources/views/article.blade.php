<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>{{ $article->titre }}</title>
</head>
<body>
    <div class="container">
        <a href="{{ url('/') }}">← Retour</a>

        <article class="article-detail">
            <h2>{{ $article->titre }}</h2>
            <p class="meta">
                Par {{ $article->auteur }} — {{ $article->created_at->format('d/m/Y H:i') }}
            </p>

            @if ($article->image)
                <img src="{{ asset('uploads/' . $article->image) }}" alt="{{ $article->titre }}">
            @endif

            <div class="contenu">
                {!! nl2br(e($article->contenu)) !!}
            </div>
        </article>
    </div>
</body>
</html>

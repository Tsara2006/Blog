<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Login Admin</title>
</head>
<body>
    <div class="container">
        <h1>Admin Login</h1>

        @if ($errors->any())
            <p class="erreur">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label for="nom_utilisateur">Nom d'utilisateur</label>
            <input type="text" name="nom_utilisateur" id="nom_utilisateur" value="{{ old('nom_utilisateur') }}" required>

            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" required>

            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
    </div>
</body>
</html>

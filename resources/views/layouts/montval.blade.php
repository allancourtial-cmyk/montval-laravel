<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Montval - Remontées mécaniques</title>
    <style>
        body { font-family: sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        table { border-collapse: collapse; width: 100%; margin: 1rem 0; }
        th, td { border: 1px solid #ccc; padding: .4rem .6rem; text-align: left; }
        .ok { color: green; } .erreur { color: #b00; }
    </style>
</head>
<body>
<h1><a href="{{ route('projets.index') }}">Montval</a></h1>
@auth
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Se déconnecter</button>
    </form>
@endauth
@if (session('succes')) <p class="ok">{{ session('succes') }}</p> @endif
@if ($errors->any())
    <ul class="erreur">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
@endif
@yield('contenu')
</body>
</html>

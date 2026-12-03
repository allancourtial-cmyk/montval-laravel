@extends('layouts.montval')
@section('contenu')
    <h2>Connexion</h2>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <p><label>Email <input type="email" name="email" value="{{ old('email') }}"></label></p>
        <p><label>Mot de passe <input type="password" name="password"></label></p>
        <button type="submit">Se connecter</button>
    </form>
@endsection

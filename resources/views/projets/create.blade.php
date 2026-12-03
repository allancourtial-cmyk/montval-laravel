@extends('layouts.montval')
@section('contenu')
    <h2>Nouveau projet</h2>
    <form method="POST" action="{{ route('projets.store') }}">
        @csrf
        <p><label>Nom <input type="text" name="nom" value="{{ old('nom') }}"></label></p>
        <p><label>Début prévu <input type="date" name="date_debut_prevue" value="{{ old('date_debut_prevue') }}"></label></p>
        <p><label>Fin prévue <input type="date" name="date_fin_prevue" value="{{ old('date_fin_prevue') }}"></label></p>
        <button type="submit">Ajouter</button>
    </form>
@endsection

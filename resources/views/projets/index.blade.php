@extends('layouts.montval')
@section('contenu')
    <h2>Projets</h2>
    <a href="{{ route('projets.create') }}">+ Ajouter un projet</a>
    <table>
        <tr><th>Nom</th><th>Début prévu</th><th>Fin prévue</th><th>Remontées</th></tr>
        @foreach ($projets as $p)
            <tr>
                <td>{{ $p->nom }}</td>
                <td>{{ $p->date_debut_prevue->format('d/m/Y') }}</td>
                <td>{{ $p->date_fin_prevue->format('d/m/Y') }}</td>
                <td><a href="{{ route('projets.show', $p) }}">Voir les remontées</a></td>
            </tr>
        @endforeach
    </table>
@endsection

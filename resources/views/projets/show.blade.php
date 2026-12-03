@extends('layouts.montval')
@section('contenu')
    <h2>{{ $projet->nom }}</h2>
    <table>
        <tr><th>Code</th><th>Type</th><th>Débit (pers/h)</th><th>Coût prévu</th><th>Capacité / jour</th></tr>
        @forelse ($projet->remontees as $r)
            <tr>
                <td>{{ $r->code }}</td>
                <td>{{ $r->type }}</td>
                <td>{{ $r->debit }}</td>
                <td>{{ number_format($r->cout_prevu, 0, ',', ' ') }} €</td>
                <td>{{ number_format($r->capaciteJournaliere(), 0, ',', ' ') }} personnes</td>
            </tr>
        @empty
            <tr><td colspan="5">Aucune remontée.</td></tr>
        @endforelse
    </table>

    <form method="POST" action="{{ route('projets.destroy', $projet) }}"
          onsubmit="return confirm('Supprimer ce projet ?')">
        @csrf @method('DELETE')
        <button type="submit">Supprimer le projet</button>
    </form>
    <p><a href="{{ route('projets.index') }}">← Retour</a></p>
@endsection

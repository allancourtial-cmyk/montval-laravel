<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjetRequest;
use App\Models\Projet;

class ProjetController extends Controller
{
    public function index()
    {
        $projets = Projet::orderBy('nom')->get();
        return view('projets.index', compact('projets'));
    }

    public function show(Projet $projet)
    {
        $projet->load('remontees');
        return view('projets.show', compact('projet'));
    }

    public function create()
    {
        return view('projets.create');
    }

    public function store(StoreProjetRequest $request)
    {
        $projet = Projet::create($request->validated());
        return redirect()->route('projets.show', $projet)
            ->with('succes', 'Projet ajouté.');
    }

    public function destroy(Projet $projet)
    {
        if (! $projet->peutEtreSupprime()) {
            $n = $projet->remontees()->count();
            return back()->withErrors([
                'suppression' => "Suppression impossible : ce projet contient {$n} remontée(s).",
            ]);
        }

        $projet->delete();
        return redirect()->route('projets.index')->with('succes', 'Projet supprimé.');
    }
}

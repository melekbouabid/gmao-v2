<?php

namespace App\Http\Controllers;

use App\Http\Requests\EquipementRequest;
use App\Models\Equipement;
use App\Models\SousEquipement;

class EquipementController extends Controller
{
    public function index()
    {
        $equipements = Equipement::latest()->get();
        return view('equipements.index', compact('equipements'));
    }

    public function create()
    {
        $clients = \App\Models\Client::orderBy('nom')->get();
        return view('equipements.create', compact('clients'));
    }

    public function store(EquipementRequest $request)
    {
        Equipement::create($request->validated());

        return redirect()->route('equipements.index')->with('success', 'Équipement créé avec succès.');
    }

    public function show(Equipement $equipement)
    {
        $equipement->load(['sousEquipements', 'installations']);
        return view('equipements.show', compact('equipement'));
    }

    public function scan(Equipement $equipement)
    {
        $equipement->load(['sousEquipements', 'installations']);
        return view('equipements.scan', compact('equipement'));
    }

    public function edit(Equipement $equipement)
    {
        return view('equipements.edit', compact('equipement'));
    }

    public function update(EquipementRequest $request, Equipement $equipement)
    {
        $equipement->update($request->validated());

        return redirect()->route('equipements.show', $equipement)->with('success', 'Équipement mis à jour avec succès.');
    }

    public function destroy(Equipement $equipement)
    {
        $equipement->delete();
        return redirect()->route('equipements.index')->with('success', 'Équipement supprimé avec succès.');
    }
}

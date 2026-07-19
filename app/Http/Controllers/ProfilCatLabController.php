<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfilCatLabRequest;
use App\Models\ProfilCatLab;
use App\Models\Installation;

class ProfilCatLabController extends Controller
{
    public function index()
    {
        $profils = ProfilCatLab::with('installation')->latest()->get();
        return view('profil-cat-labs.index', compact('profils'));
    }

    public function create()
    {
        $installations = Installation::where('type_profil', 'CATHETERISME')->doesntHave('profilCatLab')->get();
        return view('profil-cat-labs.create', compact('installations'));
    }

    public function store(ProfilCatLabRequest $request)
    {
        $validated = $request->validated();
        $validated['controle_acces'] = $request->has('controle_acces');

        ProfilCatLab::create($validated);

        return redirect()->route('profil-cat-labs.index')->with('success', 'Profil CathLab créé avec succès.');
    }

    public function show(ProfilCatLab $profilCatLab)
    {
        $profilCatLab->load('installation');
        return view('profil-cat-labs.show', compact('profilCatLab'));
    }

    public function edit(ProfilCatLab $profilCatLab)
    {
        $installations = Installation::where('type_profil', 'CATHETERISME')->get();
        return view('profil-cat-labs.edit', compact('profilCatLab', 'installations'));
    }

    public function update(ProfilCatLabRequest $request, ProfilCatLab $profilCatLab)
    {
        $validated = $request->validated();
        $validated['controle_acces'] = $request->has('controle_acces');

        $profilCatLab->update($validated);

        return redirect()->route('profil-cat-labs.show', $profilCatLab)->with('success', 'Profil CathLab mis à jour avec succès.');
    }

    public function destroy(ProfilCatLab $profilCatLab)
    {
        $profilCatLab->delete();
        return redirect()->route('profil-cat-labs.index')->with('success', 'Profil CathLab supprimé avec succès.');
    }
}

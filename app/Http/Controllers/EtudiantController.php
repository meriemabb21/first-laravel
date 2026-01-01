<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Formation;
use App\Http\Requests\StoreEtudiantRequest;
use App\Http\Requests\UpdateEtudiantRequest;
use Illuminate\Http\Request;


class EtudiantController extends Controller
{
    public function index()
    {
        $etudiants = Etudiant::with('formation')->get();
        return view('etudiants.index', compact('etudiants'));
    }

    public function create()
    {
        $formations = Formation::all();
        return view('etudiants.create', compact('formations'));
    }

    public function store(Request $request)
    {
        Etudiant::create($request->all());
        return redirect()->route('etudiants.index');
    }

    public function edit($cin)
    {
        $etudiant = Etudiant::findOrFail($cin);
        $formations = Formation::all();
        return view('etudiants.edit', compact('etudiant','formations'));
    }

    public function update(Request $request, $cin)
    {
        Etudiant::findOrFail($cin)->update($request->all());
        return redirect()->route('etudiants.index');
    }

    public function destroy($cin)
    {
        Etudiant::destroy($cin);
        return redirect()->route('etudiants.index');
    }
}

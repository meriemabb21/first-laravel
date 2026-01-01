<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use App\Models\Sessione;
use App\Http\Requests\StoreFormationRequest;
use App\Http\Requests\UpdateFormationRequest;
use Illuminate\Http\Request;


class FormationController extends Controller
{
    public function index()
    {
        $formations = Formation::with('session')->get();
        return view('formations.index', compact('formations'));
    }

    public function create()
    {
        $sessions = Sessione::all();
        return view('formations.create', compact('sessions'));
    }

    public function store(Request $request)
    {
        Formation::create($request->all());
        return redirect()->route('formations.index');
    }

    public function edit($codeForm)
    {
        $formation = Formation::findOrFail($codeForm);
        $sessions = Sessione::all();
        return view('formations.edit', compact('formation','sessions'));
    }

    public function update(Request $request, $codeForm)
    {
        Formation::findOrFail($codeForm)->update($request->all());
        return redirect()->route('formations.index');
    }

    public function destroy($codeForm)
    {
        Formation::destroy($codeForm);
        return redirect()->route('formations.index');
    }
}


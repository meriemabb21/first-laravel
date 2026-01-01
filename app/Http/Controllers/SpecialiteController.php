<?php

namespace App\Http\Controllers;

use App\Models\Specialite;
use App\Http\Requests\StoreSpecialiteRequest;
use App\Http\Requests\UpdateSpecialiteRequest;
use Illuminate\Http\Request;
use App\Models\Formation;


class SpecialiteController extends Controller
{
    public function index()
    {
        $specialites = Specialite::with('formation')->get();
        return view('specialites.index', compact('specialites'));
    }

    public function create()
    {
        $formations = Formation::all();
        return view('specialites.create', compact('formations'));
    }

    public function store(Request $request)
    {
        Specialite::create($request->all());
        return redirect()->route('specialites.index');
    }

    public function edit($codeSpe)
    {
        $specialite = Specialite::findOrFail($codeSpe);
        $formations = Formation::all();
        return view('specialites.edit', compact('specialite','formations'));
    }

    public function update(Request $request, $codeSpe)
    {
        Specialite::findOrFail($codeSpe)->update($request->all());
        return redirect()->route('specialites.index');
    }

    public function destroy($codeSpe)
    {
        Specialite::destroy($codeSpe);
        return redirect()->route('specialites.index');
    }
}

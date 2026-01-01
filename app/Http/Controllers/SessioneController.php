<?php

namespace App\Http\Controllers;

use App\Models\Sessione;
use App\Http\Requests\StoreSessioneRequest;
use App\Http\Requests\UpdateSessioneRequest;
use Illuminate\Http\Request;


class SessioneController extends Controller
{
    public function index()
    {
        $sessions = Sessione::all();
        return view('sessions.index', compact('sessions'));
    }

    public function create()
    {
        return view('sessions.create');
    }

    public function store(Request $request)
    {
        Sessione::create($request->all());
        return redirect()->route('sessions.index');
    }

    public function edit($codeSess)
    {
        $session = Sessione::findOrFail($codeSess);
        return view('sessions.edit', compact('session'));
    }

    public function update(Request $request, $codeSess)
    {
        Sessione::findOrFail($codeSess)->update($request->all());
        return redirect()->route('sessions.index');
    }

    public function destroy($codeSess)
    {
        Sessione::destroy($codeSess);
        return redirect()->route('sessions.index');
    }
}

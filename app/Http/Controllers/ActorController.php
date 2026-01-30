<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\actor;

class ActorController extends Controller
{
    public function index()
    {
        $actors = actor::all();
        return view('actor', compact('actors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:45',
            'last_name' => 'required|string|max:45',
        ]);
        $actor = actor::create([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
        ]);
        return redirect()->route('actors')->with('success', 'Actor agregado exitosamente.');
    }


    public function update(Request $request)
    {
        $request->validate([
            'actor_id' => 'required|integer|exists:actor,actor_id',
            'first_name' => 'required|string|max:45',
            'last_name' => 'required|string|max:45',
        ]);
        $actor = actor::findOrFail($request->input('actor_id'));
        $actor->update([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
        ]);
        return redirect()->route('actors')->with('success', 'Actor actualizado exitosamente.');
    }


    public function destroy(Request $request)
    {
        actor::destroy($request->id);
        return response()->json(['ok' => true]);
    }
}

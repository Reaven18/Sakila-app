<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;
use App\Models\Country;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::all();
        $countries = Country::select('country_id', 'country')->get();
        return view('city', compact('cities', 'countries'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'city' => 'required|string|max:50',
            'country_id' => 'required|integer|exists:country,country_id',
        ]);
        $city = City::create([
            'city' => $request->input('city'),
            'country_id' => $request->input('country_id'),
        ]);
        return redirect()->route('city')->with('success', 'Ciudad agregada exitosamente.');
    }
    public function destroy(Request $request)
    {
        $city = City::find($request->input('id'));
        if ($city) {
            $city->delete();
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false, 'message' => 'Ciudad no encontrada.'], 404);
        }
    }
}

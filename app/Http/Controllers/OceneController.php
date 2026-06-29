<?php

namespace App\Http\Controllers;

use App\Models\Ocene;
use Illuminate\Http\Request;

class OceneController extends Controller
{
    public function index() {
        $ocene = Ocene::all();
        return view('home', compact('ocene'));
    }

    public function createOcena() {
        return view('dodaj-ocenu');
    }

    public function storeOcena(Request $request) {
        $request->validate([
            'ocena' => 'required|integer|between:1,5',
            'predmet' => 'required|string|max:64|min:3',
            'profesor' => 'required|string|max:64|min:5',
        ]);

        Ocene::query()->create([
            'ocena' => $request->input('ocena'),
            'predmet' => $request->input('predmet'),
            'profesor' => $request->input('profesor'),
        ]);
        return redirect('/');
    }
}

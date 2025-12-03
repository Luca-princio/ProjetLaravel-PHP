<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colis;
use Illuminate\Support\Facades\Validator;

class ColisController extends Controller
{
    public function home_index() {
        $colis = Colis::all();
    $nbcolis = count($colis);
    return view('welcome', ['nbcolis' => $nbcolis]);
    }

    public function register_index() {
        return view('register');
    }

    public function register_new_colis(Request $request) {
        $tracking_number = rand(100000, 999999);
        $message = "Le colis est bien enregistré! Numéro de suivi . $tracking_number";

    // Validation des données
    $validator = Validator::make($request->all(), [
        'adress_dep' => 'required|string|max:255',
        'adress_arr' => 'required|string|max:255',
        'weight' => 'required|numeric|min:1',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
                         ->withErrors($validator)
                         ->withInput();
    }

    // Insertion dans la base de données
    $colis = colis::create([
        'adress_dep' => $request->adress_dep,
        'adress_arr' => $request->adress_arr,
        'weight' => $request->weight,
        'tracking_number' => $tracking_number
    ]);
    
    return view('register', compact('message'));
    }

    public function tracking_index() {
        return view('tracking');
    
    }

    public function tracking_search(Request $request) {
        $tracking_number = $request->tracking_number;
        $colis = Colis::where('tracking_number', $tracking_number)->first();

        if (!$colis) {
            return "Colis non trouvé avec le numéro de suivi fourni.";
        } 
        return view('tracking', compact('colis'));
    }
}

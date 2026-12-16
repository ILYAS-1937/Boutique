<?php

namespace App\Http\Controllers;

use App\Models\Produit;

class ProduitController extends Controller
{
    public function index()
    {
        return view('produits.index', [
            'produits' => Produit::orderBy('nom')->get(),
        ]);
    }

    public function show(Produit $produit)
    {
        return view('produits.show', compact('produit'));
    }
}
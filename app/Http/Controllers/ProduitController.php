<?php
namespace App\Http\Controllers;
class ProduitController extends Controller
{
 private function catalogue(): array
 {
 return [
 1 => ['nom' => 'Clavier mécanique', 'prix' => 79.90],
 2 => ['nom' => 'Souris sans fil', 'prix' => 24.50],
 3 => ['nom' => 'Écran 27 pouces', 'prix' => 229.00],
 ];
 }
 public function index()
 {
 return view('produits.index', [
 'produits' => $this->catalogue(),
 ]);
 }
 public function show(int $id)
 {
 $produit = $this->catalogue()[$id] ?? abort(404);
 return view('produits.show', compact('produit', 'id'));
 }
}
